<?php
namespace Forumax_Pro\Frontend;

/**
 * Class Assets
 * @package EazyDocs\Admin
 */
class Assets {

	/**
	 * Assets constructor.
	 */
	public function __construct() {
		add_action('wp_enqueue_scripts', [$this, 'frontend_scripts'], 999);
	}
	
	/**
	 * Register scripts and styles [ FRONTEND ]
	 */
	public function frontend_scripts() {		
		wp_register_style( 'bbpc-pro-frontend', BBPCPRO_ASSETS . '/css/frontend.css', array(), BBPCPRO_VERSION );
		wp_register_script( 'bbpc-pro-frontend', BBPCPRO_ASSETS . '/js/frontend.js', array('jquery'), BBPCPRO_VERSION, true );

		wp_register_style( 'forumax-real-time-alerts', BBPCPRO_ASSETS . '/css/real-time-alerts.css', array(), BBPCPRO_VERSION );
		wp_register_script( 'forumax-real-time-alerts', BBPCPRO_ASSETS . '/js/real-time-alerts.js', array( 'jquery' ), BBPCPRO_VERSION, true );

		// Load custom script in head to be available as early as possible
		wp_enqueue_script( 'bbpc-custom', BBPCPRO_ASSETS . '/js/custom.js', [ 'jquery' ], BBPCPRO_VERSION, false );

		$opt 					= get_option('bbp_core_settings');
		$avatar 				= $opt['bbpc_notification_avatar'] ?? '';
		$img_url    			= ! empty ( $avatar['url'] ) ? $avatar['url'] : BBPCPRO_IMG . '/notification.svg';

		$profile_menu_wrapper   	= $opt['bbpc_profile_location']['location_selector'] ?? '';
		$notification_menu_wrapper  = $opt['bbpc_notification_location']['location_selector'] ?? '';

		if ( forumax_get_opt('bbpc_notification') || forumax_get_opt('bbpc_mini_profile') ) {
			wp_enqueue_style( 'bbpc-pro-frontend' );
			wp_enqueue_script( 'bbpc-pro-frontend' );
		}

		// Localize to jquery handle so it is always available early
		wp_localize_script( 'jquery', 'bbpc_pro_localize_script', array(
			'ajaxurl' 						=> admin_url( 'admin-ajax.php' ),
			'nonce'   						=> wp_create_nonce( 'forumax-nonce' ),
			'bbpc_subscribed_link' 			=> wp_kses_post(bbp_get_forum_subscription_link()),
			'bbpc_subscribed_forum_title'	=> function_exists('forumax_forum_title') ? forumax_forum_title() : '',
			'bbpc_subscribed_forum_id'		=> bbp_get_forum_id(),
			'bbpc_current_topic_id'			=> get_the_ID(),

			'bbpc_mini_profile_avatar' 		=> get_avatar( get_current_user_id(), 32 ),
			'bbpc_mini_profile_content'		=> bbpc_mini_profile_content(),

			'bbpc_notification_unread_count' 	=> bbpc_notification_unread_count(),
			'bbpc_notification_render'			=> bbpc_notification_render(),

			'bbpc_eib_allowed'              => current_user_can( 'upload_files' ),
			'bbpc_eib_uploadIcon'           => BBPCPRO_ASSETS . '/images/upload_background.png',

			'bbpc_notification_avatar' 		=> $img_url,
			'profile_menu_wrapper'			=> $profile_menu_wrapper,
			'notification_menu_wrapper' 	=> $notification_menu_wrapper,			
			'bbpc_reply_authors'			=> bbpc_reply_authors(),
			'real_time_alerts'              => array(
				'enabled'  => forumax_get_opt('real_time_alerts_enabled'),
				'label'    => forumax_get_opt('real_time_alerts_label', __('See %d new topics', 'forumax-pro')),
				'interval' => forumax_get_opt('real_time_alerts_interval', 30),
				'now'      => current_time('mysql', 1),
			)
		) );

		// Add inline CSS fallback
		wp_add_inline_style( 'bbpc-pro-frontend', '.bbpc-nav-notification.active .bbpc-notification-wrap { display: block !important; }' );

		// Enqueue always for logged in users to ensure JS logic controls execution
		if ( is_user_logged_in() && function_exists('forumax_is_promax') && forumax_is_promax() && function_exists('forumax_get_opt') && forumax_get_opt('real_time_alerts_enabled') ) {
			wp_enqueue_script( 'forumax-real-time-alerts' );
			wp_enqueue_style( 'forumax-real-time-alerts' );
		}

		// AJAX Reply assets - register and conditionally enqueue on single topic pages.
		wp_register_style( 'frmx-ajax-reply', BBPCPRO_ASSETS . '/css/ajax-reply.css', array(), BBPCPRO_VERSION );
		wp_register_script( 'frmx-ajax-reply', BBPCPRO_ASSETS . '/js/ajax-reply.js', array( 'jquery' ), BBPCPRO_VERSION, true );

		if (
			is_user_logged_in()
			&& function_exists( 'forumax_is_promax' )
			&& forumax_is_promax()
			&& function_exists( 'forumax_get_opt' )
			&& forumax_get_opt( 'is_ajax_reply' )
			&& function_exists( 'bbp_is_single_topic' )
			&& bbp_is_single_topic()
		) {
			wp_enqueue_style( 'frmx-ajax-reply' );
			wp_enqueue_script( 'frmx-ajax-reply' );

			// Get the last reply ID for polling.
			$topic_id      = get_the_ID();
			$last_reply_id = 0;
			if ( function_exists( 'bbp_get_reply_post_type' ) ) {
				$last_reply = get_posts( [
					'post_type'      => bbp_get_reply_post_type(),
					'post_parent'    => $topic_id,
					'post_status'    => 'publish',
					'posts_per_page' => 1,
					'orderby'        => 'ID',
					'order'          => 'DESC',
					'fields'         => 'ids',
				] );
				if ( ! empty( $last_reply ) ) {
					$last_reply_id = $last_reply[0];
				}
			}

			wp_localize_script( 'frmx-ajax-reply', 'frmx_ajax_reply', array(
				'ajaxurl'       => admin_url( 'admin-ajax.php' ),
				'nonce'         => wp_create_nonce( 'frmx_ajax_reply_nonce' ),
				'topic_id'      => $topic_id,
				'last_reply_id' => $last_reply_id,
				'poll_interval' => 30,
				'enabled'       => true,
				'i18n'          => array(
					'submitting'    => esc_html__( 'Submitting...', 'forumax-pro' ),
					'empty_content' => esc_html__( 'Reply content cannot be empty.', 'forumax-pro' ),
					'error'         => esc_html__( 'Something went wrong. Please try again.', 'forumax-pro' ),
					'add_file'      => esc_html__( '+ Add another file', 'forumax-pro' ),
				),
			) );
		}

		if ( ! empty( $opt['is_bbpc_insert_media'] ) ) {

			$should_enqueue = false;

			// Existing bbPress contexts
			if (
				( function_exists( 'is_singular' ) && is_singular( 'topic' ) )
				|| ( function_exists( 'bbp_is_single_reply' ) && bbp_is_single_reply() )
				|| ( function_exists( 'bbp_is_single_forum' ) && bbp_is_single_forum() )
				|| ( function_exists( 'bbp_is_reply_edit' ) && bbp_is_reply_edit() )
				|| ( function_exists( 'bbp_is_topic_edit' ) && bbp_is_topic_edit() )
			) {
				$should_enqueue = true;
			}

			// NEW: Standalone pages that embed the forms via shortcodes
			if ( ! $should_enqueue && is_page() ) {
				$page = get_post();
				if ( $page && function_exists( 'has_shortcode' ) ) {
					if (
						has_shortcode( $page->post_content, 'bbp-topic-form' )  // "Create New Topic" page
						|| has_shortcode( $page->post_content, 'bbp-reply-form' ) // reply form embedded on a page
					) {
						$should_enqueue = true;
					}
				}
			}

			if ( $should_enqueue ) {
				if ( function_exists( 'wp_enqueue_media' ) ) {
					wp_enqueue_media();
				}

				wp_enqueue_script(
					'bbp-eib-js',
					BBPCPRO_ASSETS . '/js/bbp-eib.js',
					array( 'jquery' ),
					BBPCPRO_VERSION,
					true
				);

				wp_enqueue_style(
					'bbp-eib-css',
					BBPCPRO_ASSETS . '/css/bbp-eib.css',
					[],
					BBPCPRO_VERSION
				);
			}
		}

	}
}