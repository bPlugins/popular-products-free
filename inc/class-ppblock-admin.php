<?php
/**
 * Admin menu, dashboard page and admin assets.
 *
 * @package PopularProductsBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The "Popular Products" menu with the dashboard. The ShortCodes screens add themselves (show_in_menu).
 */
class PPBlock_Admin {

	/**
	 * Dashboard page slug (unchanged, so bookmarks keep working).
	 */
	const SLUG = 'popular-products-dashboard';

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', [ $this, 'add_menu' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
	}

	/**
	 * Address of a dashboard page.
	 *
	 * @param string $route Dashboard route, e.g. "pricing".
	 * @return string
	 */
	public static function dashboard_url( $route ) {
		return admin_url( 'admin.php?page=' . self::SLUG . '#/' . $route );
	}

	/**
	 * Whether the current screen belongs to this plugin: the dashboard or the ShortCodes screens.
	 *
	 * @return bool
	 */
	public static function is_plugin_screen() {
		$screen = get_current_screen();

		return $screen && ( 'toplevel_page_' . self::SLUG === $screen->id || PPBlock_Shortcode::POST_TYPE === $screen->post_type );
	}

	/**
	 * Adds the menu and its first page.
	 *
	 * @return void
	 */
	public function add_menu() {
		add_menu_page(
			__( 'Popular Products - bPlugins', 'popular-products-block' ),
			__( 'Popular Products', 'popular-products-block' ),
			// WordPress checks this capability for the ShortCodes list too, and Editors may use that list. The
			// dashboard keeps its own check below.
			current_user_can( 'manage_options' ) ? 'manage_options' : 'edit_pages',
			self::SLUG,
			[ $this, 'render_dashboard' ],
			'dashicons-screenoptions',
			26
		);

		add_submenu_page(
			self::SLUG,
			__( 'Help And Demo', 'popular-products-block' ),
			__( 'Help And Demo', 'popular-products-block' ),
			'manage_options',
			self::SLUG,
			[ $this, 'render_dashboard' ],
			0
		);
	}

	/**
	 * Container of the dashboard React app (build/admin-dashboard.js).
	 *
	 * @return void
	 */
	public function render_dashboard() {
		$info = [
			'version'          => PPBLOCK_VERSION,
			'adminUrl'         => admin_url(),
			'googleFonts'      => PPBlock_Settings::google_fonts(),
			'googleFontsNonce' => wp_create_nonce( PPBlock_Settings::NONCE ),
		];
		?>
		<div id="popular-products-dashboard" data-info="<?php echo esc_attr( wp_json_encode( $info ) ); ?>"></div>
		<?php
	}

	/**
	 * Loads the dashboard and the shortcode column assets, each on its own screen only.
	 *
	 * @param string $hook Current admin page.
	 * @return void
	 */
	public function enqueue_assets( $hook ) {
		if ( 'toplevel_page_' . self::SLUG === $hook ) {
			// wp-util provides wp.ajax for the Settings page; it is a global, so build/admin-dashboard.asset.php does not list it.
			$this->enqueue_build_asset( 'admin-dashboard', 'ppblock-dashboard', [ 'wp-util' ] );
		}

		if ( 'edit.php' === $hook && self::is_plugin_screen() ) {
			$this->enqueue_build_asset( 'admin-post', 'ppblock-shortcodes' );
		}
	}

	/**
	 * Enqueues build/{name}.js and .css with the dependencies and version from build/{name}.asset.php.
	 *
	 * @param string $name       Build entry name.
	 * @param string $handle     Script and style handle.
	 * @param array  $extra_deps Script dependencies the asset file does not list.
	 * @return void
	 */
	private function enqueue_build_asset( $name, $handle, $extra_deps = [] ) {
		$asset = require PPBLOCK_DIR_PATH . 'build/' . $name . '.asset.php';

		wp_enqueue_script( $handle, PPBLOCK_DIR_URL . 'build/' . $name . '.js', array_merge( $asset['dependencies'], $extra_deps ), $asset['version'], true );
		wp_set_script_translations( $handle, 'popular-products-block', PPBLOCK_DIR_PATH . 'languages' );
		wp_enqueue_style( $handle, PPBLOCK_DIR_URL . 'build/' . $name . '.css', [], $asset['version'] );
	}
}
