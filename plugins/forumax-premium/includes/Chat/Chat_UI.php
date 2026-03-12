<?php
/**
 * Chat UI
 *
 * Renders the floating chat box interface.
 *
 * @package Forumax_Pro\Chat
 */

namespace Forumax_Pro\Chat;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Class Chat_UI
 *
 * Handles rendering of chat UI components.
 */
class Chat_UI
{

	/**
	 * Chat_UI constructor.
	 */
	public function __construct() {
		add_action('wp_footer', array($this, 'render_chat_container'), 100);
	}

	/**
	 * Render the chat container in footer.
	 *
	 * @return void
	 */
	public function render_chat_container()	{
		// Only on bbPress-related pages where assets are loaded.
		if (!wp_script_is('forumax-chat', 'enqueued')) {
			return;
		}

		$is_logged_in = is_user_logged_in();
		$position = Chat::get_position();
		$offset = Chat::get_bottom_offset();
		$user_color = Chat::get_user_bubble_color();
		$other_color = Chat::get_other_bubble_color();
		$other_text = Chat::get_other_bubble_text_color();

		$container_styles = sprintf(
			'bottom: %dpx; %s: %dpx; --forumax-chat-bubble-user: %s; --forumax-chat-bubble-other: %s; --forumax-chat-bubble-other-text: %s; display: none;',
			$offset,
			$position,
			5,
			$user_color,
			$other_color,
			$other_text
		);
		$toggle_styles = sprintf('bottom: %dpx; %s: %dpx;', $offset, $position, 15);
		?>
		<!-- Forumax Chat Container -->
		<div id="forumax-chat-container" class="forumax-chat-container" style="<?php echo esc_attr($container_styles); ?>">
			<?php if ($is_logged_in): ?>
				<!-- Conversations List View -->
				<div id="forumax-chat-list" class="forumax-chat-list">
					<div class="forumax-chat-header">
						<h3 class="forumax-chat-title">
							<?php esc_html_e('Messages', 'forumax-pro'); ?>
						</h3>
						<button type="button" class="forumax-chat-close"
							aria-label="<?php esc_attr_e('Close chat', 'forumax-pro'); ?>">
							<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
								stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<line x1="18" y1="6" x2="6" y2="18"></line>
								<line x1="6" y1="6" x2="18" y2="18"></line>
							</svg>
						</button>
					</div>
					<?php $this->render_assistant_selector(); ?>
					<div class="forumax-chat-conversations">
						<div class="forumax-chat-loading">
							<div class="forumax-chat-spinner"></div>
							<span>
								<?php esc_html_e('Loading...', 'forumax-pro'); ?>
							</span>
						</div>
					</div>
				</div>
			<?php else: ?>
				<!-- Login Required View for Non-Logged-In Users -->
				<div id="forumax-chat-login" class="forumax-chat-login">
					<div class="forumax-chat-header">
						<h3 class="forumax-chat-title">
							<?php esc_html_e('Messages', 'forumax-pro'); ?>
						</h3>
						<button type="button" class="forumax-chat-close"
							aria-label="<?php esc_attr_e('Close chat', 'forumax-pro'); ?>">
							<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
								stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<line x1="18" y1="6" x2="6" y2="18"></line>
								<line x1="6" y1="6" x2="18" y2="18"></line>
							</svg>
						</button>
					</div>
					<div class="forumax-chat-login-content">
						<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
							<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
							<circle cx="12" cy="7" r="4"></circle>
						</svg>
						<h4><?php esc_html_e('Login Required', 'forumax-pro'); ?></h4>
						<p><?php esc_html_e('Please log in to start chatting', 'forumax-pro'); ?></p>
						<a href="<?php echo esc_url(wp_login_url(get_permalink())); ?>" class="forumax-chat-login-btn">
							<?php esc_html_e('Log In', 'forumax-pro'); ?>
						</a>
					</div>
				</div>
			<?php endif; ?>

			<!-- Single Conversation View -->
			<div id="forumax-chat-conversation" class="forumax-chat-conversation" style="display: none;">
				<div class="forumax-chat-header">
					<button type="button" class="forumax-chat-back"
						aria-label="<?php esc_attr_e('Back to conversations', 'forumax-pro'); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<polyline points="15 18 9 12 15 6"></polyline>
						</svg>
					</button>
					<div class="forumax-chat-user-info">
						<img src="" alt="" class="forumax-chat-user-avatar" />
						<span class="forumax-chat-user-name"></span>
					</div>
					<button type="button" class="forumax-chat-close"
						aria-label="<?php esc_attr_e('Close chat', 'forumax-pro'); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="18" y1="6" x2="6" y2="18"></line>
							<line x1="6" y1="6" x2="18" y2="18"></line>
						</svg>
					</button>
				</div>

				<div class="forumax-chat-messages" id="forumax-chat-messages">
					<div class="forumax-chat-loading">
						<div class="forumax-chat-spinner"></div>
						<span>
							<?php esc_html_e('Loading messages...', 'forumax-pro'); ?>
						</span>
					</div>
				</div>

				<!-- Reply Preview (shown when replying to a message ) -->
				<div id="forumax-chat-reply-preview" class="forumax-chat-reply-preview" style="display: none;">
					<div class="forumax-chat-reply-content">
						<span class="forumax-chat-reply-label">
							<?php esc_html_e('Replying to', 'forumax-pro'); ?>
						</span>
						<span class="forumax-chat-reply-sender"></span>
						<p class="forumax-chat-reply-text"></p>
					</div>
					<button type="button" class="forumax-chat-reply-cancel"
						aria-label="<?php esc_attr_e('Cancel reply', 'forumax-pro'); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="18" y1="6" x2="6" y2="18"></line>
							<line x1="6" y1="6" x2="18" y2="18"></line>
						</svg>
					</button>
				</div>

				<!-- Message Input Area -->

				<!-- Attachment Preview -->
				<div id="forumax-chat-attachment-preview" class="forumax-chat-attachment-preview" style="display: none;">
					<div class="forumax-chat-attachment-thumb-wrapper">
						<img id="forumax-chat-attachment-thumb" src="" alt="" style="display: none;" />
					</div>
					<div class="forumax-chat-attachment-content">
						<span class="forumax-chat-attachment-name"></span>
						<div class="forumax-chat-attachment-status-row">
							<div class="forumax-chat-attachment-progress">
								<div class="forumax-chat-attachment-progress-bar"></div>
							</div>
							<div class="forumax-chat-attachment-ready" style="display: none;">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
									<polyline points="20 6 9 17 4 12"></polyline>
								</svg>
							</div>
						</div>
					</div>
					<button type="button" class="forumax-chat-attachment-cancel"
						aria-label="<?php esc_attr_e('Cancel upload', 'forumax-pro'); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="18" y1="6" x2="6" y2="18"></line>
							<line x1="6" y1="6" x2="18" y2="18"></line>
						</svg>
					</button>
				</div>

				<div class="forumax-chat-input-area">
					<?php if (Chat::is_file_upload_enabled()): ?>
						<button type="button" class="forumax-chat-attach-btn"
							aria-label="<?php esc_attr_e('Attach file', 'forumax-pro'); ?>">
							<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
								stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path
									d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48">
								</path>
							</svg>
						</button>
						<input type="file" id="forumax-chat-file-input" class="forumax-chat-file-input" style="display: none;" />
					<?php endif; ?>

					<div class="forumax-chat-input-wrapper">
						<textarea id="forumax-chat-input" class="forumax-chat-input"
							placeholder="<?php esc_attr_e('Type a message...', 'forumax-pro'); ?>" rows="1"></textarea>

						<?php if (Chat::is_emoji_enabled()): ?>
							<button type="button" class="forumax-chat-emoji-btn"
								aria-label="<?php esc_attr_e('Add emoji', 'forumax-pro'); ?>">
								<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
									stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
									<circle cx="12" cy="12" r="10"></circle>
									<path d="M8 14s1.5 2 4 2 4-2 4-2"></path>
									<line x1="9" y1="9" x2="9.01" y2="9"></line>
									<line x1="15" y1="9" x2="15.01" y2="9"></line>
								</svg>
							</button>
						<?php endif; ?>
					</div>

					<button type="button" class="forumax-chat-send-btn"
						aria-label="<?php esc_attr_e('Send message', 'forumax-pro'); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="22" y1="2" x2="11" y2="13"></line>
							<polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
						</svg>
					</button>
				</div>


			</div>
		</div>

		<!-- Emoji Picker Container -->
		<?php if (Chat::is_emoji_enabled()): ?>
			<div id="forumax-emoji-picker" class="forumax-emoji-picker" style="display: none;">
				<div class="forumax-emoji-picker-content">
					<?php $this->render_emoji_grid(); ?>
				</div>
			</div>
		<?php endif; ?>

		<!-- Chat Toggle Button (FAB) -->
		<button type="button" id="forumax-chat-toggle" class="forumax-chat-toggle"
			style="<?php echo esc_attr($toggle_styles); ?>" aria-label="<?php esc_attr_e('Open chat', 'forumax-pro'); ?>">
			<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
				stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="forumax-chat-icon-open">
				<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
			</svg>
			<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
				stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="forumax-chat-icon-close"
				style="display: none;">
				<line x1="18" y1="6" x2="6" y2="18"></line>
				<line x1="6" y1="6" x2="18" y2="18"></line>
			</svg>
			<span id="forumax-chat-badge" class="forumax-chat-badge" style="display: none;">0</span>
		</button>
		<?php
	}

	/**
	 * Render emoji grid for picker.
	 *
	 * @return void
	 */
	private function render_emoji_grid()
	{
		$emoji_categories = array(
			'smileys' => array(
				'😀',
				'😃',
				'😄',
				'😁',
				'😆',
				'😅',
				'🤣',
				'😂',
				'🙂',
				'🙃',
				'😉',
				'😊',
				'😇',
				'🥰',
				'😍',
				'🤩',
				'😘',
				'😗',
				'😚',
				'😙',
				'🥲',
				'😋',
				'😛',
				'😜',
				'🤪',
				'😝',
				'🤑',
				'🤗',
				'🤭',
				'🤫',
				'🤔',
				'🤐',
				'🤨',
				'😐',
				'😑',
				'😶',
				'😏',
				'😒',
				'🙄',
				'😬',
				'🤥',
				'😌',
				'😔',
				'😪',
				'🤤',
				'😴',
				'😷',
				'🤒',
				'🤕',
				'🤢',
				'🤮',
				'🤧',
				'🥵',
				'🥶',
				'🥴',
				'😵',
				'🤯',
				'🤠',
				'🥳',
				'🥸',
			),
			'gestures' => array(
				'👍',
				'👎',
				'👌',
				'🤌',
				'🤏',
				'✌️',
				'🤞',
				'🤟',
				'🤘',
				'🤙',
				'👈',
				'👉',
				'👆',
				'👇',
				'☝️',
				'👋',
				'🤚',
				'🖐️',
				'✋',
				'🖖',
				'👏',
				'🙌',
				'👐',
				'🤲',
				'🤝',
				'🙏',
				'✍️',
				'💪',
				'🦾',
				'🦿',
			),
			'hearts' => array(
				'❤️',
				'🧡',
				'💛',
				'💚',
				'💙',
				'💜',
				'🖤',
				'🤍',
				'🤎',
				'💔',
				'❣️',
				'💕',
				'💞',
				'💓',
				'💗',
				'💖',
				'💘',
				'💝',
				'💟',
				'♥️',
			),
			'objects' => array(
				'🔥',
				'✨',
				'🌟',
				'💫',
				'⭐',
				'🌈',
				'☀️',
				'🌙',
				'💡',
				'📌',
				'📎',
				'✏️',
				'📝',
				'📁',
				'📂',
				'🗂️',
				'📊',
				'📈',
				'📉',
				'📅',
				'🔗',
				'💻',
				'🖥️',
				'📱',
				'📧',
				'✅',
				'❌',
				'⚠️',
				'❓',
				'❗',
			),
		);

		foreach ($emoji_categories as $category => $emojis):
			?>
			<div class="forumax-emoji-category" data-category="<?php echo esc_attr($category); ?>">
				<?php foreach ($emojis as $emoji): ?>
					<button type="button" class="forumax-emoji-item" data-emoji="<?php echo esc_attr($emoji); ?>">
						<?php echo esc_html($emoji); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<?php
		endforeach;
	}

	/**
	 * Render assistant selector in chat header.
	 *
	 * @return void
	 */
	private function render_assistant_selector()
	{

		// Only show if assistants are enabled.
		if (!Chat::is_assistants_enabled()) {
			return;
		}

		$assistants = Chat::get_assistants();
		if (empty($assistants)) {
			return;
		}

		// Filter out the current user and non-existent users.
		$current_user_id = get_current_user_id();
		$valid_assistants = array();

		foreach ($assistants as $assistant_id) {
			if ((int) $assistant_id === (int) $current_user_id) {
				continue;
			}

			$user = get_userdata($assistant_id);
			if ($user) {
				$valid_assistants[] = array(
					'id' => $assistant_id,
					'name' => $user->display_name,
					'avatar' => get_avatar_url($assistant_id, array('size' => 48)),
					'icon'   => get_avatar($assistant_id, 40, '', $user->display_name, array('class' => 'forumax-assistant-img')),
				);
			}
		}

		// Only show if there are valid assistants left.
		if (empty($valid_assistants)) {
			return;
		}

		$label = Chat::get_assistants_label();
		?>
		<div class="forumax-chat-assistants-bar">
			<span class="forumax-assistants-label">
				<?php echo esc_html($label); ?>
			</span>
			<div class="forumax-assistants-avatars">
				<?php foreach ($valid_assistants as $assistant): ?>
					<button type="button" class="forumax-assistant-avatar" data-user-id="<?php echo esc_attr($assistant['id']); ?>"
						data-user-name="<?php echo esc_attr($assistant['name']); ?>"
						data-user-avatar="<?php echo esc_attr($assistant['avatar']); ?>"
						title="<?php echo esc_attr($assistant['name']); ?>">
						<?php echo $assistant['icon']; ?>
						<span class="forumax-assistant-status"></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
