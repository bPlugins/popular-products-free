<?php
/**
 * Plugin settings: "Load Google Fonts".
 *
 * @package PopularProductsBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stores the plugin settings (option ppblock_settings), saves the dashboard switch and asks administrators of
 * sites that already use a Google font for permission.
 *
 * The setting is off on a new site. A site whose blocks already used a Google font before the update keeps it.
 */
class PPBlock_Settings {

	const OPTION = 'ppblock_settings';

	/**
	 * Nonce of the dashboard switch.
	 */
	const NONCE = 'ppblock_google_fonts';

	/**
	 * Admin action and nonce of the question about Google Fonts.
	 */
	const ANSWER = 'ppblock_google_fonts_answer';

	/**
	 * Hooks.
	 */
	public function __construct() {
		// Before PPBlock_Block::register(), which passes the setting to the editor.
		add_action( 'init', [ $this, 'keep_google_fonts' ], 5 );
		add_action( 'wp_ajax_ppblock_save_google_fonts', [ $this, 'save_google_fonts' ] );
		add_action( 'admin_notices', [ $this, 'google_fonts_notice' ] );
		add_action( 'admin_post_' . self::ANSWER, [ $this, 'save_answer' ] );
	}

	/**
	 * All settings, merged with the defaults.
	 *
	 * @return array
	 */
	public static function get_options() {
		$options = get_option( self::OPTION, [] );

		return wp_parse_args(
			is_array( $options ) ? $options : [],
			[
				// Whether a Google font chosen in a block's Typography loads from Google.
				'google_fonts'        => false,
				// Whether an administrator chose that value.
				'google_fonts_chosen' => false,
				// Whether to ask: a block of this site already uses a Google font.
				'google_fonts_ask'    => false,
			]
		);
	}

	/**
	 * Saves some settings.
	 *
	 * @param array $new_options Settings to change.
	 * @return bool
	 */
	public static function update_options( $new_options ) {
		return update_option( self::OPTION, array_merge( self::get_options(), $new_options ) );
	}

	/**
	 * Whether Google Fonts may load (fonts.googleapis.com). Off unless an administrator turned it on.
	 *
	 * @return bool
	 */
	public static function google_fonts() {
		return (bool) self::get_options()['google_fonts'];
	}

	/**
	 * Looks once, on the first request after the installation or the update, whether a saved block already uses a
	 * Google font. Then the fonts stay on, as in version 2.0.3; on every other site they are off. An administrator
	 * can change it under Settings.
	 *
	 * @return void
	 */
	public function keep_google_fonts() {
		if ( false !== get_option( self::OPTION, false ) ) {
			return;
		}

		self::update_options( [ 'google_fonts' => $this->site_uses_google_font() ] );
	}

	/**
	 * True when a saved block (post, page, ShortCode post, pattern, template or block widget) has a Google font.
	 *
	 * @return bool
	 */
	private function site_uses_google_font() {
		global $wpdb;

		foreach ( (array) get_option( 'widget_block', [] ) as $widget ) {
			if ( is_array( $widget ) && ! empty( $widget['content'] ) && is_string( $widget['content'] ) && $this->blocks_use_google_font( parse_blocks( $widget['content'] ) ) ) {
				return true;
			}
		}

		// One-time scan, so no cache.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_content LIKE %s AND post_type <> 'revision' AND post_status <> 'auto-draft'",
				'%' . $wpdb->esc_like( '<!-- wp:' . PPBlock_Block::NAME ) . '%' . $wpdb->esc_like( '"fontFamily":"' ) . '%'
			)
		);

		foreach ( $ids as $id ) {
			$post = get_post( $id );

			if ( $post && $this->blocks_use_google_font( parse_blocks( $post->post_content ) ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Whether one of these blocks, or a block inside them, would load a Google font.
	 *
	 * @param array $blocks Parsed blocks.
	 * @return bool
	 */
	private function blocks_use_google_font( $blocks ) {
		foreach ( (array) $blocks as $block ) {
			if ( PPBlock_Block::NAME === ( $block['blockName'] ?? '' ) ) {
				foreach ( PPBlock_CSS::TYPOGRAPHIES as $key ) {
					if ( '' !== PPBlock_CSS::google_font_url( $block['attrs'][ $key ] ?? [] ) ) {
						return true;
					}
				}
			}

			if ( ! empty( $block['innerBlocks'] ) && $this->blocks_use_google_font( $block['innerBlocks'] ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Asks, on this plugin's own screens, whether the Google fonts chosen in the blocks may load.
	 *
	 * @return void
	 */
	public function google_fonts_notice() {
		$options = self::get_options();

		if ( ! $options['google_fonts_ask'] || $options['google_fonts_chosen'] || ! current_user_can( 'manage_options' ) || ! PPBlock_Admin::is_plugin_screen() ) {
			return;
		}
		?>
		<div class="notice notice-info">
			<p>
				<strong><?php esc_html_e( 'Some of your Popular Products blocks use a Google font. Load Google Fonts?', 'popular-products-block' ); ?></strong><br>
				<?php esc_html_e( 'The font then loads from fonts.googleapis.com and fonts.gstatic.com, and each visitor\'s browser sends its IP address to Google. Until you turn it on, these blocks show a standard font. You can change this later under Popular Products > Help And Demo > Settings.', 'popular-products-block' ); ?>
			</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="<?php echo esc_attr( self::ANSWER ); ?>">
				<?php wp_nonce_field( self::ANSWER ); ?>
				<p>
					<button type="submit" class="button button-primary" name="google_fonts" value="1"><?php esc_html_e( 'Turn on Google Fonts', 'popular-products-block' ); ?></button>
					<button type="submit" class="button" name="google_fonts" value="0"><?php esc_html_e( 'Keep them off', 'popular-products-block' ); ?></button>
				</p>
			</form>
		</div>
		<?php
	}

	/**
	 * Saves the answer to google_fonts_notice().
	 *
	 * @return void
	 */
	public function save_answer() {
		check_admin_referer( self::ANSWER );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to perform this action.', 'popular-products-block' ), '', [ 'response' => 403 ] );
		}

		self::update_options(
			[
				'google_fonts'        => isset( $_POST['google_fonts'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['google_fonts'] ) ),
				'google_fonts_chosen' => true,
			]
		);

		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
		exit;
	}

	/**
	 * Saves the dashboard "Load Google Fonts" switch via AJAX: reads $_POST['nonce'] and $_POST['enabled'].
	 *
	 * @return void
	 */
	public function save_google_fonts() {
		check_ajax_referer( self::NONCE, 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'You do not have permission to perform this action.', 'popular-products-block' ) ], 403 );
		}

		$enabled = isset( $_POST['enabled'] ) && 'true' === sanitize_text_field( wp_unslash( $_POST['enabled'] ) );

		self::update_options(
			[
				'google_fonts'        => $enabled,
				'google_fonts_chosen' => true,
			]
		);

		wp_send_json_success(
			[
				'enabled' => $enabled,
				'message' => $enabled
					? __( 'Google Fonts are on. Fonts chosen in a block now load from Google.', 'popular-products-block' )
					: __( 'Google Fonts are off. Nothing is loaded from Google.', 'popular-products-block' ),
			]
		);
	}
}
