<?php
// Create a section.
CSF::createSection(
	$prefix,
	[
		'title'  => __( 'Social Login', 'forumax' ),
		'icon'   => 'dashicons dashicons-share-alt',
		'fields' => [
			[
				'id'      => 'social_login_enabled',
				'type'    => 'switcher',
				'title'   => esc_html__( 'Enable Social Login', 'forumax' ),
				'default' => false,
                'class'   => 'st-promax-notice'
			],

			[
				'id'         => 'social_login_notice',
				'type'       => 'notice',
				'style'      => 'info',
				'content'    => esc_html__( 'Configure your social login providers below. Make sure to create apps on the respective platforms and enter the required credentials.', 'forumax' ),
				'dependency' => [ 'social_login_enabled', '==', 'true' ],
			],

			// Google Provider
			[
				'id'         => 'social_login_google',
				'type'       => 'fieldset',
				'title'      => esc_html__( 'Google Login', 'forumax' ),
				'dependency' => [ 'social_login_enabled', '==', 'true' ],
				'class'   => 'st-promax-notice',
				'fields'     => [
					[
						'id'      => 'social_login_google_enabled',
						'type'    => 'switcher',
						'title'   => esc_html__( 'Enable Google Login', 'forumax' ),
						'default' => false,
					],
					[
						'id'         => 'social_login_google_client_id',
						'type'       => 'text',
						'title'      => esc_html__( 'Client ID', 'forumax' ),
						'desc'       => sprintf(
							__( 'Get your Client ID from <a href="%s" target="_blank">Google Developer Console</a>', 'forumax' ),
							'https://console.developers.google.com/'
						),
						'dependency' => [ 'social_login_google_enabled', '==', 'true' ],
					],
					[
						'id'         => 'social_login_google_redirect_uri',
						'type'       => 'notice',
						'style'      => 'info',
						'title'      => esc_html__( 'Authorized Redirect URI', 'forumax' ),
						'content'    => sprintf(
							__( 'Copy this URI and paste it into the "Authorized redirect URIs" field in your Google Console: <code>%s</code>', 'forumax' ),
							add_query_arg( array( 'provider' => 'google' ), wp_login_url() )
						),
						'dependency' => [ 'social_login_google_enabled', '==', 'true' ],
					],
					[
						'id'         => 'social_login_google_client_secret',
						'type'       => 'text',
						'title'      => esc_html__( 'Client Secret', 'forumax' ),
						'dependency' => [ 'social_login_google_enabled', '==', 'true' ],
					],
				],
			],

			// Facebook Provider
			[
				'id'         => 'social_login_facebook',
				'type'       => 'fieldset',
				'title'      => esc_html__( 'Facebook Login', 'forumax' ),
				'dependency' => [ 'social_login_enabled', '==', 'true' ],
				'class'   => 'st-promax-notice',
				'fields'     => [
					[
						'id'      => 'social_login_facebook_enabled',
						'type'    => 'switcher',
						'title'   => esc_html__( 'Enable Facebook Login', 'forumax' ),
						'default' => false,
					],
					[
						'id'         => 'social_login_facebook_app_id',
						'type'       => 'text',
						'title'      => esc_html__( 'App ID', 'forumax' ),
						'desc'       => sprintf(
							__( 'Get your App ID from <a href="%s" target="_blank">Facebook Developers</a>', 'forumax' ),
							'https://developers.facebook.com/'
						),
						'dependency' => [ 'social_login_facebook_enabled', '==', 'true' ],
					],
					[
						'id'         => 'social_login_facebook_redirect_uri',
						'type'       => 'notice',
						'style'      => 'info',
						'title'      => esc_html__( 'Authorized Redirect URI', 'forumax' ),
						'content'    => sprintf(
							__( 'Copy this URI and paste it into the "Valid OAuth Redirect URIs" field in your Facebook App settings: <code>%s</code>', 'forumax' ),
							add_query_arg( array( 'provider' => 'facebook' ), wp_login_url() )
						),
						'dependency' => [ 'social_login_facebook_enabled', '==', 'true' ],
					],
					[
						'id'         => 'social_login_facebook_app_secret',
						'type'       => 'text',
						'title'      => esc_html__( 'App Secret', 'forumax' ),
						'dependency' => [ 'social_login_facebook_enabled', '==', 'true' ],
					],
				],
			],

			// X Provider
			[
				'id'         => 'social_login_twitter',
				'type'       => 'fieldset',
				'title'      => esc_html__( 'X Login', 'forumax' ),
				'dependency' => [ 'social_login_enabled', '==', 'true' ],
				'class'   => 'st-promax-notice',
				'fields'     => [
					[
						'id'      => 'social_login_twitter_enabled',
						'type'    => 'switcher',
						'title'   => esc_html__( 'Enable X Login', 'forumax' ),
						'default' => false,
					],
					[
						'id'         => 'social_login_twitter_api_key',
						'type'       => 'text',
						'title'      => esc_html__( 'API Key', 'forumax' ),
						'desc'       => sprintf(
							__( 'Get your API Key from <a href="%s" target="_blank">X Developer Portal</a>', 'forumax' ),
							'https://developer.twitter.com/'
						),
						'dependency' => [ 'social_login_twitter_enabled', '==', 'true' ],
					],
					[
						'id'         => 'social_login_twitter_redirect_uri',
						'type'       => 'notice',
						'style'      => 'info',
						'title'      => esc_html__( 'Authorized Callback URL', 'forumax' ),
						'content'    => sprintf(
							__( 'Copy this URI and paste it into the "Callback URI / Redirect URL" field in your X App settings: <code>%s</code>', 'forumax' ),
							add_query_arg( array( 'provider' => 'twitter' ), wp_login_url() )
						),
						'dependency' => [ 'social_login_twitter_enabled', '==', 'true' ],
					],
					[
						'id'         => 'social_login_twitter_api_secret',
						'type'       => 'text',
						'title'      => esc_html__( 'API Secret', 'forumax' ),
						'dependency' => [ 'social_login_twitter_enabled', '==', 'true' ],
					],
				],
			],
		],
	]
);
