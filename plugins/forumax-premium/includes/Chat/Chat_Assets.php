<?php
/**
 * Chat Assets Class
 *
 * Handles enqueuing of scripts and styles for the chat system.
 *
 * @package Forumax_Pro\Chat
 */

namespace Forumax_Pro\Chat;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Chat_Assets
 *
 * Core assets management for Chat system.
 */
class Chat_Assets {

	/**
	 * Chat_Assets constructor.
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Enqueue chat scripts and styles.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		// Only load assets if chat is enabled and we are on a relevant page.
		if ( ! Chat::is_enabled() || ! $this->should_load_chat() ) {
			return;
		}

		// Enqueue CSS.
		wp_enqueue_style(
			'forumax-chat',
			BBPCPRO_URL . '/assets/css/chat.css',
			array(),
			BBPCPRO_VERSION
		);

		// Enqueue JS.
		wp_enqueue_script(
			'forumax-chat',
			BBPCPRO_URL . '/assets/js/chat.js',
			array( 'jquery' ),
			BBPCPRO_VERSION,
			true
		);

		$current_user = wp_get_current_user();
		$max_size     = Chat::get_max_file_size();

		// Localize script with necessary data.
		wp_localize_script(
			'forumax-chat',
			'forumaxChat',
			array(
				'ajaxUrl'              => admin_url( 'admin-ajax.php' ),
				'restUrl'              => rest_url( Chat_REST::NAMESPACE . '/' . Chat_REST::BASE ),
				'restNonce'            => wp_create_nonce( 'wp_rest' ),
				'nonce'                => wp_create_nonce( Chat_AJAX::NONCE_ACTION ),
				'currentUserId'        => get_current_user_id(),
				'currentUserName'      => $current_user->display_name,
				'currentUserAvatar'    => get_avatar_url( $current_user->ID, array( 'size' => 40 ) ),
				'maxFileSize'          => $max_size,
				'maxFileSizeFormatted' => size_format( $max_size ),
				'allowedFileTypes'     => Chat::get_allowed_file_types(),
				'strings'              => array(
					'justNow'          => __( 'Just now', 'forumax-pro' ),
					'ago'              => __( 'ago', 'forumax-pro' ),
					'loading'          => __( 'Loading...', 'forumax-pro' ),
					'noMessages'       => __( 'No messages yet.', 'forumax-pro' ),
					'noConversations'  => __( 'No conversations yet.', 'forumax-pro' ),
					'error'            => __( 'Something went wrong. Please try again.', 'forumax-pro' ),
					'errorLoading'     => __( 'Error loading content.', 'forumax-pro' ),
					'errorSending'     => __( 'Error sending message.', 'forumax-pro' ),
					'confirmDelete'    => __( 'Are you sure you want to delete this message?', 'forumax-pro' ),
					'message'          => __( 'Message', 'forumax-pro' ),
					'replyingTo'       => __( 'Replying to', 'forumax-pro' ),
					'attachments'      => __( 'Attachments', 'forumax-pro' ),
					'loadMore'         => __( 'Load more', 'forumax-pro' ),
					'like'             => __( 'Love', 'forumax-pro' ),
					'unlike'           => __( 'Unlike', 'forumax-pro' ),
					'fileTooLarge'     => __( 'File is too large.', 'forumax-pro' ),
					'invalidFileType'  => __( 'Invalid file type.', 'forumax-pro' ),
					'deleteMessage'    => __( 'Delete message', 'forumax-pro' ),
				),
			)
		);

		// Add custom CSS for colors from settings.
		wp_add_inline_style( 'forumax-chat', $this->get_custom_css() );
	}

	/**
	 * Generate custom CSS based on admin settings.
	 *
	 * @return string
	 */
	private function get_custom_css() {
		$options = get_option( 'bbp_core_settings', array() );

		// Use the user's preferred naming (forumax_chat_*).
		$user_bg    = isset( $options['forumax_chat_user_bubble_color'] ) ? $options['forumax_chat_user_bubble_color'] : '#0866ff';
		$other_bg   = isset( $options['forumax_chat_other_bubble_color'] ) ? $options['forumax_chat_other_bubble_color'] : '#eeeeee';
		$other_text = isset( $options['forumax_chat_other_bubble_text_color'] ) ? $options['forumax_chat_other_bubble_text_color'] : '#0c0d0e';

		ob_start();
		?>
        :root {
            --forumax-chat-bubble-user: <?php echo esc_attr( $user_bg ); ?>;
            --forumax-chat-bubble-other: <?php echo esc_attr( $other_bg ); ?>;
            --forumax-chat-text: <?php echo esc_attr( $other_text ); ?>;
        }
		<?php
		return ob_get_clean();
	}

	/**
	 * Check if assets should be loaded on the current page.
	 *
	 * @return bool
	 */
	private function should_load_chat() {
		// Logged in users only.
		// if ( ! is_user_logged_in() ) {
		// return false;
		// }
		// Load on bbPress pages.
		if ( function_exists( 'is_bbpress' ) && is_bbpress() ) {
			return true;
		}

		// Load on forum, topic, reply singular pages.
		if ( is_singular( array( 'forum', 'topic', 'reply' ) ) ) {
			return true;
		}

		// Load on profile pages.
		if ( function_exists( 'bbp_is_single_user' ) && bbp_is_single_user() ) {
			return true;
		}

		// Load if shortcode is present.
		global $post;
		if ( is_a( $post, 'WP_Post' ) && ( has_shortcode( $post->post_content, 'forumax_chat' ) || has_shortcode( $post->post_content, 'bbp-forum-index' ) ) ) {
			return true;
		}

		return false;
	}
}
