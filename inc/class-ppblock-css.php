<?php
/**
 * CSS of one Popular Products block, built from its saved attributes.
 *
 * @package PopularProductsBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Every saved value is checked before it is printed: a value that is not the kind of CSS value its control
 * saves is left out, or replaced by the default. The saved attributes are never changed.
 */
class PPBlock_CSS {

	/**
	 * Typography attributes the block prints.
	 */
	const TYPOGRAPHIES = [ 'titleTypo', 'priceTypo', 'addToCartTypo' ];

	const GRADIENT = 'linear-gradient(135deg, #0040E3, #18D4FD)';

	/**
	 * CSS of a block.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $id         Checked id of the block element.
	 * @return string
	 */
	public static function block( $attributes, $id ) {
		$styles  = self::arr( $attributes['styles'] ?? [] );
		$border  = self::arr( $attributes['productBorder'] ?? [] );
		$align   = self::keyword( $attributes['textAlign'] ?? '', [ 'left', 'center', 'right', 'justify', 'start', 'end' ], 'left' );
		$radius  = self::lengths( $border['radius'] ?? '', '0' );
		$shadow  = self::arr( $styles['shadow'] ?? [] );
		$block   = "#$id";
		$product = "$block .wppProduct";

		return self::typography( "$product .ppblockTitle", $attributes['titleTypo'] ?? [] )
			. self::typography( "$product .ppblockPrice", $attributes['priceTypo'] ?? [] )
			. self::typography( "$product .ppblockCart .button", $attributes['addToCartTypo'] ?? [] )
			. self::rule(
				"$block .wppPopularProducts",
				self::declaration( 'padding', self::box( $styles['padding'] ?? [] ) )
				. self::declaration( 'grid-gap', self::length( $attributes['rowGap'] ?? '', '0px' ) . ' ' . self::length( $attributes['columnGap'] ?? '', '0px' ) )
			)
			. self::rule(
				$product,
				self::declaration( 'text-align', $align )
				. self::background( $attributes['productBG'] ?? [] )
				. self::border( $border )
				. self::declaration( 'box-shadow', self::shadows( $attributes['productShadow'] ?? [] ) )
			)
			. self::rule(
				"$product .wppProductImg",
				self::declaration( 'border-top-left-radius', $radius ) . self::declaration( 'border-top-right-radius', $radius )
			)
			. self::rule( "$product .ppblockTitle", self::declaration( 'color', self::color( $attributes['titleColor'] ?? '' ) ) )
			. self::rule( "$product .ppblockRating .star-rating span", self::declaration( 'color', self::color( $attributes['ratingColor'] ?? '' ) ) )
			. self::rule( "$product .ppblockPrice", self::declaration( 'color', self::color( $attributes['priceColor'] ?? '' ) ) )
			. self::rule( "$product .ppblockCart", self::declaration( 'justify-content', $align ) )
			. self::rule( "$product .ppblockCart .button", self::colors( $attributes['addToCartColors'] ?? [] ) )
			. self::rule( "$product .ppblockOnSale", self::colors( $attributes['onSaleColors'] ?? [] ) )
			. self::rule(
				$block,
				self::background( $styles['bg'] ?? [] )
				. self::declaration( 'border-radius', self::box( $styles['radius'] ?? [] ) )
				. self::declaration( 'margin', self::box( $styles['margin'] ?? [] ) )
				. self::declaration( 'box-shadow', self::shadow( $shadow[0] ?? [] ) )
			);
	}

	/**
	 * Address of the Google font chosen in a typography, or '' when there is none.
	 *
	 * Only the address: whether it may load is decided by PPBlock_Settings::google_fonts().
	 *
	 * @param mixed $typo Saved typography.
	 * @return string
	 */
	public static function google_font_url( $typo ) {
		$typo   = self::arr( $typo );
		$family = self::font_family( $typo );

		if ( '' === $family || ! ( $typo['isUploadFont'] ?? true ) ) {
			return '';
		}

		$variant = (string) self::scalar( $typo['fontVariant'] ?? '' );
		$query   = '';

		if ( '400i' === $variant ) {
			$query = ':ital@1';
		} elseif ( preg_match( '/^([1-9]00)i$/D', $variant, $match ) ) {
			$query = ':ital,wght@1,' . $match[1];
		} elseif ( '400' !== $variant && preg_match( '/^[1-9]00$/D', $variant ) ) {
			$query = ':wght@' . $variant;
		}

		return 'https://fonts.googleapis.com/css2?family=' . str_replace( ' ', '+', $family ) . $query . '&display=swap';
	}

	/**
	 * Font family of a typography, or '' for the theme's font.
	 *
	 * @param array $typo Saved typography.
	 * @return string
	 */
	private static function font_family( $typo ) {
		$family = trim( (string) self::scalar( $typo['fontFamily'] ?? '' ) );

		return 'Default' !== $family && preg_match( '/^[A-Za-z0-9 -]+$/D', $family ) ? $family : '';
	}

	/**
	 * Rules of a typography, with the tablet and mobile font sizes.
	 *
	 * @param string $selector Selector.
	 * @param mixed  $typo     Saved typography.
	 * @return string
	 */
	private static function typography( $selector, $typo ) {
		$typo    = self::arr( $typo );
		$family  = self::font_family( $typo );
		$size    = $typo['fontSize'] ?? '';
		$sizes   = is_array( $size ) ? $size : [ 'desktop' => $size ];
		$desktop = $sizes['desktop'] ?? '';
		$tablet  = $sizes['tablet'] ?? $desktop;
		$mobile  = $sizes['mobile'] ?? $tablet;
		$css     = '';

		if ( '' !== $family ) {
			$css .= "font-family: '$family', " . self::keyword( $typo['fontCategory'] ?? '', [ 'serif', 'sans-serif', 'display', 'handwriting', 'monospace' ], 'sans-serif' ) . ';';
		}

		$css .= self::declaration( 'font-weight', self::matching( $typo['fontWeight'] ?? '', '/^(?:[1-9]\d{0,2}|1000|normal|bold|bolder|lighter)$/D' ) )
			. self::declaration( 'font-size', self::font_size( $desktop ) )
			. self::declaration( 'font-style', self::keyword( $typo['fontStyle'] ?? '', [ 'normal', 'italic', 'oblique' ] ) )
			. self::declaration( 'text-transform', self::keyword( $typo['textTransform'] ?? '', [ 'none', 'capitalize', 'uppercase', 'lowercase' ] ) )
			. self::declaration( 'text-decoration', self::matching( $typo['textDecoration'] ?? '', '/^[a-z -]+$/D' ) )
			. self::declaration( 'line-height', self::length( $typo['lineHeight'] ?? '' ) )
			. self::declaration( 'letter-spacing', self::length( $typo['letterSpace'] ?? '' ) );

		return self::rule( $selector, $css )
			. self::media( 1024, self::rule( $selector, self::declaration( 'font-size', self::font_size( $tablet ) ) ) )
			. self::media( 640, self::rule( $selector, self::declaration( 'font-size', self::font_size( $mobile ) ) ) );
	}

	/**
	 * Background declarations: a colour, a gradient or an image.
	 *
	 * @param mixed $bg Saved background.
	 * @return string
	 */
	private static function background( $bg ) {
		$bg   = self::arr( $bg );
		$type = $bg['type'] ?? 'solid';

		if ( 'gradient' === $type ) {
			return self::declaration( 'background', self::gradient( $bg['gradient'] ?? '' ) );
		}

		if ( 'image' === $type ) {
			$url = esc_url_raw( (string) self::scalar( self::arr( $bg['image'] ?? [] )['url'] ?? '' ), [ 'http', 'https' ] );
			$url = str_replace( [ '"', '\\' ], [ '%22', '%5C' ], $url );
			$pos = '/^[a-z0-9.% -]+$/D';

			return ( '' === $url ? '' : "background: url(\"$url\");" )
				. self::declaration( 'background-color', self::color( $bg['overlayColor'] ?? '' ) )
				. self::declaration( 'background-position', self::matching( $bg['position'] ?? '', $pos, 'center center' ) )
				. self::declaration( 'background-size', self::matching( $bg['size'] ?? '', $pos ) )
				. self::declaration( 'background-repeat', self::matching( $bg['repeat'] ?? '', '/^[a-z -]+$/D' ) )
				. self::declaration( 'background-attachment', self::keyword( $bg['attachment'] ?? '', [ 'scroll', 'fixed', 'local', 'initial', 'inherit' ] ) )
				. 'background-blend-mode: overlay;';
		}

		return self::declaration( 'background', self::color( $bg['color'] ?? '' ) );
	}

	/**
	 * Text and background colour declarations.
	 *
	 * @param mixed $colors Saved colours.
	 * @return string
	 */
	private static function colors( $colors ) {
		$colors     = self::arr( $colors );
		$background = 'gradient' === ( $colors['bgType'] ?? 'solid' ) ? self::gradient( $colors['gradient'] ?? '' ) : self::color( $colors['bg'] ?? '' );

		return self::declaration( 'color', self::color( $colors['color'] ?? '' ) ) . self::declaration( 'background', $background );
	}

	/**
	 * Border declarations for the chosen sides, and the radius.
	 *
	 * @param array $border Saved border.
	 * @return string
	 */
	private static function border( $border ) {
		$width = self::length( $border['width'] ?? '', '0px' );
		$style = self::keyword( $border['style'] ?? '', [ 'solid', 'dashed', 'dotted', 'double', 'groove', 'inset', 'outset', 'ridge', 'none', 'hidden' ], 'solid' );
		$color = self::color( $border['color'] ?? '', '#0000' );
		$side  = strtolower( (string) self::scalar( $border['side'] ?? 'all' ) );
		$css   = '';

		if ( ! in_array( $width, [ '0', '0px' ], true ) ) {
			foreach ( [ 'top', 'right', 'bottom', 'left' ] as $name ) {
				if ( false !== strpos( $side, 'all' ) || false !== strpos( $side, $name ) ) {
					$css .= "border-$name: $width $style $color;";
				}
			}
		}

		return $css . self::declaration( 'border-radius', self::lengths( $border['radius'] ?? '', '0px' ) );
	}

	/**
	 * Value of box-shadow for the shadows of the Shadow control, saved as { list: [...] }. A single shadow (the
	 * format of older blocks) works too. Version 2.0.3 saved a bare list but never showed it, so a bare list
	 * still shows no shadow: the look of an existing page does not change.
	 *
	 * @param mixed $shadows Saved shadows.
	 * @return string
	 */
	private static function shadows( $shadows ) {
		$shadows = self::arr( $shadows );

		if ( isset( $shadows[0] ) ) {
			return 'none';
		}

		$list = self::arr( $shadows['list'] ?? [] );

		return $list ? implode( ', ', array_map( [ __CLASS__, 'shadow' ], $list ) ) : self::shadow( $shadows );
	}

	/**
	 * Value of one shadow.
	 *
	 * @param mixed $shadow Saved shadow.
	 * @return string
	 */
	private static function shadow( $shadow ) {
		$shadow = self::arr( $shadow );
		$parts  = [];

		foreach ( [ 'hOffset', 'vOffset', 'blur', 'spreed' ] as $key ) {
			$parts[] = self::length( $shadow[ $key ] ?? '', '0px' );
		}

		$parts[] = self::color( $shadow['color'] ?? '', '#7090b0' );

		// The editor preview can send the text "false".
		$inset = $shadow['isInset'] ?? false;
		if ( is_scalar( $inset ) && wp_validate_boolean( $inset ) ) {
			$parts[] = 'inset';
		}

		return implode( ' ', $parts );
	}

	/**
	 * Four lengths: top, right, bottom, left.
	 *
	 * @param mixed $box Saved box.
	 * @return string
	 */
	private static function box( $box ) {
		$box = self::arr( $box );

		return implode(
			' ',
			array_map(
				static function ( $side ) use ( $box ) {
					return self::length( $box[ $side ] ?? '', '0px' );
				},
				[ 'top', 'right', 'bottom', 'left' ]
			)
		);
	}

	/**
	 * A colour: hex, a name, a colour function or a CSS variable.
	 *
	 * @param mixed  $value    Saved value.
	 * @param string $fallback Printed when the value is empty or not a colour.
	 * @return string
	 */
	private static function color( $value, $fallback = '' ) {
		$value = self::safe( $value );

		return preg_match( '/^(?:#[0-9a-f]{3,8}|[a-z]+|(?:rgba?|hsla?|hwb|lab|lch|oklab|oklch|color|color-mix|light-dark|var)\(.+\))$/Dis', $value ) ? $value : $fallback;
	}

	/**
	 * A gradient, or a CSS variable that holds one.
	 *
	 * @param mixed $value Saved value.
	 * @return string
	 */
	private static function gradient( $value ) {
		$value = self::safe( $value );

		return preg_match( '/^(?:(?:repeating-)?(?:linear|radial|conic)-gradient|var)\(.+\)$/Dis', $value ) ? $value : self::GRADIENT;
	}

	/**
	 * A length, a percentage, a plain number or a CSS calculation.
	 *
	 * @param mixed  $value    Saved value.
	 * @param string $fallback Printed when the value is empty or not a length.
	 * @return string
	 */
	private static function length( $value, $fallback = '' ) {
		$value = self::safe( $value );

		return preg_match( '/^(?:[+-]?(?:\d+\.?\d*|\.\d+)(?:[a-z]{1,5}|%)?|auto|normal|(?:calc|min|max|clamp|var)\(.+\))$/Dis', $value ) ? $value : $fallback;
	}

	/**
	 * One to four lengths, such as a border radius.
	 *
	 * @param mixed  $value    Saved value.
	 * @param string $fallback Printed when the value is empty or not a list of lengths.
	 * @return string
	 */
	private static function lengths( $value, $fallback ) {
		$value  = self::safe( $value );
		$single = self::length( $value );

		if ( '' !== $single ) {
			return $single;
		}

		$parts = preg_split( '/\s+/', $value );

		foreach ( $parts as $part ) {
			if ( '' === self::length( $part ) ) {
				return $fallback;
			}
		}

		return count( $parts ) <= 4 ? implode( ' ', $parts ) : $fallback;
	}

	/**
	 * A font size: a length with a unit, or a number of pixels.
	 *
	 * @param mixed $value Saved value.
	 * @return string
	 */
	private static function font_size( $value ) {
		$value = self::length( $value );

		return is_numeric( $value ) ? $value . 'px' : $value;
	}

	/**
	 * A value from a list.
	 *
	 * @param mixed  $value    Saved value.
	 * @param array  $allowed  Allowed values.
	 * @param string $fallback Printed for any other value.
	 * @return string
	 */
	private static function keyword( $value, $allowed, $fallback = '' ) {
		return in_array( $value, $allowed, true ) ? $value : $fallback;
	}

	/**
	 * A value that matches a pattern.
	 *
	 * @param mixed  $value    Saved value.
	 * @param string $pattern  Regular expression.
	 * @param string $fallback Printed for any other value.
	 * @return string
	 */
	private static function matching( $value, $pattern, $fallback = '' ) {
		$value = (string) self::scalar( $value );

		return preg_match( $pattern, $value ) ? $value : $fallback;
	}

	/**
	 * A value that stays one CSS value: it cannot end its declaration, its rule or the style element, hide
	 * characters behind escapes or comments, or load anything. Anything else becomes ''.
	 *
	 * @param mixed $value Saved value.
	 * @return string
	 */
	private static function safe( $value ) {
		$value = trim( (string) self::scalar( $value ) );

		if ( preg_match( '~[;{}<>\\\\"\'&\x00-\x08\x0B\x0C\x0E-\x1F\x7F]|/\*|\*/|@import|javascript:|(?:url|src|image|image-set|cross-fade|element|expression|paint)\s*\(~i', $value ) ) {
			return '';
		}

		return substr_count( $value, '(' ) === substr_count( $value, ')' ) ? $value : '';
	}

	/**
	 * A string or number; anything else becomes ''.
	 *
	 * @param mixed $value Saved value.
	 * @return string|int|float
	 */
	private static function scalar( $value ) {
		return is_string( $value ) || is_int( $value ) || is_float( $value ) ? $value : '';
	}

	/**
	 * An array; anything else becomes [].
	 *
	 * @param mixed $value Saved value.
	 * @return array
	 */
	private static function arr( $value ) {
		return is_array( $value ) ? $value : [];
	}

	/**
	 * One declaration, or '' without a value.
	 *
	 * @param string $property Property.
	 * @param string $value    Checked value.
	 * @return string
	 */
	private static function declaration( $property, $value ) {
		return '' === $value ? '' : "$property: $value;";
	}

	/**
	 * One rule, or '' without declarations.
	 *
	 * @param string $selector     Selector.
	 * @param string $declarations Declarations.
	 * @return string
	 */
	private static function rule( $selector, $declarations ) {
		return '' === $declarations ? '' : "$selector { $declarations }\n";
	}

	/**
	 * Rules for screens up to a width.
	 *
	 * @param int    $width Width in pixels.
	 * @param string $rules Rules.
	 * @return string
	 */
	private static function media( $width, $rules ) {
		return '' === $rules ? '' : "@media only screen and (max-width: {$width}px) { $rules }\n";
	}
}
