<?php
namespace Forumax_Pro\RealTimeAlerts;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class RealTimeAlerts_Actions
 */
class RealTimeAlerts_Actions {

	/**
	 * Initialize actions.
	 */
	public function __construct() {
		add_action( 'wp_ajax_forumax_check_new_topics', array( $this, 'check_new_topics' ) );
		add_action( 'wp_ajax_nopriv_forumax_check_new_topics', array( $this, 'check_new_topics' ) );

		// Notification Bell (logged-in users only).
		add_action( 'wp_ajax_bbpc_get_notification_count', array( $this, 'get_notification_count' ) );
	}

	/**
	 * AJAX handler to check for new topics.
	 */
	public function check_new_topics() {
		check_ajax_referer( 'forumax-nonce', 'nonce' );

		$last_check = isset( $_POST['last_check'] ) ? sanitize_text_field( $_POST['last_check'] ) : '';

		if ( empty( $last_check ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Missing last_check timestamp', 'forumax-pro' ) ) );
		}

		$args = array(
			'post_type'      => 'topic',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'orderby'        => 'modified',
			'no_found_rows'  => false,
			'date_query'     => array(
				array(
					'column' => 'post_modified_gmt',
					'after'  => $last_check,
				),
			),
		);

		$new_topics_query = new \WP_Query( $args );
		$count            = $new_topics_query->found_posts;

		if ( $count > 0 ) {
			$latest_topic_id = $new_topics_query->posts[0];
			wp_send_json_success( array(
				'count' => $count,
				'url'   => get_permalink( $latest_topic_id ),
				'now'   => current_time( 'mysql', 1 ),
			) );
		} else {
			wp_send_json_success( array(
				'count' => 0,
				'now'   => current_time( 'mysql', 1 ),
			) );
		}
	}

	/**
	 * Get notification count via AJAX (logged-in users only).
	 */
	public function get_notification_count() {
		if ( ! is_user_logged_in() ) {
			wp_die();
		}

		if ( function_exists( 'bbpc_notification_unread_count' ) ) {
			echo bbpc_notification_unread_count();
		}
		wp_die();
	}
}
