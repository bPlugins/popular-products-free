<?php
/**
 * "ShortCodes" post type (wppb) and the [wppb id="N"] shortcode.
 *
 * @package PopularProductsBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post type, shortcode and the shortcode column of the ShortCodes list.
 */
class PPBlock_Shortcode {

	/**
	 * Post type and shortcode name (stored in users' content: never rename).
	 */
	const POST_TYPE = 'wppb';

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'register_post_type' ] );
		add_shortcode( self::POST_TYPE, [ $this, 'shortcode' ] );
		add_filter( 'manage_wppb_posts_columns', [ $this, 'manage_columns' ] );
		add_action( 'manage_wppb_posts_custom_column', [ $this, 'manage_custom_column' ], 10, 2 );
		add_filter( 'use_block_editor_for_post', [ $this, 'use_block_editor' ], 999, 2 );
	}

	/**
	 * Registers the post type. A new ShortCode starts with a Popular Products block; other blocks can be added.
	 *
	 * @return void
	 */
	public function register_post_type() {
		register_post_type(
			self::POST_TYPE,
			[
				'labels'                => [
					'name'          => __( 'ShortCodes', 'popular-products-block' ),
					'singular_name' => __( 'ShortCode', 'popular-products-block' ),
					'add_new'       => __( 'Add New', 'popular-products-block' ),
					'add_new_item'  => __( 'Add New ShortCode', 'popular-products-block' ),
					'edit_item'     => __( 'Edit ShortCode', 'popular-products-block' ),
					'new_item'      => __( 'New ShortCode', 'popular-products-block' ),
					'view_item'     => __( 'View ShortCode', 'popular-products-block' ),
					'search_items'  => __( 'Search ShortCodes', 'popular-products-block' ),
					'not_found'     => __( 'No ShortCodes found.', 'popular-products-block' ),
				],
				'public'                => false,
				'show_ui'               => true,
				'show_in_rest'          => true,
				'rest_controller_class' => PPBlock_REST_Controller::class,
				'publicly_queryable'    => false,
				'exclude_from_search'   => true,
				'has_archive'           => false,
				// No page addresses: with them, a page named "wppb" loses its child pages.
				'rewrite'               => false,
				'query_var'             => false,
				'hierarchical'          => false,
				'show_in_menu'          => PPBlock_Admin::SLUG,
				'capability_type'       => 'page',
				'supports'              => [ 'title', 'editor' ],
				'template'              => [ [ PPBlock_Block::NAME ] ],
			]
		);
	}

	/**
	 * [wppb id="N"]: shows ShortCode post N. Drafts, private and scheduled posts only show for users who may
	 * read or edit them.
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public function shortcode( $atts ) {
		$atts    = shortcode_atts( [ 'id' => 0 ], $atts, self::POST_TYPE );
		$post_id = absint( $atts['id'] );
		$post    = $post_id ? get_post( $post_id ) : null;

		if ( ! $post || self::POST_TYPE !== $post->post_type ) {
			return '';
		}

		if ( post_password_required( $post ) ) {
			return get_the_password_form( $post );
		}

		switch ( $post->post_status ) {
			case 'publish':
				return $this->content( $post );

			case 'private':
				return current_user_can( 'read_post', $post_id ) ? $this->content( $post ) : '';

			case 'draft':
			case 'pending':
			case 'future':
				return current_user_can( 'edit_post', $post_id ) ? $this->content( $post ) : '';
		}

		return '';
	}

	/**
	 * Content of a ShortCode post.
	 *
	 * @param WP_Post $shortcode_post ShortCode post.
	 * @return string
	 */
	private function content( $shortcode_post ) {
		static $rendering = [];

		// A ShortCode post that contains its own shortcode would never end.
		if ( '' === $shortcode_post->post_content || isset( $rendering[ $shortcode_post->ID ] ) ) {
			return '';
		}

		$rendering[ $shortcode_post->ID ] = true;

		$old_post        = $GLOBALS['post'] ?? null;
		$GLOBALS['post'] = $shortcode_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Restored below.
		setup_postdata( $shortcode_post );

		$content = apply_filters( 'the_content', $shortcode_post->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core filter.

		wp_reset_postdata();
		$GLOBALS['post'] = $old_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

		unset( $rendering[ $shortcode_post->ID ] );

		return $content;
	}

	/**
	 * Adds the ShortCode column.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public function manage_columns( $columns ) {
		unset( $columns['date'] );
		$columns['shortcode'] = __( 'ShortCode', 'popular-products-block' );
		$columns['date']      = __( 'Date', 'popular-products-block' );

		return $columns;
	}

	/**
	 * Prints the click-to-copy shortcode (handled by build/admin-post.js).
	 *
	 * @param string $column  Column name.
	 * @param int    $post_id Post ID.
	 * @return void
	 */
	public function manage_custom_column( $column, $post_id ) {
		if ( 'shortcode' !== $column ) {
			return;
		}

		printf(
			'<div class="ppblockAdminShortcode"><input value="%1$s" readonly aria-label="%2$s"><span class="ppblockTooltip">%3$s</span></div>',
			esc_attr( sprintf( '[wppb id="%d"]', $post_id ) ),
			esc_attr__( 'ShortCode', 'popular-products-block' ),
			esc_html__( 'Copy To Clipboard', 'popular-products-block' )
		);
	}

	/**
	 * ShortCode posts always use the block editor.
	 *
	 * @param bool    $use_block_editor Whether to use the block editor.
	 * @param WP_Post $post             Post.
	 * @return bool
	 */
	public function use_block_editor( $use_block_editor, $post ) {
		return isset( $post->post_type ) && self::POST_TYPE === $post->post_type ? true : $use_block_editor;
	}
}
