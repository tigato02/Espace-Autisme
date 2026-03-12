<?php
namespace AmaCore\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Hero extends Widget_Base {
	public function get_name() {
		return 'ama_hero';
	}

	public function get_title() {
		return esc_html__( 'Hero Search', 'ama-core' );
	}

	public function get_icon() {
		return 'eicon-device-desktop';
	}

	public function get_categories() {
		return [ 'ama-elements' ];
	}

	public function get_script_depends() {
		return [ 'ama-ajax', 'ama-custom' ];
	}

	protected function register_controls() {
		// -------------------------------- Choose Style ------------------------------------- //
		$this->start_controls_section(
			'style_sec',
			[
				'label' => esc_html__( 'Preset Skins', 'ama-core' ),
			]
		);

		$this->add_control(
			'style',
			[
				'label'   => esc_html__( 'Hero Style', 'ama-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'1' => esc_html__( '01 Classic', 'ama-core' ),
					'2' => esc_html__( '02 Modern', 'ama-core' ),
					'3' => esc_html__( '03 Elegant', 'ama-core' ),
					'4' => esc_html__( '04 Community', 'ama-core' ),
					'5' => esc_html__( '05 Support', 'ama-core' ),
				],
				'default' => '1',
			]
		);

		$this->end_controls_section();

		/*------- Title Section --------*/
		$this->start_controls_section(
			'content_sec',
			[
				'label' => esc_html__( 'Title', 'ama-core' ),
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title Text', 'ama-core' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'default'     => 'Welcome to Ama Support Center',
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'ama-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => ama_el_title_tags(),
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'       => esc_html__( 'Subtitle Text', 'ama-core' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'default'     => 'Meet other Ama users like you. Get answers & discover new ways to use Ama.',
				'separator'   => 'before',
				'condition'   => [
					'style' => [ '1', '4', '5' ],
					'style!' => [ '2', '3' ],
				],
			]
		);

		$this->end_controls_section();

		/** ============ Search Form ============ */
		$this->start_controls_section(
			'search_form_sec',
			[
				'label' => esc_html__( 'Search Form', 'ama-core' ),
			]
		);

		$this->add_control(
			'placeholder',
			[
				'label'       => esc_html__( 'Placeholder', 'ama-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'Search for Topics....',
			]
		);

		$this->add_control(
			'submit_label',
			[
				'label'       => esc_html__( 'Submit button label', 'ama-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'Search',
				'condition'   => [
					'style' => [ '1' ],
					'style!' => [ '2', '3', '4', '5' ],
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'keywords_sec',
			[
				'label' => esc_html__( 'Keywords', 'ama-core' ),
			]
		);

		$this->add_control(
			'is_keywords',
			[
				'label'        => esc_html__( 'Keywords', 'ama-core' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'keywords_label',
			[
				'label'       => esc_html__( 'Keywords Label', 'ama-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'Popular:',
				'condition'   => [
					'is_keywords' => 'yes',
				],
			]
		);

		$keywords = new \Elementor\Repeater();

		$keywords->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'ama-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			]
		);

		$this->add_control(
			'keywords',
			[
				'label'         => esc_html__( 'Repeater List', 'ama-core' ),
				'type'          => \Elementor\Controls_Manager::REPEATER,
				'fields'        => $keywords->get_controls(),
				'default'       => [
					[
						'title' => esc_html__( 'Keyword #1', 'ama-core' ),
					],
					[
						'title' => esc_html__( 'Keyword #2', 'ama-core' ),
					],
				],
				'title_field'   => '{{{ title }}}',
				'prevent_empty' => false,
				'condition'     => [
					'is_keywords' => 'yes',
				],
			]
		);

		$this->end_controls_section();

		/**
		 * Peoples Images
		 */
		$this->start_controls_section(
			'peoples_sec',
			[
				'label'     => esc_html__( 'Peoples Images', 'ama-core' ),
				'condition' => [
					'style' => [ '5' ],
				],
			]
		);

		$peoples = new \Elementor\Repeater();

		$peoples->add_control(
			'image',
			[
				'label' => esc_html__( 'People Image', 'ama-core' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);

		$peoples->add_responsive_control(
			'people_left_position',
			[
				'label'     => esc_html__( 'Horizontal Position', 'ama-core' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => 'left: {{SIZE}}%;',
				],
			]
		);

		$peoples->add_responsive_control(
			'people_top_position',
			[
				'label'     => esc_html__( 'Vertical Position', 'ama-core' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}}' => 'top: {{SIZE}}%;',
				],
			]
		);

		$this->add_control(
			'peoples',
			[
				'label'       => esc_html__( 'Peoples', 'rogan-core' ),
				'type'        => Controls_Manager::REPEATER,
				'title_field' => '{{{ name }}}',
				'fields'      => $peoples->get_controls(),
			]
		);

		$this->end_controls_section();


		/*------- Section Style --------*/
		$this->start_controls_section(
			'section_style',
			[
				'label' => esc_html__( 'Section', 'ama-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'sec_padding',
			[
				'label'      => esc_html__( 'padding', 'ama-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .ama_search_hero' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .docly-banner-support' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'style' => [ '1','3', '4', '5' ],
				],
				'default'    => [
					'unit' => 'px',
				],
			]
		);

		$this->add_control(
			'section2_padding',
			[
				'label'      => esc_html__( 'padding', 'ama-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .doc_banner_content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'style' => [ '2' ],
				],
				'default'    => [
					'unit' => 'px',
				],
			]
		);

		$this->add_control(
			'sec_height',
			[
				'label'      => esc_html__( 'Height', 'ama-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 1000,
						'step' => 10,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .banner-area-3' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .banner-area-4' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .banner-area-5' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .banner-area-6' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .docly-banner-support' => 'height: {{SIZE}}{{UNIT}};',
				],
				'separator'  => 'before',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'     => 'sec_bg_colors',
				'label'    => esc_html__( 'Background', 'ama-core' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .ama_search_hero',
			]
		);

		$this->add_control(
			'is_banner_shape',
			[
				'label'        => esc_html__( 'Show Banner Shapes', 'ama-core' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'ama-core' ),
				'label_off'    => esc_html__( 'Hide', 'ama-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();


		// --------- Style tab
		$this->start_controls_section(
			'style_content_sec',
			[
				'label' => esc_html__( 'Contents', 'ama-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_heading',
			[
				'label'     => esc_html__( 'Title', 'ama-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'typography_title',
				'selector' => '{{WRAPPER}} .banner-title-h1,   
							   {{WRAPPER}} .banner-title',
			]
		);

		$this->add_control(
			'color_title',
			[
				'label'     => esc_html__( 'Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner-title-h1' => 'color: {{VALUE}};',
					'{{WRAPPER}} .banner-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'subtitle_heading',
			[
				'label'     => esc_html__( 'Subtitle', 'ama-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'style' => [ '1', '4', '5' ],
					'style!' => [ '2', '3' ],
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'typography_subtitle',
				'selector' => '{{WRAPPER}} .banner-text-p,
							   {{WRAPPER}} .banner-description,
							   {{WRAPPER}} .banner-text',
				'condition'   => [
					'style' => [ '1', '4', '5' ],
					'style!' => [ '2', '3' ],
				],
			]
		);

		$this->add_control(
			'color_subtitle',
			[
				'label'     => esc_html__( 'Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner-text-p' => 'color: {{VALUE}};',
					'{{WRAPPER}} .banner-description' => 'color: {{VALUE}};',
					'{{WRAPPER}} .banner-text' => 'color: {{VALUE}};',
				],
				'condition'   => [
					'style' => [ '1', '4', '5' ],
					'style!' => [ '2', '3' ],
				],
			]
		);

		$this->end_controls_section();
		
		// Keywords styling
		$this->start_controls_section(
			'ama_search_style_keywords', [
				'label' => esc_html__( 'Keywords', 'ama-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'margin_keywords', [
				'label'       => esc_html__( 'Margin', 'ama-core' ),
				'description' => esc_html__( 'Margin around the keywords block', 'ama-core' ),
				'type'        => Controls_Manager::DIMENSIONS,
				'size_units'  => [ 'px', '%', 'em' ],
				'selectors'   => [ '{{WRAPPER}} .header_search_keyword' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				'separator'   => 'before',
				'default'     => [
					'unit' => 'px', // The selected CSS Unit. 'px', '%', 'em',
				],
			]
		);

		$this->add_control(
			'keywords_label_heading', [
				'label'     => esc_html__( 'Label', 'ama-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'keyword_label_typography',
				'selector' => '{{WRAPPER}} .search_keyword_label',
			]
		);

		$this->add_control(
			'color_keywords_label', [
				'label'     => esc_html__( 'Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .header_search_keyword .header-search-form__keywords-label' => 'color: {{VALUE}};',
				]
			]
		);

		$this->add_control(
			'keywords_heading', [
				'label'     => esc_html__( 'Keywords', 'ama-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->start_controls_tabs(
			'tabs_keywords_style'
		);

		$this->start_controls_tab(
			'keywords_style',
			[
				'label' => esc_html__( 'Normal', 'ama-core' ),
			]
		);

		$this->add_control(
			'color_keywords', [
				'label'     => esc_html__( 'Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .header_search_keyword ul li a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'color_keywords_bg', [
				'label'     => esc_html__( 'Background', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .header_search_keyword ul li a' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'color_keywords_border', [
				'label'     => esc_html__( 'Border Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .search-banner-light .header_search_keyword ul li a' => 'border-color: {{VALUE}};',
				],
				'separator' => 'after',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'keywords_style_hover',
			[
				'label' => esc_html__( 'Hover', 'ama-core' ),
			]
		);

		$this->add_control(
			'color_keywords_hover', [
				'label'     => esc_html__( 'Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .header_search_keyword ul li a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'color_keywords_bg_hover', [
				'label'     => esc_html__( 'Background', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .header_search_keyword ul li a:hover' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'hover_color_keywords_border', [
				'label'     => esc_html__( 'Border Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .search-banner-light .header_search_keyword ul li a:hover' => 'border-color: {{VALUE}};',
				],
				'separator' => 'after',
			]
		);

		$this->end_controls_tabs();
		
		$this->add_group_control(
			Group_Control_Typography::get_type(), [
				'name'     => 'typography_keywords',
				'selector' => '{{WRAPPER}} .header_search_keyword ul li a',
			]
		);

		$this->add_control(
			'keywords_padding', [
				'label'      => esc_html__( 'Padding', 'ama-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .header_search_keyword ul li a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				'default'    => [
					'unit' => 'px', // The selected CSS Unit. 'px', '%', 'em',
				],
			]
		);

		$this->add_control(
			'border_radius', [
				'label'      => esc_html__( 'Border Radius', 'ama-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [ '{{WRAPPER}} .header_search_keyword ul li a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				'default'    => [
					'unit' => 'px', // The selected CSS Unit. 'px', '%', 'em',
				],
			]
		);

		$this->end_controls_section();
		
	}
	
	protected function render() {
		$settings     = $this->get_settings();
		$title_tag    = ! empty( $settings['title_tag'] ) ? $settings['title_tag'] : 'h1';
		$title        = $settings['title'];
		$subtitle     = $settings['subtitle'];
		$submit_label = ! empty( $settings['submit_label'] ) ? $settings['submit_label'] : 'Search';

		include "inc/hero/hero-{$settings['style']}.php";
	}
}
