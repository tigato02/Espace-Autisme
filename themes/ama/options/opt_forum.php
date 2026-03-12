<?php
/**
 * Forum Settings - Redirects to Forumax Plugin
 */

Redux::set_section(
	$opt_name,
	array(
		'title'      => esc_html__( 'Forum Settings', 'ama' ),
		'id'         => 'forum_settings',
		'icon'       => 'dashicons dashicons-format-chat',
		'fields'     => array(
			array(
				'id'    => 'forum_notice',
				'type'  => 'info',
				'style' => 'warning',
				'icon'  => 'el el-info-circle',
				'title' => esc_html__( 'Forum Settings Moved', 'ama' ),
				'desc'  => sprintf(
					__( 'Forum settings have been moved to the <strong>Forumax</strong> plugin. Please go to <a href="%s">Forumax Settings</a> to configure your forum options.', 'ama' ),
					admin_url( 'admin.php?page=forumax' )
				),
			),
		),
	)
);
