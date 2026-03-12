<?php
/**
 * Chat Settings
 *
 * Handles settings registration for the Chat module.
 *
 * @package Forumax_Pro\Chat
 */

namespace Forumax_Pro\Chat;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Class Chat_Settings
 *
 * Handles settings registration for the Chat module.
 */
class Chat_Settings
{


	/**
	 * Initialize settings.
	 */
	public static function init()
	{
		add_filter('csf_bbp_core_settings_sections', array(__CLASS__, 'add_chat_settings'), 99);
	}

	/**
	 * Add chat settings section.
	 *
	 * @param array $sections Existing settings sections.
	 * @return array Modified sections.
	 */
	public static function add_chat_settings($sections)
	{
		$new_fields = array(
			array(
				'type' => 'subheading',
				'content' => esc_html__('Positioning', 'forumax-pro'),
				'dependency' => array('forumax_chat_enabled', '==', 'true'),
			),
			array(
				'id' => 'forumax_chat_position',
				'type' => 'radio',
				'title' => esc_html__('Chat Position', 'forumax-pro'),
				'options' => array(
					'right' => esc_html__('Right', 'forumax-pro'),
					'left' => esc_html__('Left', 'forumax-pro'),
				),
				'default' => 'right',
				'inline' => true,
				'dependency' => array('forumax_chat_enabled', '==', 'true'),
			),
			array(
				'id' => 'forumax_chat_bottom_offset',
				'type' => 'number',
				'title' => esc_html__('Bottom Distance (px)', 'forumax-pro'),
				'default' => 20,
				'unit' => 'px',
				'desc' => esc_html__('How much distance from the bottom of the screen.', 'forumax-pro'),
				'dependency' => array('forumax_chat_enabled', '==', 'true'),
			),
			array(
				'id' => 'forumax_chat_other_bubble_text_color',
				'type' => 'color',
				'title' => esc_html__('Others Text Color', 'forumax-pro'),
				'default' => '#0c0d0e',
				'output' => ':root',
				'output_mode' => '--forumax-chat-bubble-other-text',
				'dependency' => array('forumax_chat_enabled', '==', 'true'),
			),
		);

		// Try to find the existing chat_opt section from the base plugin
		if (is_array($sections)) {
			foreach ($sections as &$section) {
				if (isset($section['id']) && $section['id'] === 'chat_opt') {
					$section['fields'] = array_merge($section['fields'], $new_fields);
					return $sections;
				}
			}
		}

		// If chat_opt section not found, just return original sections to avoid breaking things
		return $sections;
	}
}

