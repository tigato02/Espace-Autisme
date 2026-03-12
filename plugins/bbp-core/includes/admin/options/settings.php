<?php
if ( class_exists( 'CSF' ) ) {

	// Set a unique slug-like ID.
	$prefix = 'bbp_core_settings';

	// Create options.
	CSF::createOptions(
		$prefix,
		[
			'framework_title' => __( 'Forumax Settings', 'forumax' ),
			'framework_class' => 'forumax-settings',
			'theme'           => 'dark',

			'menu_title'      => __( 'Settings', 'forumax' ),
			'menu_slug'       => 'forumax-settings',
			'menu_type'       => 'submenu',
			'menu_parent'     => 'forumax',
			'show_bar_menu'   => false,

			// Footer.
			'footer_text'     => '',
			'footer_after'    => '',
			'footer_credit'   => '',
			// customizer
			'show_in_customizer' =>  forumax_get_opt( 'customizer_visibility' ),
		]
	);

	// Widgets Settings.
	define( 'FORUMAX_SETTINGS_PATH', plugin_dir_path( __FILE__ ) );

	include FORUMAX_SETTINGS_PATH . 'options_general.php';
	include FORUMAX_SETTINGS_PATH . 'options_admin_ui.php';
	include FORUMAX_SETTINGS_PATH . 'options_topics.php';
	include FORUMAX_SETTINGS_PATH . 'options_replies.php';
	include FORUMAX_SETTINGS_PATH . 'options_users.php';
	include FORUMAX_SETTINGS_PATH . 'options_voting.php';
	include FORUMAX_SETTINGS_PATH . 'options_attachments.php';
	include FORUMAX_SETTINGS_PATH . 'options_mini_profile.php';
	include FORUMAX_SETTINGS_PATH . 'options_notification.php';
	include FORUMAX_SETTINGS_PATH . 'options_shortcode.php';
	include FORUMAX_SETTINGS_PATH . 'options_chat.php';
	include FORUMAX_SETTINGS_PATH . 'options-social-login.php';
	include FORUMAX_SETTINGS_PATH . 'options_backup.php';

	// Additional fields
	do_action('bbpc_additoinal_csf_fields', $prefix);
	
	if ( ! class_exists( 'bbPress' ) ) {
		return;
	}
}
