<?php
/**
 * Chat AJAX Handler
 *
 * Handles all AJAX requests for the chat system.
 *
 * @package Forumax_Pro\Chat
 */

namespace Forumax_Pro\Chat;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Chat_AJAX
 *
 * AJAX handler for chat operations.
 */
class Chat_AJAX {

	/**
	 * Nonce action name.
	 *
	 * @var string
	 */
	const NONCE_ACTION = 'forumax_chat_nonce';

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->register_ajax_handlers();
	}

	/**
	 * Register AJAX handlers.
	 *
	 * @return void
	 */
	public function register_ajax_handlers() {
		$actions = array(
			'get_conversations',
			'get_messages',
			'send_message',
			'mark_as_read',
			'get_unread_count',
			'upload_attachment',
			'like_message',
			'delete_message',
			'sync_messages',
		);

		foreach ( $actions as $action ) {
			add_action( 'wp_ajax_forumax_' . $action, array( $this, $action ) );
		}
	}

	/**
	 * Verify nonce and user login status.
	 *
	 * @return bool
	 */
	private function verify_request() {

		if ( ! is_user_logged_in() ) {
			wp_send_json_error( array( 'message' => __( 'You must be logged in to use chat.', 'forumax-pro' ) ) );
			return false;
		}

		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

		if ( ! wp_verify_nonce( $nonce, self::NONCE_ACTION ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'forumax-pro' ) ) );
			return false;
		}

		return true;
	}

	/**
	 * Send a new message.
	 *
	 * @return void
	 */
	public function send_message() {

		if ( ! $this->verify_request() ) {
			return;
		}

		$receiver_id     = isset( $_POST['receiver_id'] ) ? absint( $_POST['receiver_id'] ) : 0;
		$message         = isset( $_POST['message'] ) ? html_entity_decode( sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) ) : '';
		$attachment_url  = isset( $_POST['attachment_url'] ) ? esc_url_raw( wp_unslash( $_POST['attachment_url'] ) ) : '';
		$attachment_type = isset( $_POST['attachment_type'] ) ? sanitize_text_field( wp_unslash( $_POST['attachment_type'] ) ) : '';
		$attachment_name = isset( $_POST['attachment_name'] ) ? sanitize_file_name( wp_unslash( $_POST['attachment_name'] ) ) : '';
		$reply_to_id     = isset( $_POST['reply_to_id'] ) ? absint( $_POST['reply_to_id'] ) : 0;

		// Validate receiver.
		if ( ! $receiver_id || ! get_userdata( $receiver_id ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid recipient.', 'forumax-pro' ) ) );
			return;
		}

		// Validate message content.
		if ( empty( $message ) && empty( $attachment_url ) ) {
			wp_send_json_error( array( 'message' => __( 'Message cannot be empty.', 'forumax-pro' ) ) );
			return;
		}

		$sender_id = get_current_user_id();

		// Cannot message yourself.
		if ( $sender_id === $receiver_id ) {
			wp_send_json_error( array( 'message' => __( 'You cannot send a message to yourself.', 'forumax-pro' ) ) );
			return;
		}

		/**
		 * Fires before a chat message is sent.
		 *
		 * @param int    $sender_id   Sender user ID.
		 * @param int    $receiver_id Receiver user ID.
		 * @param string $message     Message content.
		 */
		do_action( 'forumax_before_send_message', $sender_id, $receiver_id, $message );

		/**
		 * Filter message content before saving.
		 *
		 * @param string $message     Message content.
		 * @param int    $sender_id   Sender user ID.
		 * @param int    $receiver_id Receiver user ID.
		 */
		$message = apply_filters( 'forumax_chat_message_content', $message, $sender_id, $receiver_id );

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		$data = array(
			'sender_id'       => $sender_id,
			'receiver_id'     => $receiver_id,
			'message'         => $message,
			'attachment_url'  => $attachment_url,
			'attachment_type' => $attachment_type,
			'attachment_name' => $attachment_name,
			'reply_to_id'     => $reply_to_id ? $reply_to_id : null,
			'created_at'      => current_time( 'mysql' ),
		);

		$format = array( '%d', '%d', '%s', '%s', '%s', '%s', '%d', '%s' );

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
		$result = $wpdb->insert( $table_name, $data, $format );

		if ( false === $result ) {
			wp_send_json_error( array( 'message' => __( 'Failed to send message.', 'forumax-pro' ) ) );
			return;
		}

		$message_id = $wpdb->insert_id;

		/**
		 * Fires after a chat message is sent.
		 *
		 * @param int    $message_id  Message ID.
		 * @param int    $sender_id   Sender user ID.
		 * @param int    $receiver_id Receiver user ID.
		 * @param string $message     Message content.
		 */
		do_action( 'forumax_after_send_message', $message_id, $sender_id, $receiver_id, $message );

		// Return the sent message data.
		$sender = get_userdata( $sender_id );

		wp_send_json_success(
			array(
				'message_id'      => $message_id,
				'sender_id'       => $sender_id,
				'sender_name'     => $sender->display_name,
				'sender_avatar'   => get_avatar_url( $sender_id, array( 'size' => 40 ) ),
				'message'         => $message,
				'attachment_url'  => $attachment_url,
				'attachment_type' => $attachment_type,
				'attachment_name' => $attachment_name,
				'reply_to_id'     => $reply_to_id,
				'created_at'      => current_time( 'mysql' ),
				'time_ago'        => __( 'Just now', 'forumax-pro' ),
			)
		);
	}

	/**
	 * Get messages for a conversation.
	 *
	 * @return void
	 */
	public function get_messages() {

		if ( ! $this->verify_request() ) {
			return;
		}

		$other_user_id = isset( $_POST['user_id'] ) ? absint( $_POST['user_id'] ) : 0;
		$page          = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
		$per_page      = 20;
		$offset        = ( $page - 1 ) * $per_page;

		if ( ! $other_user_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid user.', 'forumax-pro' ) ) );
			return;
		}

		$current_user_id = get_current_user_id();

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		// Get messages between these two users.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$messages = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table_name}
				WHERE ( sender_id = %d AND receiver_id = %d )
				   OR ( sender_id = %d AND receiver_id = %d )
				ORDER BY created_at DESC
				LIMIT %d OFFSET %d",
				$current_user_id,
				$other_user_id,
				$other_user_id,
				$current_user_id,
				$per_page,
				$offset
			)
		);

		// Get total count for pagination.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$total = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$table_name}
				WHERE ( sender_id = %d AND receiver_id = %d )
				   OR ( sender_id = %d AND receiver_id = %d )",
				$current_user_id,
				$other_user_id,
				$other_user_id,
				$current_user_id
			)
		);

		$formatted_messages = array();

		// Collect reply IDs to batch fetch them.
		$reply_ids = array();
		foreach ( $messages as $msg ) {
			if ( $msg->reply_to_id ) {
				$reply_ids[] = absint( $msg->reply_to_id );
			}
		}

		$replies_map = array();
		if ( ! empty( $reply_ids ) ) {
			$reply_ids    = array_unique( $reply_ids );
			$placeholders = implode( ',', array_fill( 0, count( $reply_ids ), '%d' ) );

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$replies_results = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT id, message, sender_id FROM {$table_name} WHERE id IN ( $placeholders )",
					$reply_ids
				)
			);

			foreach ( $replies_results as $reply ) {
				$replies_map[ $reply->id ] = $reply;
			}
		}

		// Pre-fetch user data to avoid N+1 queries.
		$user_ids = array();
		foreach ( $messages as $msg ) {
			$user_ids[] = (int) $msg->sender_id;
		}
		foreach ( $replies_map as $reply ) {
			$user_ids[] = (int) $reply->sender_id;
		}
		$user_ids = array_unique( $user_ids );

		$users_cache = array();
		foreach ( $user_ids as $uid ) {
			$user_data = get_userdata( $uid );
			$users_cache[ $uid ] = array(
				'display_name' => $user_data ? $user_data->display_name : __( 'Unknown', 'forumax-pro' ),
				'avatar'       => $user_data ? get_avatar_url( $user_data->user_email, array( 'size' => 40 ) ) : '',
			);
		}

		foreach ( $messages as $msg ) {
			$sender_name      = isset( $users_cache[ $msg->sender_id ] ) ? $users_cache[ $msg->sender_id ]['display_name'] : __( 'Unknown', 'forumax-pro' );
			$sender_avatar    = isset( $users_cache[ $msg->sender_id ] ) ? $users_cache[ $msg->sender_id ]['avatar'] : '';
			$liked_by         = ! empty( $msg->liked_by ) ? json_decode( $msg->liked_by, true ) : array();
			$is_liked_by_user = in_array( $current_user_id, $liked_by, true );
			$reply_to_message = null;

			if ( $msg->reply_to_id && isset( $replies_map[ $msg->reply_to_id ] ) ) {
				$reply_to = $replies_map[ $msg->reply_to_id ];

				if ( $reply_to ) {
					$reply_sender_name = isset( $users_cache[ $reply_to->sender_id ] ) ? $users_cache[ $reply_to->sender_id ]['display_name'] : __( 'Unknown', 'forumax-pro' );
					$reply_to_message  = array(
						'id'          => $msg->reply_to_id,
						'message'     => wp_trim_words( $reply_to->message, 10, '...' ),
						'sender_name' => $reply_sender_name,
					);
				}
			}

			$formatted_messages[] = array(
				'id'               => (int) $msg->id,
				'sender_id'        => (int) $msg->sender_id,
				'sender_name'      => $sender_name,
				'sender_avatar'    => $sender_avatar,
				'message'          => html_entity_decode( $msg->message ),
				'attachment_url'   => $msg->attachment_url,
				'attachment_type'  => $msg->attachment_type,
				'attachment_name'  => $msg->attachment_name,
				'reply_to_id'      => (int) $msg->reply_to_id,
				'reply_to_message' => $reply_to_message,
				'likes'            => (int) $msg->likes,
				'is_liked'         => $is_liked_by_user,
				'created_at'       => $msg->created_at,
				'time_ago'         => human_time_diff( strtotime( $msg->created_at ), current_time( 'timestamp' ) ) . ' ' . __( 'ago', 'forumax-pro' ),
				'is_own'           => ( (int) $msg->sender_id === $current_user_id ),
				'is_read'          => ! empty( $msg->read_at ),
			);
		}

		// Reverse to show oldest first in the chat window.
		$formatted_messages = array_reverse( $formatted_messages );

		wp_send_json_success(
			array(
				'messages'     => $formatted_messages,
				'total'        => (int) $total,
				'has_more'     => ( $offset + $per_page ) < $total,
				'current_page' => $page,
				'server_time'  => current_time( 'mysql' ),
			)
		);
	}

	/**
	 * Like or unlike a message.
	 *
	 * @return void
	 */
	public function like_message() {

		if ( ! $this->verify_request() ) {
			return;
		}

		$message_id      = isset( $_POST['message_id'] ) ? absint( $_POST['message_id'] ) : 0;
		$current_user_id = get_current_user_id();

		if ( ! $message_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid message.', 'forumax-pro' ) ) );
			return;
		}

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		// Get current message.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$message = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT sender_id, liked_by, likes FROM {$table_name} WHERE id = %d",
				$message_id
			)
		);

		if ( ! $message ) {
			wp_send_json_error( array( 'message' => __( 'Message not found.', 'forumax-pro' ) ) );
			return;
		}

		if ( (int) $message->sender_id === $current_user_id ) {
			wp_send_json_error( array( 'message' => __( 'You cannot love your own message.', 'forumax-pro' ) ) );
			return;
		}

		$liked_by = ! empty( $message->liked_by ) ? json_decode( $message->liked_by, true ) : array();
		$likes    = (int) $message->likes;

		if ( in_array( $current_user_id, $liked_by, true ) ) {
			// Unlike.
			$liked_by = array_diff( $liked_by, array( $current_user_id ) );
			$likes    = max( 0, $likes - 1 );
			$action   = 'unliked';
		} else {
			// Like.
			$liked_by[] = $current_user_id;
			++$likes;
			$action = 'liked';
		}

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$wpdb->update(
			$table_name,
			array(
				'liked_by' => wp_json_encode( array_values( $liked_by ) ),
				'likes'    => $likes,
			),
			array( 'id' => $message_id ),
			array( '%s', '%d' ),
			array( '%d' )
		);

		wp_send_json_success(
			array(
				'action' => $action,
				'likes'  => $likes,
			)
		);
	}

	/**
	 * Upload an attachment.
	 *
	 * @return void
	 */
	public function upload_attachment() {

		if ( ! $this->verify_request() ) {
			return;
		}

		if ( ! Chat::is_file_upload_enabled() ) {
			wp_send_json_error( array( 'message' => __( 'File uploads are disabled.', 'forumax-pro' ) ) );
			return;
		}

		if ( empty( $_FILES['file'] ) ) {
			wp_send_json_error( array( 'message' => __( 'No file uploaded.', 'forumax-pro' ) ) );
			return;
		}

		$file = $_FILES['file'];

		// Check file size.
		$max_size = Chat::get_max_file_size();
		if ( $file['size'] > $max_size ) {
			wp_send_json_error(
				array(
					'message' => sprintf(
						/* translators: %s: Maximum file size */
						__( 'File size exceeds the maximum allowed size of %s.', 'forumax-pro' ),
						size_format( $max_size )
					),
				)
			);
			return;
		}

		// Check file type.
		$file_ext      = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );
		$allowed_types = Chat::get_allowed_file_types();
		$allowed_mimes = Chat::get_allowed_mime_types();

		if ( ! in_array( $file_ext, $allowed_types, true ) ) {
			wp_send_json_error(
				array(
					'message' => sprintf(
						/* translators: %s: Allowed file types */
						__( 'File type not allowed. Allowed types: %s', 'forumax-pro' ),
						implode( ', ', $allowed_types )
					),
				)
			);
			return;
		}

		// Handle upload.
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$upload_overrides = array(
			'test_form' => false,
			'mimes'     => $allowed_mimes,
		);

		$movefile = wp_handle_upload( $file, $upload_overrides );

		if ( isset( $movefile['error'] ) ) {
			wp_send_json_error( array( 'message' => $movefile['error'] ) );
			return;
		}

		// Determine attachment type.
		$attachment_type = 'file';
		if ( strpos( $movefile['type'], 'image' ) !== false ) {
			$attachment_type = 'image';
		} elseif ( strpos( $movefile['type'], 'video' ) !== false ) {
			$attachment_type = 'video';
		} elseif ( strpos( $movefile['type'], 'pdf' ) !== false ) {
			$attachment_type = 'pdf';
		}

		wp_send_json_success(
			array(
				'url'  => $movefile['url'],
				'type' => $attachment_type,
				'name' => sanitize_file_name( $file['name'] ),
			)
		);
	}

	/**
	 * Mark messages as read.
	 *
	 * @return void
	 */
	public function mark_as_read() {
		if ( ! $this->verify_request() ) {
			return;
		}

		$other_user_id   = isset( $_POST['user_id'] ) ? absint( $_POST['user_id'] ) : 0;
		$current_user_id = get_current_user_id();

		if ( ! $other_user_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid user.', 'forumax-pro' ) ) );
			return;
		}

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		// Mark all unread messages from other user as read.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$wpdb->query(
			$wpdb->prepare(
				"UPDATE {$table_name}
				SET read_at = %s
				WHERE sender_id = %d
				  AND receiver_id = %d
				  AND read_at IS NULL",
				current_time( 'mysql' ),
				$other_user_id,
				$current_user_id
			)
		);

		wp_send_json_success();
	}

	/**
	 * Get unread message count.
	 *
	 * @return void
	 */
	public function get_unread_count() {
		if ( ! $this->verify_request() ) {
			return;
		}

		$current_user_id = get_current_user_id();

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$count = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$table_name}
				WHERE receiver_id = %d AND read_at IS NULL",
				$current_user_id
			)
		);

		wp_send_json_success( array( 'count' => (int) $count ) );
	}

	/**
	 * Get list of conversations for current user.
	 *
	 * @return void
	 */
	public function get_conversations() {
		if ( ! $this->verify_request() ) {
			return;
		}

		$current_user_id = get_current_user_id();

		$page  = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
		$limit = isset( $_POST['limit'] ) ? absint( $_POST['limit'] ) : 50;
        $offset = ( $page - 1 ) * $limit;

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		$formatted = array();

		// Get unique users the current user has chatted with.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$conversations = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT 
					CASE 
						WHEN sender_id = %d THEN receiver_id 
						ELSE sender_id 
					END AS other_user_id,
					MAX(created_at ) AS last_message_time,
					(
						SELECT message FROM {$table_name} m2 
						WHERE ( (m2.sender_id = %d AND m2.receiver_id = other_user_id ) 
							OR (m2.sender_id = other_user_id AND m2.receiver_id = %d ) )
						ORDER BY m2.created_at DESC LIMIT 1
					) AS last_message,
					(
						SELECT COUNT(*) FROM {$table_name} m3 
						WHERE m3.sender_id = other_user_id 
						AND m3.receiver_id = %d 
						AND m3.read_at IS NULL
					) AS unread_count
				FROM {$table_name}
				WHERE sender_id = %d OR receiver_id = %d
				GROUP BY other_user_id
				ORDER BY last_message_time DESC
				LIMIT %d OFFSET %d",
				$current_user_id,
				$current_user_id,
				$current_user_id,
				$current_user_id,
				$current_user_id,
				$current_user_id,
                $limit + 1, // Get one more to check for has_more
                $offset
			)
		);
        
        $has_more = false;
        if ( count( $conversations ) > $limit ) {
            $has_more = true;
            array_pop( $conversations ); // Remove the extra one
        }

		foreach ( $conversations as $conv ) {
			$user = get_userdata( $conv->other_user_id );
			if ( ! $user ) {
				continue;
			}

			$formatted[] = array(
				'user_id'           => (int) $conv->other_user_id,
				'user_name'         => $user->display_name,
				'user_avatar'       => get_avatar_url( $conv->other_user_id, array( 'size' => 48 ) ),
				'last_message'      => wp_trim_words( $conv->last_message, 8, '...' ),
				'last_message_time' => human_time_diff( strtotime( $conv->last_message_time ), current_time( 'timestamp' ) ) . ' ' . __( 'ago', 'forumax-pro' ),
				'unread_count'      => (int) $conv->unread_count,
				'is_assistant'      => Chat::is_user_assistant( $conv->other_user_id ),
			);
		}

		wp_send_json_success(
			array(
				'conversations'    => $formatted,
				'assistants_label' => Chat::is_assistants_enabled() ? Chat::get_assistants_label() : '',
                'has_more'         => $has_more,
			)
		);
	}

	/**
	 * Delete a message.
	 *
	 * @return void
	 */
	public function delete_message() {
		if ( ! $this->verify_request() ) {
			return;
		}

		$message_id = isset( $_POST['message_id'] ) ? absint( $_POST['message_id'] ) : 0;
		if ( ! $message_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid message.', 'forumax-pro' ) ) );
			return;
		}

		global $wpdb;
		$table_name      = Chat_Installer::get_table_name();
		$current_user_id = get_current_user_id();

		// Check if message belongs to current user.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$message = $wpdb->get_row( $wpdb->prepare( "SELECT sender_id FROM {$table_name} WHERE id = %d", $message_id ) );

		if ( ! $message ) {
			wp_send_json_error( array( 'message' => __( 'Message not found.', 'forumax-pro' ) ) );
			return;
		}

		if ( (int) $message->sender_id !== $current_user_id && ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'forumax-pro' ) ) );
			return;
		}

		// Soft Delete message.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$wpdb->update(
			$table_name,
			array( 'status' => 'deleted' ),
			array( 'id' => $message_id ),
			array( '%s' ),
			array( '%d' )
		);

		wp_send_json_success();
	}

	/**
	 * Sync messages (get updates/deletes).
	 *
	 * @return void
	 */
	public function sync_messages() {
		if ( ! $this->verify_request() ) {
			return;
		}

		$other_user_id = isset( $_POST['user_id'] ) ? absint( $_POST['user_id'] ) : 0;
		$last_sync     = isset( $_POST['last_sync'] ) ? sanitize_text_field( $_POST['last_sync'] ) : 0;
		$after_id      = isset( $_POST['after_id'] ) ? absint( $_POST['after_id'] ) : 0;

		if ( ! $other_user_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid user.', 'forumax-pro' ) ) );
			return;
		}

		$current_user_id = get_current_user_id();
		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		$query = "SELECT * FROM {$table_name} 
				  WHERE ( ( sender_id = %d AND receiver_id = %d ) OR ( sender_id = %d AND receiver_id = %d ) )";
		$params = array( $current_user_id, $other_user_id, $other_user_id, $current_user_id );

		if ( $after_id > 0 ) {
			$query .= " AND id > %d";
			$params[] = $after_id;
		} elseif ( $last_sync ) {
			$query .= " AND updated_at > %s";
			$params[] = $last_sync;
		} else {
			// If neither provided, return empty to avoid full history download in poll
			wp_send_json_success( array( 'messages' => array(), 'server_time' => current_time( 'mysql' ) ) );
			return;
		}

		$query .= " ORDER BY created_at ASC";

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$messages = $wpdb->get_results( $wpdb->prepare( $query, $params ) );

		$formatted = array();
		foreach ( $messages as $msg ) {
			$sender = get_userdata( $msg->sender_id );

			// If deleted, we only need ID and status.
			if ( 'deleted' === $msg->status ) {
				$formatted[] = array(
					'id'     => (int) $msg->id,
					'status' => 'deleted',
				);
				continue;
			}

			// Format active message (same as get_messages).
			$reply_to_message = null;
			if ( $msg->reply_to_id ) {
				$reply_to = $wpdb->get_row( $wpdb->prepare( "SELECT message, sender_id FROM {$table_name} WHERE id = %d", $msg->reply_to_id ) );
				if ( $reply_to ) {
					$reply_sender     = get_userdata( $reply_to->sender_id );
					$reply_to_message = array(
						'id'          => $msg->reply_to_id,
						'message'     => wp_trim_words( $reply_to->message, 10, '...' ),
						'sender_name' => $reply_sender ? $reply_sender->display_name : __( 'Unknown', 'forumax-pro' ),
					);
				}
			}

			$liked_by         = ! empty( $msg->liked_by ) ? json_decode( $msg->liked_by, true ) : array();
			$is_liked_by_user = in_array( $current_user_id, $liked_by, true );

			$formatted[] = array(
				'id'               => (int) $msg->id,
				'sender_id'        => (int) $msg->sender_id,
				'sender_name'      => $sender ? $sender->display_name : __( 'Unknown', 'forumax-pro' ),
				'sender_avatar'    => get_avatar_url( $msg->sender_id, array( 'size' => 40 ) ),
				'message'          => html_entity_decode( $msg->message ),
				'attachment_url'   => $msg->attachment_url,
				'attachment_type'  => $msg->attachment_type,
				'attachment_name'  => $msg->attachment_name,
				'reply_to_id'      => (int) $msg->reply_to_id,
				'reply_to_message' => $reply_to_message,
				'likes'            => (int) $msg->likes,
				'is_liked'         => $is_liked_by_user,
				'created_at'       => $msg->created_at,
				'time_ago'         => human_time_diff( strtotime( $msg->created_at ), current_time( 'timestamp' ) ) . ' ' . __( 'ago', 'forumax-pro' ),
				'is_own'           => ( (int) $msg->sender_id === $current_user_id ),
				'is_read'          => ! empty( $msg->read_at ),
				'status'           => 'active',
			);
		}

		wp_send_json_success(
			array(
				'messages'    => $formatted,
				'server_time' => current_time( 'mysql' ),
			)
		);
	}
}
