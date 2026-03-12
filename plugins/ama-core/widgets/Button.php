<?php
namespace AmaCore\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Button extends Widget_Base {
	public function get_name() {
		return 'ama_button';
	}

	public function get_title() {
		return esc_html__( 'Ama Button', 'ama-core' );
	}

	public function get_icon() {
		return 'eicon-button';
	}

	public function get_keywords() {
		return [ 'pulse', 'button', 'animated' ];
	}

	public function get_categories() {
		return [ 'ama-elements' ];
	}

	protected function register_controls() {
		//-------------------------------- Choose Style ------------------------------------- //
		$this->start_controls_section(
			'style_sec',
			[
				'label' => esc_html__( 'Choose Style', 'ama-core' ),
			]
		);

		$this->add_control(
			'style',
			[
				'label'   => esc_html__( 'Button Style', 'ama-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'1' => esc_html__( 'Arrow Down', 'ama-core' ),
					'2' => esc_html__( 'Arrow Right', 'ama-core' ),
				],
				'default' => '2',
			]
		);

		$this->end_controls_section();


		//--------- Button Content
		$this->start_controls_section(
			'content_sec',
			[
				'label' => esc_html__( 'Button Content', 'ama-core' ),
			]
		);

		$this->add_control(
			'btn_url',
			[
				'label'       => esc_html__( 'Button Link', 'ama-core' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => __( 'https://your-link.com', 'ama-core' ),
				'default'     => [
					'url'         => '#',
					'is_external' => true,
					'nofollow'    => true,
				],
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'       => esc_html__( 'Button Label', 'ama-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'Learn More',
			]
		);

		$this->end_controls_section();


		$this->start_controls_section(
			'btn_styling', [
				'label' => esc_html__( 'Button Style', 'ama-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'ama-core' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .aj-pulse-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs(
			'btn_and_hover'
		);

		$this->start_controls_tab(
			'normal', [
				'label' => esc_html__( 'Normal', 'ama-core' ),
			]
		);

		$this->add_control(
			'color',
			[
				'label'     => esc_html__( 'Text Color', 'ama-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .aj-pulse-btn' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'label'    => esc_html__( 'Typography', 'ama-core' ),
				'selector' => '{{WRAPPER}} .aj-pulse-btn',
			]
		);


		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'     => 'background',
				'label'    => esc_html__( 'Background', 'ama-core' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .aj-pulse-btn',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'border',
				'label'    => esc_html__( 'Border', 'ama-core' ),
				'selector' => '{{WRAPPER}} .aj-pulse-btn',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'hover', [
				'label' => esc_html__( 'Hover', 'ama-core' ),
			]
		);

		$this->add_control(
			'hover_color',
			[
				'label'     => esc_html__( 'Button Color', 'ama-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .aj-pulse-btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'hover_btn_typography',
				'label'    => esc_html__( 'Typography', 'ama-core' ),
				'selector' => '{{WRAPPER}} .aj-pulse-btn',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'     => 'hover_background',
				'label'    => esc_html__( 'Background', 'ama-core' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .aj-pulse-btn:hover',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'hover_border',
				'label'    => esc_html__( 'Border', 'ama-core' ),
				'selector' => '{{WRAPPER}} .aj-pulse-btn:hover',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings();

		include( "inc/button/button-{$settings['style']}.php" );
	}
}