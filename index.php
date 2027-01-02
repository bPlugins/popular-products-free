<?php
/**
 * Plugin Name:       Popular Products Block
 * Description:       Show your best-selling WooCommerce products in a block or with a shortcode.
 * Version:           2.0.4
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            bPlugins
 * Author URI:        https://bplugins.com
 * License:           GPLv3 or later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       popular-products-block
 *
 * @package PopularProductsBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Whether Popular Products Block Pro is active on this site (single site or network-wide).
 * Pro replaces this free plugin and registers the same block, post type and shortcode, so while it is
 * active the free code does not load at all (and neither plugin has to deactivate the other). Pro loads
 * first and defines ppb_fs(); the folder check covers every other load order.
 * A closure, so no global function is declared just for this check.
 */
$ppblock_pro_active = ( static function () {
	if ( function_exists( 'ppb_fs' ) ) {
		return true;
	}

	$active = (array) get_option( 'active_plugins', [] );

	if ( is_multisite() ) {
		$active = array_merge( $active, array_keys( (array) get_site_option( 'active_sitewide_plugins', [] ) ) );
	}

	foreach ( $active as $plugin ) {
		if ( is_string( $plugin ) && 0 === strpos( $plugin, 'popular-products-block-pro/' ) ) {
			return true;
		}
	}

	return false;
} )();

if ( ! $ppblock_pro_active && ! defined( 'PPBLOCK_VERSION' ) ) {
	define( 'PPBLOCK_VERSION', '2.0.4' );
	define( 'PPBLOCK_DIR_URL', plugin_dir_url( __FILE__ ) );
	define( 'PPBLOCK_DIR_PATH', plugin_dir_path( __FILE__ ) );

	require_once PPBLOCK_DIR_PATH . 'inc/class-ppblock-settings.php';
	require_once PPBLOCK_DIR_PATH . 'inc/class-ppblock-cleanup.php';
	require_once PPBLOCK_DIR_PATH . 'inc/class-ppblock-css.php';
	require_once PPBLOCK_DIR_PATH . 'inc/class-ppblock-block.php';
	require_once PPBLOCK_DIR_PATH . 'inc/class-ppblock-rest-controller.php';
	require_once PPBLOCK_DIR_PATH . 'inc/class-ppblock-shortcode.php';
	require_once PPBLOCK_DIR_PATH . 'inc/class-ppblock-admin.php';

	/**
	 * Keeps the translations that a site made for version 2.0.3, whose text domain was "popular-products". Used
	 * only for a text without a translation in the current text domain.
	 *
	 * @param string $translation Translated text.
	 * @param string $text        Original text.
	 * @return string
	 */
	function ppblock_old_translation( $translation, $text ) {
		return $translation === $text ? get_translations_for_domain( 'popular-products' )->translate( $text ) : $translation;
	}

	add_filter( 'gettext_popular-products-block', 'ppblock_old_translation', 10, 2 );

	new PPBlock_Settings();
	new PPBlock_Cleanup();
	new PPBlock_Block();
	new PPBlock_Shortcode();
	new PPBlock_Admin();

	/**
	 * Adds the "Upgrade to Pro" link to this plugin's row on the Plugins screen. It opens the plugin's own
	 * Pricing page.
	 *
	 * @param array $links Action links.
	 * @return array
	 */
	function ppblock_plugin_action_links( $links ) {
		if ( current_user_can( 'manage_options' ) ) {
			$links['upgrade-to-pro'] = sprintf(
				'<a href="%s" style="%s">%s</a>',
				esc_url( PPBlock_Admin::dashboard_url( 'pricing' ) ),
				esc_attr( 'color:#d63638;font-weight:bold;' ),
				esc_html__( 'Upgrade to Pro', 'popular-products-block' )
			);
		}

		return $links;
	}

	add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'ppblock_plugin_action_links' );
}
