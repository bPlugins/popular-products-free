<?php
/**
 * REST access to the ShortCodes (/wp/v2/wppb).
 *
 * @package PopularProductsBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The post type is not public, but the block editor needs it in the REST API, and there WordPress shows published
 * posts to everyone. Here only users who may edit ShortCodes can read them. The [wppb] shortcode does not use the
 * REST API.
 */
class PPBlock_REST_Controller extends WP_REST_Posts_Controller {

	/**
	 * Whether the user may read the list.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return true|WP_Error
	 */
	public function get_items_permissions_check( $request ) {
		return $this->can_edit() ? parent::get_items_permissions_check( $request ) : $this->forbidden();
	}

	/**
	 * Whether the user may read one ShortCode.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return bool|WP_Error
	 */
	public function get_item_permissions_check( $request ) {
		return $this->can_edit() ? parent::get_item_permissions_check( $request ) : $this->forbidden();
	}

	/**
	 * Whether the user may edit ShortCodes.
	 *
	 * @return bool
	 */
	private function can_edit() {
		return current_user_can( get_post_type_object( $this->post_type )->cap->edit_posts );
	}

	/**
	 * The answer for everyone else.
	 *
	 * @return WP_Error
	 */
	private function forbidden() {
		return new WP_Error( 'rest_forbidden', __( 'You do not have permission to perform this action.', 'popular-products-block' ), [ 'status' => rest_authorization_required_code() ] );
	}
}
