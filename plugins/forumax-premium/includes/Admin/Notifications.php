<?php
namespace Forumax_Pro\Admin;

/**
 * Class Admin_Actions
 * @package Forumax_Pro\Admin
 */
class Notifications {
	function __construct() {
        // post type for notification
        add_action( 'init', [ $this, 'bbpc_notification_post_type' ] );
	}	

	/**
	 * Forumax Notification
	 */
	public function bbpc_notification_post_type() {
        $labels = array(
            'name'                  => _x( 'Notifications', 'Post Type General Name', 'forumax-pro' ),
            'singular_name'         => _x( 'Notification', 'Post Type Singular Name', 'forumax-pro' ),
            'menu_name'             => __( 'Notifications', 'forumax-pro' ),
            'name_admin_bar'        => __( 'Notifications', 'forumax-pro' ),
            'archives'              => __( 'Item Archives', 'forumax-pro' ),
            'attributes'            => __( 'Item Attributes', 'forumax-pro' ),
            'parent_item_colon'     => __( 'Parent Item:', 'forumax-pro' ),
            'all_items'             => __( 'All Items', 'forumax-pro' ),
            'add_new_item'          => __( 'Add New Item', 'forumax-pro' ),
            'add_new'               => __( 'Add New', 'forumax-pro' ),
            'new_item'              => __( 'New Item', 'forumax-pro' ),
            'edit_item'             => __( 'Edit Item', 'forumax-pro' ),
            'update_item'           => __( 'Update Item', 'forumax-pro' )
        );
        register_post_type('bbpc-notification', [
            'public'        => false,
            'labels'        => $labels,
            'supports'      => ['title', 'editor', 'author'],
            'show_ui'       => false
        ]);
    }
	// Notification ended
}