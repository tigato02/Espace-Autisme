<?php
/**
 * Chat REST API Handler
 *
 * Handles REST API routes for the chat system.
 *
 * @package Forumax_Pro\Chat
 */

namespace Forumax_Pro\Chat;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Chat_REST
 *
 * REST API handler for chat operations.
 */
class Chat_REST {

	/**
	 * Namespace for the REST API.
	 *
	 * @var string
	 */
	const NAMESPACE = 'forumax-pro/v1';

	/**
	 * Route base.
	 *
	 * @var string
	 */
	const BASE = 'chat';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Register REST API routes.
	 *
	 * @return void
	 */
	public function register_routes() {
		register_rest_route(
			self::NAMESPACE,
			'/' . self::BASE . '/sync',
			array(
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $this, 'sync_messages' ),
					'permission_callback' => array( $this, 'check_permission' ),
					'args'                => array(
						'user_id'   => array(
							'required'          => true,
							'validate_callback' => function( $param ) {
								return is_numeric( $param );
							},
						),
						'after_id'  => array(
							'default'           => 0,
							'validate_callback' => function( $param ) {
								return is_numeric( $param );
							},
						),
						'last_sync' => array(
							'default' => '',
						),
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/' . self::BASE . '/send',
			array(
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'send_message' ),
					'permission_callback' => array( $this, 'check_permission' ),
					'args'                => array(
						'receiver_id' => array(
							'required' => true,
						),
						'message'     => array(
							'required' => false,
						),
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/' . self::BASE . '/conversations',
			array(
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_conversations' ),
					'permission_callback' => array( $this, 'check_permission' ),
					'args'                => array(
						'page'  => array( 'default' => 1 ),
						'limit' => array( 'default' => 50 ),
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/' . self::BASE . '/unread-count',
			array(
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_unread_count' ),
					'permission_callback' => array( $this, 'check_permission' ),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/' . self::BASE . '/messages',
			array(
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_messages' ),
					'permission_callback' => array( $this, 'check_permission' ),
					'args'                => array(
						'user_id' => array( 'required' => true ),
						'page'    => array( 'default' => 1 ),
						'limit'   => array( 'default' => 20 ),
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/' . self::BASE . '/mark-as-read',
			array(
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'mark_as_read' ),
					'permission_callback' => array( $this, 'check_permission' ),
					'args'                => array(
						'user_id' => array( 'required' => true ),
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/' . self::BASE . '/like',
			array(
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'like_message' ),
					'permission_callback' => array( $this, 'check_permission' ),
					'args'                => array(
						'message_id' => array( 'required' => true ),
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/' . self::BASE . '/delete',
			array(
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'delete_message' ),
					'permission_callback' => array( $this, 'check_permission' ),
					'args'                => array(
						'message_id' => array( 'required' => true ),
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE,
			'/' . self::BASE . '/upload',
			array(
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'upload_attachment' ),
					'permission_callback' => array( $this, 'check_permission' ),
				),
			)
		);
	}

	/**
	 * Check if user is logged in.
	 *
	 * @return bool|\WP_Error
	 */
	public function check_permission() {
		if ( ! is_user_logged_in() ) {
			return new \WP_Error( 'rest_forbidden', __( 'You must be logged in to use chat.', 'forumax-pro' ), array( 'status' => 401 ) );
		}
		return true;
	}

	/**
	 * Sync messages via REST.
	 *
	 * @param \WP_REST_Request $request REST request object.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public function sync_messages( $request ) {
		$other_user_id = $request->get_param( 'user_id' );
		$after_id      = $request->get_param( 'after_id' );
		$last_sync     = $request->get_param( 'last_sync' );
		$current_user_id = get_current_user_id();

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		$query = "SELECT * FROM {$table_name} 
				  WHERE ( ( sender_id = %d AND receiver_id = %d ) OR ( sender_id = %d AND receiver_id = %d ) )";
		$params = array( $current_user_id, $other_user_id, $other_user_id, $current_user_id );

		if ( $after_id > 0 || $last_sync ) {
			$conditions = array();
			if ( $after_id > 0 ) {
				$conditions[] = $wpdb->prepare( "id > %d", $after_id );
			}
			if ( $last_sync ) {
				$conditions[] = $wpdb->prepare( "updated_at > %s", $last_sync );
			}
			if ( ! empty( $conditions ) ) {
				$query .= " AND ( " . implode( " OR ", $conditions ) . " )";
			}
		} else {
			return rest_ensure_response( array( 'success' => true, 'messages' => array(), 'server_time' => current_time( 'mysql' ) ) );
		}

		$query .= " ORDER BY created_at ASC, id ASC";

		$messages = $wpdb->get_results( $wpdb->prepare( $query, $params ) );

		$formatted = array();
		foreach ( $messages as $msg ) {
			if ( 'deleted' === $msg->status ) {
				$formatted[] = array(
					'id'     => (int) $msg->id,
					'status' => 'deleted',
				);
				continue;
			}

			$sender = get_userdata( $msg->sender_id );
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
				'message'          => $msg->message,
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

		return rest_ensure_response(
			array(
				'success'     => true,
				'messages'    => $formatted,
				'server_time' => current_time( 'mysql' ),
			)
		);
	}

	/**
	 * Send message via REST.
	 *
	 * @param \WP_REST_Request $request REST request object.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public function send_message( $request ) {
		$receiver_id     = absint( $request->get_param( 'receiver_id' ) );
		$message         = sanitize_textarea_field( $request->get_param( 'message' ) );
		$attachment_url  = esc_url_raw( $request->get_param( 'attachment_url' ) );
		$attachment_type = sanitize_text_field( $request->get_param( 'attachment_type' ) );
		$attachment_name = sanitize_file_name( $request->get_param( 'attachment_name' ) );
		$reply_to_id     = absint( $request->get_param( 'reply_to_id' ) );
		$sender_id       = get_current_user_id();

		if ( ! $receiver_id || ! get_userdata( $receiver_id ) ) {
			return new \WP_Error( 'invalid_receiver', __( 'Invalid recipient.', 'forumax-pro' ), array( 'status' => 400 ) );
		}

		if ( empty( $message ) && empty( $attachment_url ) ) {
			return new \WP_Error( 'empty_message', __( 'Message cannot be empty.', 'forumax-pro' ), array( 'status' => 400 ) );
		}

		if ( $sender_id === $receiver_id ) {
			return new \WP_Error( 'self_message', __( 'You cannot send a message to yourself.', 'forumax-pro' ), array( 'status' => 400 ) );
		}

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		$data = array(
			'sender_id'       => $sender_id,
			'receiver_id'     => $receiver_id,
			'message'         => $message,
			'attachment_url'  => $attachment_url,
			'attachment_type' => $attachment_type,
			'attachment_name' => $attachment_name,
			'reply_to_id'     => $reply_to_id ?: null,
			'created_at'      => current_time( 'mysql' ),
		);

		$result = $wpdb->insert( $table_name, $data, array( '%d', '%d', '%s', '%s', '%s', '%s', '%d', '%s' ) );

		if ( false === $result ) {
			return new \WP_Error( 'db_error', __( 'Failed to send message.', 'forumax-pro' ), array( 'status' => 500 ) );
		}

		$message_id = $wpdb->insert_id;
		$sender = get_userdata( $sender_id );

		return rest_ensure_response(
			array(
				'success'         => true,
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
	 * Get conversations via REST.
	 *
	 * @param \WP_REST_Request $request REST request object.
	 * @return \WP_REST_Response
	 */
	public function get_conversations( $request ) {
		$current_user_id = get_current_user_id();
		$page            = absint( $request->get_param( 'page' ) );
		$limit           = absint( $request->get_param( 'limit' ) );
		$offset          = ( $page - 1 ) * $limit;

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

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
				$limit,
				$offset
			)
		);

		$formatted = array();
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

		$total = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(DISTINCT CASE WHEN sender_id = %d THEN receiver_id ELSE sender_id END) FROM {$table_name} WHERE sender_id = %d OR receiver_id = %d",
				$current_user_id, $current_user_id, $current_user_id
			)
		);

		return rest_ensure_response(
			array(
				'success'       => true,
				'conversations' => $formatted,
				'has_more'      => ( $offset + $limit ) < (int) $total,
			)
		);
	}

	/**
	 * Get unread count via REST.
	 *
	 * @return \WP_REST_Response
	 */
	public function get_unread_count() {
		$current_user_id = get_current_user_id();
		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		$count = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$table_name} WHERE receiver_id = %d AND read_at IS NULL",
				$current_user_id
			)
		);

		return rest_ensure_response(
			array(
				'success' => true,
				'count'   => (int) $count,
			)
		);
	}

	/**
	 * Get messages via REST.
	 *
	 * @param \WP_REST_Request $request REST request object.
	 * @return \WP_REST_Response
	 */
	public function get_messages( $request ) {
		$other_user_id   = absint( $request->get_param( 'user_id' ) );
		$page            = absint( $request->get_param( 'page' ) );
		$limit           = absint( $request->get_param( 'limit' ) );
		$offset          = ( $page - 1 ) * $limit;
		$current_user_id = get_current_user_id();

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		$total = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$table_name} 
				 WHERE ( ( sender_id = %d AND receiver_id = %d ) OR ( sender_id = %d AND receiver_id = %d ) )",
				$current_user_id,
				$other_user_id,
				$other_user_id,
				$current_user_id
			)
		);

		$messages = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table_name} 
				 WHERE ( ( sender_id = %d AND receiver_id = %d ) OR ( sender_id = %d AND receiver_id = %d ) )
				 ORDER BY created_at DESC, id DESC 
				 LIMIT %d OFFSET %d",
				$current_user_id,
				$other_user_id,
				$other_user_id,
				$current_user_id,
				$limit,
				$offset
			)
		);

		$formatted = array();
		foreach ( $messages as $msg ) {
			$sender = get_userdata( $msg->sender_id );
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
				'message'          => $msg->message,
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

		return rest_ensure_response(
			array(
				'success'      => true,
				'messages'     => array_reverse( $formatted ),
				'total'        => (int) $total,
				'has_more'     => ( $offset + $limit ) < $total,
				'server_time'  => current_time( 'mysql' ),
			)
		);
	}

	/**
	 * Mark messages as read via REST.
	 *
	 * @param \WP_REST_Request $request REST request object.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public function mark_as_read( $request ) {
		$other_user_id   = absint( $request->get_param( 'user_id' ) );
		$current_user_id = get_current_user_id();

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		$wpdb->query(
			$wpdb->prepare(
				"UPDATE {$table_name} SET read_at = %s WHERE sender_id = %d AND receiver_id = %d AND read_at IS NULL",
				current_time( 'mysql' ),
				$other_user_id,
				$current_user_id
			)
		);

		return rest_ensure_response( array( 'success' => true ) );
	}

	/**
	 * Like or unlike a message via REST.
	 *
	 * @param \WP_REST_Request $request REST request object.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public function like_message( $request ) {
		$message_id      = absint( $request->get_param( 'message_id' ) );
		$current_user_id = get_current_user_id();

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		$message = $wpdb->get_row( $wpdb->prepare( "SELECT sender_id, liked_by, likes FROM {$table_name} WHERE id = %d", $message_id ) );

		if ( ! $message ) {
			return new \WP_Error( 'not_found', __( 'Message not found.', 'forumax-pro' ), array( 'status' => 404 ) );
		}

		if ( (int) $message->sender_id === $current_user_id ) {
			return new \WP_Error( 'forbidden', __( 'You cannot love your own message.', 'forumax-pro' ), array( 'status' => 403 ) );
		}

		$liked_by = ! empty( $message->liked_by ) ? json_decode( $message->liked_by, true ) : array();
		$likes    = (int) $message->likes;

		if ( in_array( $current_user_id, $liked_by, true ) ) {
			$liked_by = array_diff( $liked_by, array( $current_user_id ) );
			$likes    = max( 0, $likes - 1 );
			$action   = 'unliked';
		} else {
			$liked_by[] = $current_user_id;
			++$likes;
			$action = 'liked';
		}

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

		return rest_ensure_response( array( 'success' => true, 'action' => $action, 'likes' => $likes ) );
	}

	/**
	 * Delete a message via REST.
	 *
	 * @param \WP_REST_Request $request REST request object.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public function delete_message( $request ) {
		$message_id      = absint( $request->get_param( 'message_id' ) );
		$current_user_id = get_current_user_id();

		global $wpdb;
		$table_name = Chat_Installer::get_table_name();

		$message = $wpdb->get_row( $wpdb->prepare( "SELECT sender_id FROM {$table_name} WHERE id = %d", $message_id ) );

		if ( ! $message ) {
			return new \WP_Error( 'not_found', __( 'Message not found.', 'forumax-pro' ), array( 'status' => 404 ) );
		}

		if ( (int) $message->sender_id !== $current_user_id && ! current_user_can( 'manage_options' ) ) {
			return new \WP_Error( 'forbidden', __( 'You cannot delete this message.', 'forumax-pro' ), array( 'status' => 403 ) );
		}

		$wpdb->update(
			$table_name,
			array( 'status' => 'deleted', 'updated_at' => current_time( 'mysql' ) ),
			array( 'id' => $message_id ),
			array( '%s', '%s' ),
			array( '%d' )
		);

		return rest_ensure_response( array( 'success' => true ) );
	}

	/**
	 * Upload an attachment via REST.
	 *
	 * @param \WP_REST_Request $request REST request object.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public function upload_attachment( $request ) {
		if ( ! Chat::is_file_upload_enabled() ) {
			return new \WP_Error( 'disabled', __( 'File uploads are disabled.', 'forumax-pro' ), array( 'status' => 403 ) );
		}

		if ( empty( $_FILES['file'] ) ) {
			return new \WP_Error( 'no_file', __( 'No file uploaded.', 'forumax-pro' ), array( 'status' => 400 ) );
		}

		$file = $_FILES['file'];

		// Check file size.
		$max_size = Chat::get_max_file_size();
		if ( $file['size'] > $max_size ) {
			return new \WP_Error( 'oversize', sprintf( __( 'File size exceeds the maximum allowed size of %s.', 'forumax-pro' ), size_format( $max_size ) ), array( 'status' => 400 ) );
		}

		// Check file type.
		$file_ext      = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );
		$allowed_types = Chat::get_allowed_file_types();
		$allowed_mimes = Chat::get_allowed_mime_types();

		if ( ! in_array( $file_ext, $allowed_types, true ) ) {
			return new \WP_Error( 'bad_type', sprintf( __( 'File type not allowed. Allowed types: %s', 'forumax-pro' ), implode( ', ', $allowed_types ) ), array( 'status' => 400 ) );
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
			return new \WP_Error( 'upload_error', $movefile['error'], array( 'status' => 500 ) );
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

		return rest_ensure_response(
			array(
				'success' => true,
				'url'     => $movefile['url'],
				'type'    => $attachment_type,
				'name'    => sanitize_file_name( $file['name'] ),
			)
		);
	}
}
