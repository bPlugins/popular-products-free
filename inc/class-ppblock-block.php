<?php
/**
 * The Popular Products block: registration and front-end markup.
 *
 * @package PopularProductsBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the block and renders its products.
 */
class PPBlock_Block {

	/**
	 * Block name (stored in post content: never rename).
	 */
	const NAME = 'wpp/popular-products';

	/**
	 * Most products one block shows (the same limit as the editor's Products Limit control).
	 */
	const MAX_PRODUCTS = 60;

	/**
	 * Alignments a block can have. '' is a block without one.
	 */
	const ALIGNMENTS = [ '', 'none', 'left', 'center', 'right', 'wide', 'full' ];

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'register' ] );
	}

	/**
	 * Registers the block and passes the "Load Google Fonts" setting to the editor.
	 *
	 * @return void
	 */
	public function register() {
		register_block_type( PPBLOCK_DIR_PATH . 'build', [ 'render_callback' => [ $this, 'render' ] ] );

		$handle = generate_block_asset_handle( self::NAME, 'editorScript' );

		wp_set_script_translations( $handle, 'popular-products-block', PPBLOCK_DIR_PATH . 'languages' );

		// Read by src/utils/googleFonts.js.
		wp_add_inline_script(
			$handle,
			'window.ppblockGoogleFonts = ' . wp_json_encode(
				[
					'enabled'     => PPBlock_Settings::google_fonts(),
					'settingsUrl' => current_user_can( 'manage_options' ) ? PPBlock_Admin::dashboard_url( 'settings' ) : '',
				]
			) . ';',
			'before'
		);
	}

	/**
	 * Markup of the block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public function render( $attributes ) {
		if ( ! function_exists( 'wc_get_products' ) ) {
			return '';
		}

		$attributes = is_array( $attributes ) ? $attributes : [];
		$products   = $this->get_products( $attributes );

		wp_enqueue_style( generate_block_asset_handle( self::NAME, 'style' ) );

		ob_start();

		if ( ! $products ) {
			?>
			<h3 class="wppNoProductFound ppblockNoProductFound"><?php esc_html_e( 'No product found! Please add some or change query...', 'popular-products-block' ); ?></h3>
			<?php
			return ob_get_clean();
		}

		$block_id = preg_replace( '/[^A-Za-z0-9_-]/', '', is_string( $attributes['cId'] ?? '' ) ? $attributes['cId'] ?? '' : '' );
		$id       = 'wppPopularProducts-' . $block_id;
		$classes  = 'wp-block-wpp-popular-products ' . $this->class_name( $attributes ) . ' align' . $this->align( $attributes );
		$columns  = is_array( $attributes['columns'] ?? null ) ? $attributes['columns'] : [];
		?>
		<div class="<?php echo esc_attr( $classes ); ?>" id="<?php echo esc_attr( $id ); ?>">
			<?php
			if ( '' !== $block_id ) {
				$this->add_styles( $attributes, $id );
			}

			printf(
				'<div class="wppPopularProducts columns-%1$d columns-tablet-%2$d columns-mobile-%3$d ppblockProducts ppblockColumns-%1$d ppblockColumns-tablet-%2$d ppblockColumns-mobile-%3$d">',
				(int) $this->columns( $columns, 'desktop', 3 ),
				(int) $this->columns( $columns, 'tablet', 2 ),
				(int) $this->columns( $columns, 'mobile', 1 )
			);

			foreach ( $products as $product ) {
				$this->product( $product, $attributes );
			}
			?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * The best-selling products that every visitor may see: published, not hidden from the catalog
	 * and not protected by a password.
	 *
	 * @param array $attributes Block attributes.
	 * @return WC_Product[]
	 */
	private function get_products( $attributes ) {
		$limit = is_numeric( $attributes['productsPerPage'] ?? null ) ? (int) $attributes['productsPerPage'] : 9;

		return wc_get_products(
			[
				'status'       => 'publish',
				'visibility'   => 'catalog',
				'has_password' => false,
				'limit'        => max( 1, min( self::MAX_PRODUCTS, $limit ) ),
				'meta_key'     => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Sorting by sales is what the block does.
				'orderby'      => [
					'meta_value_num' => 'DESC',
					'date'           => 'DESC',
				],
				'order'        => 'DESC',
				'stock_status' => $this->strings( $attributes['stockStatus'] ?? 'instock' ),
				'category'     => $this->strings( $attributes['selectedCategories'] ?? [] ),
			]
		);
	}

	/**
	 * Adds the CSS of one block to the page, and its Google fonts when an administrator allowed them.
	 *
	 * On a page the CSS goes through the style queue. The block editor preview, the REST API and Ajax only
	 * get the markup of the block, so there the CSS is printed with it.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $id         Id of the block element.
	 * @return void
	 */
	private function add_styles( $attributes, $id ) {
		$css   = PPBlock_CSS::block( $attributes, $id );
		$fonts = [];

		if ( PPBlock_Settings::google_fonts() ) {
			foreach ( PPBlock_CSS::TYPOGRAPHIES as $key ) {
				$fonts[] = PPBlock_CSS::google_font_url( $attributes[ $key ] ?? [] );
			}
			$fonts = array_unique( array_filter( $fonts ) );
		}

		if ( wp_is_serving_rest_request() || wp_doing_ajax() ) {
			foreach ( $fonts as $url ) {
				$css = "@import url(\"$url\");\n" . $css;
			}

			// PPBlock_CSS checks every value and never returns "<"; wp_strip_all_tags() is a second guard.
			echo '<style>' . wp_strip_all_tags( $css ) . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return;
		}

		foreach ( $fonts as $url ) {
			// Google Fonts takes no version.
			wp_enqueue_style( 'ppblock-font-' . substr( md5( $url ), 0, 12 ), $url, [], null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		}

		// A style of its own for each block: it also prints when the block stylesheet is already on the page.
		$handle = 'ppblock-' . substr( md5( $css ), 0, 12 );

		if ( ! wp_style_is( $handle, 'registered' ) ) {
			wp_register_style( $handle, false, [ generate_block_asset_handle( self::NAME, 'style' ) ], PPBLOCK_VERSION );
			wp_add_inline_style( $handle, $css );
		}

		wp_enqueue_style( $handle );
	}

	/**
	 * Prints one product. The old class names (wppProduct, productTitle…) stay next to the ppblock ones, because
	 * sites may use them in their own CSS.
	 *
	 * @param WC_Product $product    Product.
	 * @param array      $attributes Block attributes.
	 * @return void
	 */
	private function product( $product, $attributes ) {
		$id   = $product->get_id();
		$link = $product->get_permalink();
		?>
		<article class="wppProduct wppProduct-<?php echo esc_attr( $id ); ?> ppblockProduct ppblockProduct-<?php echo esc_attr( $id ); ?>">
			<?php if ( ! empty( $attributes['isImage'] ) ) : ?>
				<a href="<?php echo esc_url( $link ); ?>">
					<figure class="wppProductImg ppblockProductImg">
						<?php if ( has_post_thumbnail( $id ) ) : ?>
							<?php echo wp_kses_post( get_the_post_thumbnail( $id ) ); ?>
						<?php else : ?>
							<img src="<?php echo esc_url( wc_placeholder_img_src() ); ?>" alt="<?php esc_attr_e( 'Placeholder', 'popular-products-block' ); ?>" />
						<?php endif; ?>
					</figure>
				</a>
			<?php endif; ?>

			<div class="wppProductDetails ppblockProductDetails">
				<?php if ( ! empty( $attributes['isTitle'] ) ) : ?>
					<h3 class="productTitle ppblockTitle">
						<?php // The spaces around the title are kept from 2.0.3: Safari can break a long title elsewhere without them. ?>
						<a href="<?php echo esc_url( $link ); ?>">
							<?php echo wp_kses_post( $product->get_title() ); ?>
						</a>
					</h3>
				<?php endif; ?>

				<?php if ( ! empty( $attributes['isRating'] ) ) : ?>
					<div class="productRating ppblockRating">
						<?php echo wp_kses_post( wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() ) ); ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $attributes['isPrice'] ) ) : ?>
					<div class="productPrice ppblockPrice">
						<?php echo wp_kses_post( $product->get_price_html() ); ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $attributes['isAddToCartBtn'] ) ) : ?>
					<div class="productAddToCartArea ppblockCart">
						<a
							href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
							aria-label="<?php echo esc_attr( wp_strip_all_tags( $product->add_to_cart_description() ) ); ?>"
							data-quantity="1"
							data-product_id="<?php echo esc_attr( $id ); ?>"
							data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
							rel="nofollow"
							class="button add_to_cart_button<?php echo $this->has_ajax_cart( $product ) ? ' ajax_add_to_cart' : ''; ?>"
						><?php echo esc_html( $product->add_to_cart_text() ); ?></a>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $product->is_on_sale() ) : ?>
				<div class="productOnSale ppblockOnSale">
					<span aria-hidden="true"><?php esc_html_e( 'Sale', 'popular-products-block' ); ?></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Product on sale', 'popular-products-block' ); ?></span>
				</div>
			<?php endif; ?>
		</article>
		<?php
	}

	/**
	 * Whether the button adds the product without leaving the page.
	 *
	 * @param WC_Product $product Product.
	 * @return bool
	 */
	private function has_ajax_cart( $product ) {
		return $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && ( $product->is_in_stock() || $product->backorders_allowed() );
	}

	/**
	 * Number of columns on a device.
	 *
	 * @param array  $columns  Saved columns.
	 * @param string $device   Device.
	 * @param int    $fallback Used when nothing is saved.
	 * @return int
	 */
	private function columns( $columns, $device, $fallback ) {
		return is_numeric( $columns[ $device ] ?? null ) ? max( 1, min( 12, (int) $columns[ $device ] ) ) : $fallback;
	}

	/**
	 * Alignment of the block: the first word of the saved value when it is a known alignment, otherwise ''. So
	 * the value can add no other class, and a block keeps its width: an unknown alignment never had any CSS.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private function align( $attributes ) {
		$align = preg_split( '/\s/', $this->text( $attributes, 'align' ), 2 )[0];

		return in_array( $align, self::ALIGNMENTS, true ) ? $align : '';
	}

	/**
	 * Additional CSS classes of the block, as typed, without shortcodes: WordPress would run them inside the
	 * class attribute.
	 *
	 * Not sanitize_html_class(): it removes characters that real class names use, such as the ":", "/" and "["
	 * of "md:w-1/2" and "w-[10px]". esc_attr() makes every name safe to print.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private function class_name( $attributes ) {
		$classes = $this->text( $attributes, 'className' );

		// Again until nothing changes: removing one shortcode can put the parts of another one together.
		do {
			$before  = $classes;
			$classes = strip_shortcodes( $before );
		} while ( $classes !== $before );

		return $classes;
	}

	/**
	 * A text attribute.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $key        Attribute.
	 * @return string
	 */
	private function text( $attributes, $key ) {
		return is_string( $attributes[ $key ] ?? null ) ? $attributes[ $key ] : '';
	}

	/**
	 * A list of strings for the product query.
	 *
	 * @param mixed $value Saved value.
	 * @return string[]
	 */
	private function strings( $value ) {
		return array_values( array_filter( (array) $value, 'is_string' ) );
	}
}
