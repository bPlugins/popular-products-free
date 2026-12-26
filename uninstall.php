<?php
/**
 * Uninstall Popular Products Block.
 *
 * WordPress runs this file (instead of an uninstall callback) when the plugin is deleted. Earlier builds
 * loaded an SDK that registered an uninstall callback (FSActivate::_uninstall_plugin) on sites that opted
 * in; that class is no longer shipped, so a stale callback would make deleting the plugin fail. When this
 * file exists, WordPress removes that stale callback itself and runs this file instead.
 *
 * No data is deleted: blocks, ShortCode posts and settings stay, as in every earlier version.
 *
 * @package PopularProductsBlock
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
