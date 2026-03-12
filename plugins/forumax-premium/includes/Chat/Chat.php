<?php
/**
 * Main Chat Class
 *
 * Orchestrates all chat system components and initialization.
 *
 * @package Forumax_Pro\Chat
 */

namespace Forumax_Pro\Chat;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Class Chat
 *
 * Main chat system orchestration class.
 */
class Chat
{

	/**
	 * Single instance of the class.
	 *
	 * @var Chat|null
	 */
	private static $instance = null;

	/**
	 * Chat constructor.
	 */
	public function __construct()
	{
		$this->load_dependencies();
		$this->init_components();
		$this->register_hooks();
	}

	/**
	 * Get single instance of Chat.
	 *
	 * @return Chat
	 */
	public static function instance()
	{
		if (null === self::$instance) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Load required dependency files.
	 *
	 * @return void
	 */
	private function load_dependencies()
	{
		$chat_dir = BBPCPRO_PATH . '/includes/Chat/';

		require_once $chat_dir . 'Chat_Installer.php';
		require_once $chat_dir . 'Chat_AJAX.php';
		require_once $chat_dir . 'Chat_Assets.php';
		require_once $chat_dir . 'Chat_REST.php';
		require_once $chat_dir . 'Chat_UI.php';
		require_once $chat_dir . 'Chat_Hover.php';
		require_once $chat_dir . 'Chat_Settings.php';
		require_once $chat_dir . 'Chat_Profile.php';
	}

	/**
	 * Initialize chat components.
	 *
	 * @return void
	 */
	private function init_components()
	{
		Chat_Settings::init();

		// Check if chat is enabled before initializing other components.
		if (!self::is_enabled()) {
			return;
		}

		new Chat_AJAX();
		new Chat_Assets();
		new Chat_REST();
		new Chat_UI();
		new Chat_Hover();
		new Chat_Profile();
	}

	/**
	 * Register hooks and filters.
	 *
	 * @return void
	 */
	private function register_hooks()
	{
		// Run installer on plugin activation or when DB needs update.
		add_action('admin_init', array($this, 'maybe_install_database'));

		// Register activation hook for fresh installs.
		register_activation_hook(BBPCPRO_FILE, array('Forumax_Pro\Chat\Chat_Installer', 'install'));
	}

	/**
	 * Install database if needed.
	 *
	 * @return void
	 */
	public function maybe_install_database()
	{
		if (Chat_Installer::needs_update()) {
			Chat_Installer::install();
		}
	}

	/**
	 * Check if chat feature is enabled.
	 *
	 * @return bool
	 */
	public static function is_enabled()
	{
		$enabled = false;

		if (function_exists('forumax_get_opt')) {
			$enabled = (bool) forumax_get_opt('forumax_chat_enabled', '0');
		}

		/**
		 * Filter whether chat is enabled.
		 *
		 * @param bool $enabled Whether chat is enabled.
		 */
		return apply_filters('forumax_chat_enabled', $enabled);
	}

	/**
	 * Check if file uploads are enabled for chat.
	 *
	 * @return bool
	 */
	public static function is_file_upload_enabled()
	{
		if (!function_exists('forumax_get_opt')) {
			return false;
		}
		return (bool) forumax_get_opt('forumax_chat_file_upload', '1');
	}

	/**
	 * Check if emoji picker is enabled for chat.
	 *
	 * @return bool
	 */
	public static function is_emoji_enabled()
	{
		if (!function_exists('forumax_get_opt')) {
			return true;
		}
		return (bool) forumax_get_opt('forumax_chat_emoji', '1');
	}

	/**
	 * Get maximum file upload size in bytes.
	 *
	 * @return int
	 */
	public static function get_max_file_size()
	{
		$default = 5 * 1024 * 1024; // 5MB default.

		if (!function_exists('forumax_get_opt')) {
			return $default;
		}

		$size_mb = (int) forumax_get_opt('forumax_chat_max_file_size', '5');

		/**
		 * Filter the maximum file size for chat uploads.
		 *
		 * @param int $size Size in bytes.
		 */
		return apply_filters('forumax_chat_max_file_size', $size_mb * 1024 * 1024);
	}

	/**
	 * Get allowed file types for chat uploads.
	 *
	 * @return array
	 */
	public static function get_allowed_file_types()
	{
		$defaults = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'zip', 'mp4', 'webm');

		if (!function_exists('forumax_get_opt')) {
			return $defaults;
		}

		$types = forumax_get_opt('forumax_chat_allowed_file_types', '');

		if (empty($types) || !is_array($types)) {
			$types = $defaults;
		}

		/**
		 * Filter allowed file types for chat uploads.
		 *
		 * @param array $types Array of allowed file extensions.
		 */
		return apply_filters('forumax_chat_allowed_file_types', $types);
	}

	/**
	 * Get allowed MIME types based on allowed file extensions.
	 *
	 * @return array
	 */
	public static function get_allowed_mime_types()
	{
		$extensions = self::get_allowed_file_types();
		$mime_map = array(
			'jpg' => 'image/jpeg',
			'jpeg' => 'image/jpeg',
			'png' => 'image/png',
			'gif' => 'image/gif',
			'webp' => 'image/webp',
			'pdf' => 'application/pdf',
			'doc' => 'application/msword',
			'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
			'zip' => 'application/zip',
			'mp4' => 'video/mp4',
			'webm' => 'video/webm',
		);

		$allowed = array();
		foreach ($extensions as $ext) {
			if (isset($mime_map[$ext])) {
				$allowed[$ext] = $mime_map[$ext];
			}
		}

		return $allowed;
	}

	/**
	 * Check if chat assistants feature is enabled.
	 *
	 * @return bool
	 */
	public static function is_assistants_enabled()
	{
		if (!function_exists('forumax_get_opt')) {
			return false;
		}
		return (bool) forumax_get_opt('forumax_chat_assistants_enabled', '0');
	}

	/**
	 * Get list of assistant user IDs.
	 *
	 * @return array Array of user IDs.
	 */
	public static function get_assistants()
	{
		if (!self::is_assistants_enabled()) {
			return array();
		}

		if (!function_exists('forumax_get_opt')) {
			return array();
		}

		$assistants = forumax_get_opt('forumax_chat_assistants', '');

		if (empty($assistants) || !is_array($assistants)) {
			return array();
		}

		// Ensure all IDs are unique, valid integers, and non-empty.
		return array_unique(array_filter(array_map('absint', $assistants)));
	}

	/**
	 * Get assistants section label.
	 *
	 * @return string
	 */
	public static function get_assistants_label()
	{
		if (!function_exists('forumax_get_opt')) {
			return __('Support Team', 'forumax-pro');
		}
		return forumax_get_opt('forumax_chat_assistants_label', __('Support Team', 'forumax-pro'));
	}

	/**
	 * Check if a user is an assistant.
	 *
	 * @param int $user_id User ID to check.
	 * @return bool
	 */
	public static function is_user_assistant($user_id)
	{
		$assistants = self::get_assistants();
		return in_array((int) $user_id, $assistants, true);
	}

	/**
	 * Check if a string contains only emojis.
	 *
	 * @param string $text The text to check.
	 * @return bool True if the string contains only emojis, false otherwise.
	 */
	public static function is_emoji_only($text)
	{
		$text = trim($text);
		if (empty($text)) {
			return false;
		}
		// Basic emoji regex.
		$regex = '/^[\x{1F300}-\x{1F64F}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}\x{1F900}-\x{1F9FF}\x{1F1E0}-\x{1F1FF}]+$/u';
		return (bool) preg_match($regex, $text);
	}

	/**
	 * Get chat position setting.
	 *
	 * @return string 'left' or 'right' (default)
	 */
	public static function get_position()
	{
		if (!function_exists('forumax_get_opt')) {
			return 'right';
		}
		return forumax_get_opt('forumax_chat_position', 'right');
	}

	/**
	 * Get chat bottom distance setting.
	 *
	 * @return int Offset in pixels (default 20)
	 */
	public static function get_bottom_offset()
	{
		if (!function_exists('forumax_get_opt')) {
			return 20;
		}
		return (int) forumax_get_opt('forumax_chat_bottom_offset', '20');
	}

	/**
	 * Get user chat bubble color.
	 *
	 * @return string
	 */
	public static function get_user_bubble_color()
	{
		if (!function_exists('forumax_get_opt')) {
			return '#0866ff';
		}
		return forumax_get_opt('forumax_chat_user_bubble_color', '#0866ff');
	}

	/**
	 * Get other user chat bubble color.
	 *
	 * @return string
	 */
	public static function get_other_bubble_color()
	{
		if (!function_exists('forumax_get_opt')) {
			return '#eeeeee';
		}
		return forumax_get_opt('forumax_chat_other_bubble_color', '#eeeeee');
	}

	/**
	 * Get other user chat bubble text color.
	 *
	 * @return string
	 */
	public static function get_other_bubble_text_color()
	{
		if (!function_exists('forumax_get_opt')) {
			return '#0c0d0e';
		}
		return forumax_get_opt('forumax_chat_other_bubble_text_color', '#0c0d0e');
	}
}
