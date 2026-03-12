<?php

	namespace AmaCore\Widgets;

	use Elementor\Controls_Manager;
	use Elementor\Widget_Base;

	// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Newsletter extends Widget_Base {
	public function get_name() {
		return 'ama_newsletter';
	}

	public function get_title() {
		return esc_html__( 'Ama Newsletter', 'ama-core' );
	}

	public function get_icon() {
		return 'eicon-mailchimp';
	}

	public function get_keywords() {
		return [ 'mailchimp', 'subscribe', 'email' ];
	}

	public function get_categories() {
		return [ 'ama-elements' ];
	}

	protected function register_controls() {
		// ------- Choose Style ---------- //
		$this->start_controls_section(
			'style_sec',
			[
				'label' => esc_html__( 'Choose Style', 'ama-core' ),
			]
		);

		$this->add_control(
			'style',
			[
				'label'   => esc_html__( 'Newsletter Style', 'ama-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'1' => esc_html__( 'Newsletter One', 'ama-core' ),
					'2' => esc_html__( 'Newsletter Two', 'ama-core' ),
				],
				'default' => '1',
			]
		);

		$this->add_control(
			'input_placeholder',
			[
				'label'   => __( 'Input placeholder', 'ama-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Enter your email here', 'ama-core' ),
			]
		);

		$this->add_control(
			'action_url',
			[
				'label'       => __( 'Action Url', 'ama-core' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'description' => __( 'Enter here your MailChimp action URL. <a href="https://is.gd/BKKK7B" target="_blank"> How to </a>', 'ama-core' ),
				'default'     => 'https://xyz.us17.list-manage.com/subscribe/post?u=6e94cdc3130702cccf40e1c25&amp;id=e7ff220f46',
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'       => __( 'Button Label', 'ama-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'Subscribe', 'ama-core' ),
				'placeholder' => __( 'Subscribe button text', 'ama-core' ),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'newsletter_styling',
			[
				'label' => __( 'Subscribe Button', 'ama-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->start_controls_tabs(
			'subscribe_button'
		);

		$this->start_controls_tab(
			'btn_normal',
			[
				'label' => esc_html__( 'Normal', 'ama-core' ),
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'     => 'btn_normal_bg',
				'label'    => esc_html__( 'Background Color', 'ama-core' ),
				'types'    => [ 'classic', 'gradient', 'video' ],
				'selector' => '{{WRAPPER}} .newsletter-form-widget .form-group button',
			]
		);

		$this->add_control(
			'btn_normal_color',
			[
				'label'     => esc_html__( 'Color', 'ama-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .newsletter-form-widget .form-group button' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'btn_hover',
			[
				'label' => esc_html__( 'Hover', 'ama-core' ),
			]
		);

		$this->add_control(
			'btn_hover_color',
			[
				'label'     => esc_html__( 'Color', 'ama-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}  .newsletter-form-widget .form-group button:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'     => 'btn_hover_bg',
				'label'    => esc_html__( 'Background Color', 'ama-core' ),
				'types'    => [ 'classic', 'gradient', 'video' ],
				'selector' => '{{WRAPPER}} .newsletter-form-widget .form-group button:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings();

		$btn_label = ! empty( $settings['btn_label'] ) ? $settings['btn_label'] : __( 'Subscribe', 'ama-core' );

		include "inc/newsletter/newsletter-{$settings['style']}.php";

	}
}
