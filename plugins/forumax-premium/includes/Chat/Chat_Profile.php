<?php
/**
 * Chat Profile handler
 *
 * Handles the chat history section on author profile pages.
 *
 * @package Forumax_Pro\Chat
 */

namespace Forumax_Pro\Chat;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Chat_Profile
 *
 * Manages the chat history UI on author profiles.
 */
class Chat_Profile {

	/**
	 * Chat_Profile constructor.
	 */
	public function __construct() {
		// Inject chat history directly on profile page (after user profile section)
		add_action( 'bbp_template_after_user_profile', array( $this, 'render_chat_history_section' ) );
	}

	/**
	 * Render the chat history section directly on the profile page.
	 *
	 * @return void
	 */
	public function render_chat_history_section() {
		// Only for logged in users on their own profile.
		if ( ! is_user_logged_in() ) {
			return;
		}

		$current_user_id   = (int) get_current_user_id();
		$displayed_user_id = (int) bbp_get_displayed_user_id();

		if ( $current_user_id !== $displayed_user_id ) {
			return;
		}

        $show_history = isset( $_GET['bbpc-chat-history'] ) && $_GET['bbpc-chat-history'] == 'true';
        $class = $show_history ? 'is-full-history' : 'is-preview';

		?>
		<div id="forumax-profile-chat-history" class="forumax-profile-chat-history bbp-user-section bbp-user-messages <?php echo esc_attr( $class ); ?>">
			<div class="forumax-profile-chat-header">
				<?php if ( ! $show_history ) : ?>
                    <hr>
                <?php endif; ?>
                <div class="header-content-wrap">
                    <div>
				        <h3><?php esc_html_e( 'Your Messages', 'forumax-pro' ); ?></h3>
				        <p><?php esc_html_e( 'View and manage your recent conversations.', 'forumax-pro' ); ?></p>
                    </div>
                    <?php if ( ! $show_history ) : ?>
                        <a href="<?php bbp_user_profile_url(); ?>?bbpc-chat-history=true" class="button forumax-view-all-chats-btn">
                            <?php esc_html_e( 'View All Chats', 'forumax-pro' ); ?>
                        </a>
                    <?php endif; ?>
                </div>
			</div>

			<div class="forumax-profile-conversations-list" data-limit="<?php echo $show_history ? '8' : '5'; ?>" data-infinite="<?php echo $show_history ? 'true' : 'false'; ?>">
				<!-- This will be populated by JS -->
				<div class="forumax-chat-loading">
					<div class="forumax-chat-spinner"></div>
					<span><?php esc_html_e( 'Loading your conversations...', 'forumax-pro' ); ?></span>
				</div>
			</div>
            
            <?php if ( $show_history ) : ?>
                <div class="forumax-chat-history-load-more" style="display:none; text-align:center; margin-top: 20px;">
                    <button class="button"><?php esc_html_e( 'Load More', 'forumax-pro' ); ?></button>
                </div>
            <?php endif; ?>
		</div>

        <?php if ( $show_history ) : ?>
            <script>
            jQuery(document).ready(function($) {
                var historyWrapper = $('#forumax-profile-chat-history');
                var userBody       = $('#bbp-user-body,.bbp-user-body');
                
                // If we are in the "view" mode (via GET param), we might want to clear other profile content 
                // similar to how notifications do it, OR just let it sit at the bottom.
                // The user request implied a separate menu section, which usually implies exclusive view in bbPress profiles.
                
                if ( historyWrapper.length ) {
                    userBody.children('div').not('#forumax-profile-chat-history').hide();
                    historyWrapper.show();
                    $('.bbp-user-chat-history-link').addClass('current');
                    $('.bbp-user-profile-link').parent().removeClass('current');
                }
            });        
            </script>
        <?php endif; ?>

		<script>
		jQuery(document).ready(function($) {
			// Trigger the JS list loading when the profile page loads
			if (typeof ForumaxChat !== 'undefined' && typeof ForumaxChat.initProfileHistory === 'function') {
				ForumaxChat.initProfileHistory();
			}
		});
		</script>
		<?php
	}
}
