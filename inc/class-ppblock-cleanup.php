<?php
/**
 * One-time removal of data that earlier builds stored and nothing reads any more.
 *
 * @package PopularProductsBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Earlier builds loaded the Freemius Lite SDK, which stored:
 *
 * - option `popular-products-block-redirect`: whether the opt-in page had already been opened;
 * - this plugin's entries in option `fs_lite_accounts`: `fs_lite_accounts[ <section> ]['popular-products-block']`.
 *
 * The SDK is no longer shipped, so both are left over after an update. `fs_lite_accounts` is shared by every
 * plugin that uses Freemius Lite: only this plugin's entries go; other plugins' entries and the shared
 * `users` section stay. Posts, blocks, shortcodes and settings are never touched.
 *
 * They also registered page addresses for the post type wppb. Those go when WordPress rebuilds its list of
 * addresses, so that happens once here.
 */
class PPBlock_Cleanup {

	/**
	 * Option that records which cleanup ran. Raise VERSION to run a new cleanup once more.
	 */
	const OPTION = 'ppblock_cleanup_version';

	const VERSION = 2;

	/**
	 * Freemius Lite slug of this plugin (its key in fs_lite_accounts).
	 */
	const SLUG = 'popular-products-block';

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'admin_init', [ $this, 'maybe_clean_up' ] );
	}

	/**
	 * Runs the cleanup once per site, for an administrator on a normal wp-admin page.
	 *
	 * @return void
	 */
	public function maybe_clean_up() {
		if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( (int) get_option( self::OPTION, 0 ) >= self::VERSION ) {
			return;
		}

		delete_option( self::SLUG . '-redirect' );
		$this->remove_fs_lite_entries();
		flush_rewrite_rules( false );

		update_option( self::OPTION, self::VERSION );
	}

	/**
	 * Removes this plugin's entries from fs_lite_accounts and keeps everything else.
	 *
	 * @return void
	 */
	private function remove_fs_lite_entries() {
		$accounts = get_option( 'fs_lite_accounts' );

		if ( ! is_array( $accounts ) ) {
			return;
		}

		$changed = false;

		foreach ( $accounts as $section => $entries ) {
			// "users" is keyed by Freemius user id and shared by all plugins.
			if ( 'users' === $section || ! is_array( $entries ) || ! array_key_exists( self::SLUG, $entries ) ) {
				continue;
			}

			unset( $accounts[ $section ][ self::SLUG ] );
			$changed = true;
		}

		if ( $changed ) {
			update_option( 'fs_lite_accounts', $accounts );
		}
	}
}
