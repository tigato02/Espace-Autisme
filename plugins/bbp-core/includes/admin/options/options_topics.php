<?php

// Create a section.
CSF::createSection(
	$prefix,
	[
		'title' => __('Forum Topics', 'forumax'),
		'id' => 'topics_fields',
		'icon' => 'dashicons dashicons-menu-alt3',
		'fields' => [
			[
				'title' => esc_html__('Title Prefix', 'forumax'),
				'id' => 'topic_title_prefix',
				'type' => 'text',
				'default' => esc_html__('Q:', 'forumax')
			],
			[
				'id' => 'is_solved_topics',
				'type' => 'switcher',
				'default' => true,
				'title' => __('Solved Topics', 'forumax'),
				'subtitle' => __('Enable/ Disable Solved Topics feature.', 'forumax'),
			],
			[
				'id' => 'auto_close_stale_topics',
				'type' => 'switcher',
				'title' => __('Auto-Close Stale Topics', 'forumax'),
				'subtitle' => __('Automatically close topics with no recent activity.', 'forumax'),
				'default' => false,
			],
			[
				'id' => 'auto_close_days',
				'type' => 'number',
				'title' => __('Close After (days)', 'forumax'),
				'subtitle' => __('Topics with no replies after this many days will be auto-closed.', 'forumax'),
				'default' => 90,
				'dependency' => ['auto_close_stale_topics', '==', 'true'],
			],
			[
				'id' => 'is_auto_approval_topics',
				'type' => 'switcher',
				'default' => false,
				'title' => __('Auto Approval', 'forumax'),
				'subtitle' => __('Enable/ Disable Auto Approval feature.', 'forumax'),
				'class' => 'st-pro-notice',
			],
			[
				'id' => 'topic_pending_notice',
				'type' => 'text',
				'title' => __('Pending Notice', 'forumax'),
				'default' => __('Your topic is awaiting for moderation.', 'forumax'),
				'dependency' => ['is_auto_approval_topics', '==', false],
				'class' => 'st-pro-notice',
			],
			[
				'id' => 'anonymous_topic',
				'type' => 'switcher',
				'title' => __('Anonymous Topic', 'forumax'),
				'subtitle' => __('Allow anonymous to create topics.', 'forumax'),
				'class' => 'st-pro-notice',
			],
			[
				'id' => 'anonymous_topic_label',
				'type' => 'text',
				'title' => __('Anonymous Label', 'forumax'),
				'default' => __('Post Anonymously', 'forumax'),
				'dependency' => ['anonymous_topic', '==', 'true',],
				'class' => 'st-pro-notice',
			],

			[
				'type' => 'subheading',
				'title' => __('Reaction', 'forumax'),
			],

			[
				'id' => 'topics_react_voting',
				'type' => 'switcher',
				'title' => __('React Reactions', 'forumax'),
				'subtitle' => __('To enable or disable the react reactions.', 'forumax'),
				'class' => 'st-promax-notice',
				'default' => false
			],
			[
				'id' => 'topics_react_label',
				'type' => 'text',
				'title' => __('React Button Text', 'forumax'),
				'default' => __('React', 'forumax'),
				'class' => 'st-promax-notice',
				'dependency' => ['topics_react_voting', '==', 'true',]
			],

			[
				'id' => 'reactions',
				'type' => 'group',
				'title' => __('Emoji Reactions', 'forumax'),
				'subtitle' => __('Manage or add emoji reactions.', 'forumax'),
				'class' => 'st-promax-notice',
				'fields' => [
					[
						'id' => 'icon',
						'type' => 'text',
						'title' => __('Icon (Emoji)', 'forumax'),
					],
					[
						'id' => 'label',
						'type' => 'text',
						'title' => __('Label', 'forumax'),
					],
				],
				'default' => [
					['icon' => '👍', 'label' => 'Like'],
					['icon' => '👎', 'label' => 'Dislike'],
					['icon' => '❤️', 'label' => 'Love'],
					['icon' => '😂', 'label' => 'Haha'],
					['icon' => '😮', 'label' => 'Wow'],
					['icon' => '😢', 'label' => 'Sad'],
					['icon' => '😡', 'label' => 'Angry'],
				],
				'dependency' => ['topics_react_voting', '==', 'true',],
				'button_title' => __('Add Reaction', 'forumax'),
				'button_remove' => true,
				'add_title' => __('Add New Reaction', 'forumax'),
				'remove_title' => __('Remove Reaction', 'forumax'),
				'accordion_title_auto' => true,
				'accordion_title_number' => true,
				'accordion_title_prefix' => __('Reaction:', 'forumax'),
			],
			[
				'type' => 'subheading',
				'title' => __('Same Topic Voting', 'forumax'),
			],
			[
				'id' => 'same_topic_voting',
				'type' => 'switcher',
				'title' => __('Enable / Disable', 'forumax'),
				'class' => 'st-pro-notice',
			],
			[
				'id' => 'same_topic_settings',
				'type' => 'tabbed',
				'title' => __('Settings', 'forumax'),
				'subtitle' => __('Customize voting button text and color for single topic.', 'forumax'),
				'dependency' => ['same_topic_voting', '==', 'true',],
				'tabs' => array(
					array(
						'title' => __('Button', 'forumax'),
						'fields' => array(
							[
								'id' => 'same_topic_voting_label',
								'type' => 'text',
								'title' => __('Label', 'forumax'),
								'default' => __('I have the same question', 'forumax'),
								'class' => 'st-pro-notice'
							],
							[
								'id' => 'same_topic_color',
								'type' => 'link_color',
								'title' => __('Color', 'forumax'),
								'output' => '.bbpc-same-topic-btn',
								'output_mode' => 'color',
								'output_important' => true,
								'class' => 'st-pro-notice'
							],
							[
								'id' => 'same_topic_bg_color_normal',
								'type' => 'background',
								'title' => __('Background', 'forumax'),
								'background_image' => false,
								'background_attachment' => false,
								'background_position' => false,
								'background_repeat' => false,
								'background_size' => false,
								'output' => '.bbpc-same-topic-btn',
								'output_mode' => 'background',
								'output_important' => true,
								'class' => 'st-pro-notice'
							],
							[
								'id' => 'same_topic_bg_color_hover',
								'type' => 'background',
								'title' => __('Hover Background', 'forumax'),
								'background_image' => false,
								'background_attachment' => false,
								'background_position' => false,
								'background_repeat' => false,
								'background_size' => false,
								'output' => '.bbpc-same-topic-btn:hover',
								'output_mode' => 'background',
								'output_important' => true,
								'class' => 'st-pro-notice'
							]
						)
					),
					array(
						'title' => __('Success', 'forumax'),
						'fields' => array(
							[
								'id' => 'same_topic_voting_success',
								'type' => 'text',
								'title' => __('Text', 'forumax'),
								'default' => __('Updated vote successfully', 'forumax'),
								'class' => 'st-pro-notice'
							],
							[
								'id' => 'same_topic_success_color',
								'type' => 'link_color',
								'title' => __('Color', 'forumax'),
								'default' => array(
									'color' => '#4a4a4a',
									'hover' => '#4a4a4a',
								),
								'output' => '.same-topic-voting-notice',
								'output_mode' => 'color',
								'output_important' => true,
								'class' => 'st-pro-notice'
							],
							[
								'id' => 'same_topic_bg_success_color',
								'type' => 'background',
								'title' => __('Background', 'forumax'),
								'background_image' => false,
								'background_attachment' => false,
								'background_position' => false,
								'background_repeat' => false,
								'background_size' => false,
								'default' => [
									'background-color' => '#f9f9f9'
								],
								'output' => '.same-topic-voting-notice',
								'output_mode' => 'background',
								'output_important' => true,
								'class' => 'st-pro-notice'
							],
							[
								'id' => 'same_topic_bg_success_color_hover',
								'type' => 'background',
								'title' => __('Hover Background', 'forumax'),
								'background_image' => false,
								'background_attachment' => false,
								'background_position' => false,
								'background_repeat' => false,
								'background_size' => false,
								'default' => [
									'background-color' => '#f9f9f9'
								],
								'output' => '.same-topic-voting-notice:hover',
								'output_mode' => 'background',
								'output_important' => true,
								'class' => 'st-pro-notice'
							]
						)
					)
				)
			],
			[
				'type' => 'heading',
				'title' => esc_html__('Sharing Topics', 'forumax'),
			],
			[
				'id' => 'is_social_links',
				'type' => 'switcher',
				'title' => esc_html__('Share Button', 'forumax'),
				'text_on' => esc_html__('Enabled', 'forumax'),
				'text_off' => esc_html__('Disabled', 'forumax'),
				'text_width' => 92,
				'default' => true
			],
			[
				'id' => 'share_btn_label',
				'type' => 'text',
				'title' => esc_html__('Share Button Label', 'forumax'),
				'default' => esc_html__('Share this Topic', 'forumax'),
				'dependency' => array(
					array('is_copy_link', '==', '1'),
					array('is_social_links', '==', '1'),
				)
			],
			[
				'id' => 'is_copy_link',
				'type' => 'switcher',
				'title' => esc_html__('Copy Link Button', 'forumax'),
				'dependency' => array('is_social_links', '==', '1'),
				'text_width' => 72,
				'default' => true,
			],
			[
				'id' => 'copy_link_label',
				'type' => 'text',
				'title' => esc_html__('Copy Link Label', 'forumax'),
				'default' => esc_html__('Or copy link', 'forumax'),
				'dependency' => array(
					array('is_copy_link', '==', '1'),
					array('is_social_links', '==', '1'),
				)
			],
			[
				'id' => 'copy_link_text_success',
				'type' => 'text',
				'title' => esc_html__('Success Message', 'forumax'),
				'default' => esc_html__('URL copied to clipboard', 'forumax'),
				'dependency' => array(
					array('is_copy_link', '==', '1'),
					array('is_social_links', '==', '1'),
				)
			],
			[
				'type' => 'heading',
				'title' => __('Real-Time Alert', 'forumax'),
			],
			[
				'id' => 'real_time_alerts_enabled',
				'type' => 'switcher',
				'title' => __('Real-Time Chat Notice', 'forumax'),
				'default' => false,
				'class' => 'st-promax-notice',
			],
			[
				'id' => 'real_time_alerts_label',
				'type' => 'text',
				'title' => __('Alert Label', 'forumax'),
				'default' => __('See %d new topics', 'forumax'),
				'desc' => __('Use %d for the number of topics.', 'forumax'),
				'dependency' => ['real_time_alerts_enabled', '==', 'true'],
				'class' => 'st-promax-notice',
			],
			[
				'id' => 'real_time_alerts_interval',
				'type' => 'number',
				'title' => __('Polling Interval (seconds)', 'forumax'),
				'default' => 30,
				'min' => 5,
				'max' => 300,
				'dependency' => ['real_time_alerts_enabled', '==', 'true'],
				'class' => 'st-promax-notice',
			],
			[
				'id' 	=> 'topic_subscription',
				'title' => esc_html__('Subscription', 'forumax'),
				'subtitle'   => esc_html__('Subscription settings for logged out users.', 'forumax'),
				'type' => 'subheading'
			],		
			[
				'title' => esc_html__('Enable / Disable', 'forumax'),
				'id' => 'is_topic_subscription',
				'type' => 'switcher',
				'text_on' => esc_html__('Show', 'forumax'),
				'text_off' => esc_html__('Hide', 'forumax'),
				'default' => '1',
				'text_width' => 80,
			],
			[
				'title'     => esc_html__('Subscribe Button', 'forumax'),
				'id'        => 'logout_subscription_btn',
				'type'      => 'text',
				'default'   => esc_html__('Subscribe', 'forumax'),
				'dependency' => array( 'is_topic_subscription', '==', '1' )
			],
			[
				'title' => esc_html__('Title', 'forumax'),
				'id' => 'subscription_modal_title',
				'type' => 'text',
				'default' => esc_html__('Login to the community', 'forumax'),
				'dependency' => array( 'is_topic_subscription', '==', '1' )
			],
			[
				'title' => esc_html__('Subtitle', 'forumax'),
				'id' => 'subscription_modal_subtitle',
				'type' => 'text',
				'default' => esc_html__('You must be logged in to subscribe to this topic.', 'forumax'),
				'dependency' => array( 'is_topic_subscription', '==', '1' )
			],			
			[
				'title' => esc_html__('Login Button', 'forumax'),
				'id' => 'logout_login_btn',
				'type' => 'text',
				'default' => esc_html__('Login', 'forumax'),
				'dependency' => array( 'is_topic_subscription', '==', '1' )
			],
			[
				'title' => esc_html__('Login Type', 'forumax'),
				'id' => 'login_url_type',
				'type' => 'select',
				'default' => 'default',
				'options' => array(
					'default' => esc_html__('Default Login', 'forumax'),
					'custom' => esc_html__('Custom Page', 'forumax'),
				),
				'dependency' => array( 'is_topic_subscription', '==', '1' )
			],
			[
				'title' => esc_html__('Select Page', 'forumax'),
				'id' => 'login_page',
				'type' => 'select',
				'options' => 'pages',
				'dependency' => array(
					array( 'login_url_type', '==', 'custom' ),
					array( 'is_topic_subscription', '==', '1' ),
				)
			]
		]
	]
);