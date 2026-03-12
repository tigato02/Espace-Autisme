<?php
/**
 * Ajax Reply Handler
 *
 * Handles real-time AJAX reply submission for bbPress topics.
 * This is a Pro feature that allows replies to be submitted
 * without a full page reload.
 *
 * @package Forumax_Pro
 * @since   2.2.0
 */

namespace Forumax_Pro\Frontend;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Ajax_Reply
 *
 * Provides AJAX-based reply submission and rendering.
 */
class Ajax_Reply {

	/**
	 * Constructor.
	 *
	 * Register AJAX actions for logged-in users.
	 */
	public function __construct() {
		add_action( 'wp_ajax_frmx_ajax_reply', [ $this, 'handle_ajax_reply' ] );

		// Lightweight heartbeat check (available for logged-in and guest users).
		add_action( 'wp_ajax_frmx_reply_heartbeat', [ $this, 'reply_heartbeat' ] );
		add_action( 'wp_ajax_nopriv_frmx_reply_heartbeat', [ $this, 'reply_heartbeat' ] );

		// Fetch new replies HTML (only when heartbeat confirms new replies).
		add_action( 'wp_ajax_frmx_fetch_new_replies', [ $this, 'fetch_new_replies' ] );
		add_action( 'wp_ajax_nopriv_frmx_fetch_new_replies', [ $this, 'fetch_new_replies' ] );
	}

	/**
	 * Handle the AJAX reply submission.
	 *
	 * Validates input, creates the reply via bbPress core,
	 * and returns the rendered reply HTML.
	 *
	 * @return void
	 */
	public function handle_ajax_reply() {
		// Verify nonce for security.
		if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'frmx_ajax_reply_nonce' ) ) {
			wp_send_json_error( [
				'message' => esc_html__( 'Security check failed. Please refresh and try again.', 'forumax-pro' ),
			] );
		}

		// User must be logged in.
		if ( ! is_user_logged_in() ) {
			wp_send_json_error( [
				'message' => esc_html__( 'You must be logged in to reply.', 'forumax-pro' ),
			] );
		}

		// Validate topic ID.
		$topic_id = isset( $_POST['bbp_topic_id'] ) ? absint( $_POST['bbp_topic_id'] ) : 0;
		if ( empty( $topic_id ) || 'topic' !== get_post_type( $topic_id ) ) {
			wp_send_json_error( [
				'message' => esc_html__( 'Invalid topic.', 'forumax-pro' ),
			] );
		}

		// Validate reply content.
		$reply_content = isset( $_POST['bbp_reply_content'] ) ? wp_kses_post( wp_unslash( $_POST['bbp_reply_content'] ) ) : '';
		if ( empty( trim( wp_strip_all_tags( $reply_content ) ) ) ) {
			wp_send_json_error( [
				'message' => esc_html__( 'Reply content cannot be empty.', 'forumax-pro' ),
			] );
		}

		// Get forum ID from topic.
		$forum_id = bbp_get_topic_forum_id( $topic_id );
		if ( empty( $forum_id ) ) {
			wp_send_json_error( [
				'message' => esc_html__( 'Could not determine the forum for this topic.', 'forumax-pro' ),
			] );
		}

		// Check user capability to reply (use publish_replies check instead of
		// bbp_current_user_can_access_create_reply_form which requires page context).
		if ( ! bbp_current_user_can_publish_replies() ) {
			wp_send_json_error( [
				'message' => esc_html__( 'You do not have permission to reply to this topic.', 'forumax-pro' ),
			] );
		}

		// Check if user can view the forum.
		if ( ! bbp_user_can_view_forum( [ 'forum_id' => $forum_id ] ) ) {
			wp_send_json_error( [
				'message' => esc_html__( 'You do not have permission to reply to this topic.', 'forumax-pro' ),
			] );
		}

		// Check if topic is open for replies.
		if ( ! bbp_is_topic_open( $topic_id ) && ! current_user_can( 'moderate', $topic_id ) ) {
			wp_send_json_error( [
				'message' => esc_html__( 'This topic is closed to new replies.', 'forumax-pro' ),
			] );
		}

		// Check if topic is published.
		if ( 'publish' !== get_post_status( $topic_id ) && ! current_user_can( 'moderate', $topic_id ) ) {
			wp_send_json_error( [
				'message' => esc_html__( 'This topic is not available for replies.', 'forumax-pro' ),
			] );
		}

		// Check if forum is open.
		if ( function_exists( 'bbp_is_forum_open' ) && ! bbp_is_forum_open( $forum_id ) && ! current_user_can( 'moderate', $forum_id ) ) {
			wp_send_json_error( [
				'message' => esc_html__( 'This forum is closed to new replies.', 'forumax-pro' ),
			] );
		}

		// Prepare reply data.
		$reply_to    = isset( $_POST['bbp_reply_to'] ) ? absint( $_POST['bbp_reply_to'] ) : 0;
		$current_user = wp_get_current_user();

		$reply_data = [
			'post_parent'  => $topic_id,
			'post_status'  => bbp_get_public_status_id(),
			'post_type'    => bbp_get_reply_post_type(),
			'post_author'  => $current_user->ID,
			'post_content' => $reply_content,
			'post_title'   => sprintf(
				/* translators: 1: Reply To, 2: Topic title */
				esc_html__( 'Reply To: %s', 'forumax-pro' ),
				bbp_get_topic_title( $topic_id )
			),
		];

		// Insert the reply.
		$reply_id = wp_insert_post( $reply_data );

		if ( is_wp_error( $reply_id ) ) {
			wp_send_json_error( [
				'message' => esc_html__( 'Failed to submit reply. Please try again.', 'forumax-pro' ),
			] );
		}

		// Update bbPress meta data for the reply.
		bbp_update_reply( $reply_id, $topic_id, $forum_id, [], $current_user->ID, false, $reply_to );

		// Update reply meta.
		update_post_meta( $reply_id, '_bbp_forum_id', $forum_id );
		update_post_meta( $reply_id, '_bbp_topic_id', $topic_id );

		if ( ! empty( $reply_to ) ) {
			update_post_meta( $reply_id, '_bbp_reply_to', $reply_to );
		}

		// Handle subscription checkbox.
		if ( ! empty( $_POST['bbp_topic_subscription'] ) && bbp_is_subscriptions_active() ) {
			bbp_add_user_subscription( $current_user->ID, $topic_id );
		}

		// Handle anonymous posting (Pro feature).
		if ( ! empty( $_POST['anonymous_reply'] ) && function_exists( 'forumax_get_opt' ) && forumax_get_opt( 'anonymous_reply' ) ) {
			update_post_meta( $reply_id, '_bbp_anonymous_name', esc_html__( 'Anonymous', 'forumax-pro' ) );
		}

		/**
		 * Fire the bbPress new reply action.
		 *
		 * This triggers all hooks that depend on bbp_new_reply,
		 * including notifications, auto-approval, attachments, solved topics, etc.
		 */
		do_action( 'bbp_new_reply', $reply_id, $topic_id, $forum_id, [], $current_user->ID, false, $reply_to );

		// Fire post extras action.
		do_action( 'bbp_new_reply_post_extras', $reply_id );

		// Re-check reply status — hooks may have changed it (e.g., auto-approval set to pending).
		$reply_status = get_post_status( $reply_id );

		if ( 'pending' === $reply_status ) {
			// Reply is pending approval — don't render or cache it.
			wp_send_json_success( [
				'message'     => esc_html__( 'Your reply has been submitted and is awaiting approval.', 'forumax-pro' ),
				'html'        => '',
				'reply_id'    => $reply_id,
				'reply_count' => bbp_get_topic_reply_count( $topic_id ),
				'pending'     => true,
			] );
		}

		// Update the transient cache with the latest reply ID (only for published replies).
		$this->update_last_reply_cache( $topic_id, $reply_id );

		// Render the reply HTML using the existing template.
		$reply_html = $this->render_reply( $reply_id );

		// Get updated reply count.
		$reply_count = bbp_get_topic_reply_count( $topic_id );

		wp_send_json_success( [
			'message'     => esc_html__( 'Reply submitted successfully!', 'forumax-pro' ),
			'html'        => $reply_html,
			'reply_id'    => $reply_id,
			'reply_count' => $reply_count,
		] );
	}

	/**
	 * Lightweight heartbeat check for new replies.
	 *
	 * Only returns the latest reply ID and count — no HTML rendering.
	 * This is extremely cheap: just a transient read + a count query.
	 *
	 * @return void
	 */
	public function reply_heartbeat() {
		// Verify nonce.
		if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'frmx_ajax_reply_nonce' ) ) {
			wp_send_json_error( [ 'message' => 'Invalid nonce.' ] );
		}

		$topic_id      = isset( $_POST['topic_id'] ) ? absint( $_POST['topic_id'] ) : 0;
		$last_reply_id = isset( $_POST['last_reply_id'] ) ? absint( $_POST['last_reply_id'] ) : 0;

		if ( empty( $topic_id ) ) {
			wp_send_json_error( [ 'message' => 'Invalid topic.' ] );
		}

		// Get cached latest reply ID (cheap transient read).
		$cached_last_id = $this->get_last_reply_cache( $topic_id );

		// Determine if there are new replies.
		$has_new = ( $cached_last_id > $last_reply_id );

		wp_send_json_success( [
			'has_new'       => $has_new,
			'last_reply_id' => $cached_last_id,
		] );
	}

	/**
	 * Fetch new replies HTML.
	 *
	 * Called only when the heartbeat confirms new replies exist.
	 * This is the heavier operation that renders full reply HTML.
	 *
	 * @return void
	 */
	public function fetch_new_replies() {
		// Verify nonce.
		if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'frmx_ajax_reply_nonce' ) ) {
			wp_send_json_error( [ 'message' => 'Invalid nonce.' ] );
		}

		$topic_id      = isset( $_POST['topic_id'] ) ? absint( $_POST['topic_id'] ) : 0;
		$last_reply_id = isset( $_POST['last_reply_id'] ) ? absint( $_POST['last_reply_id'] ) : 0;

		if ( empty( $topic_id ) ) {
			wp_send_json_error( [ 'message' => 'Invalid topic.' ] );
		}

		// Query for replies newer than the last known reply ID.
		global $wpdb;

		// Use direct DB query for performance — only get IDs.
		$reply_ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_parent = %d AND post_type = %s AND post_status = %s AND ID > %d ORDER BY ID ASC LIMIT 20",
				$topic_id,
				bbp_get_reply_post_type(),
				bbp_get_public_status_id(),
				$last_reply_id
			)
		);

		$new_replies = [];
		$new_last_id = $last_reply_id;

		if ( ! empty( $reply_ids ) ) {
			foreach ( $reply_ids as $reply_id ) {
				$reply_id    = absint( $reply_id );
				$new_replies[] = [
					'id'   => $reply_id,
					'html' => $this->render_reply( $reply_id ),
				];

				if ( $reply_id > $new_last_id ) {
					$new_last_id = $reply_id;
				}
			}
		}

		$reply_count = bbp_get_topic_reply_count( $topic_id );

		wp_send_json_success( [
			'new_replies'   => $new_replies,
			'last_reply_id' => $new_last_id,
			'reply_count'   => $reply_count,
		] );
	}

	/**
	 * Update the transient cache with the latest reply ID for a topic.
	 *
	 * @param int $topic_id The topic post ID.
	 * @param int $reply_id The latest reply post ID.
	 * @return void
	 */
	private function update_last_reply_cache( $topic_id, $reply_id ) {
		set_transient( 'frmx_last_reply_' . $topic_id, absint( $reply_id ), HOUR_IN_SECONDS );
	}

	/**
	 * Get the cached latest reply ID for a topic.
	 *
	 * Falls back to a direct DB query if no cache exists.
	 *
	 * @param int $topic_id The topic post ID.
	 * @return int The latest reply ID.
	 */
	private function get_last_reply_cache( $topic_id ) {
		$cached = get_transient( 'frmx_last_reply_' . $topic_id );

		if ( false !== $cached ) {
			return absint( $cached );
		}

		// Cache miss — get from DB with a lightweight query.
		global $wpdb;

		$last_id = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT MAX(ID) FROM {$wpdb->posts} WHERE post_parent = %d AND post_type = %s AND post_status = %s",
				$topic_id,
				bbp_get_reply_post_type(),
				bbp_get_public_status_id()
			)
		);

		$last_id = absint( $last_id );
		$this->update_last_reply_cache( $topic_id, $last_id );

		return $last_id;
	}

	/**
	 * Render a single reply using the existing template.
	 *
	 * Sets up the bbPress reply query for the given reply ID
	 * and captures the template output.
	 *
	 * @param int $reply_id The reply post ID.
	 * @return string The rendered reply HTML.
	 */
	private function render_reply( $reply_id ) {
		// Set up the global post data for this reply.
		global $post;
		$original_post = $post;

		$reply_post = get_post( $reply_id );
		if ( ! $reply_post ) {
			return '';
		}

		// Setup bbPress reply data.
		$post = $reply_post;
		setup_postdata( $post );

		// Use bbPress query if available.
		$bbp            = bbpress();
		$bbp->reply_query = new \WP_Query( [
			'post_type' => bbp_get_reply_post_type(),
			'p'         => $reply_id,
		] );

		$bbp->reply_query->the_post();

		// Capture the template output.
		ob_start();

		$template_file = FORUMAX_PATH . 'templates/loop-single-reply.php';
		if ( file_exists( $template_file ) ) {
			include $template_file;
		}

		$html = ob_get_clean();

		// Restore original post data.
		$post = $original_post;
		if ( $original_post ) {
			setup_postdata( $original_post );
		}
		wp_reset_postdata();

		return $html;
	}
}
