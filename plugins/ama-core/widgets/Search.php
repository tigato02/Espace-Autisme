<?php

namespace AmaCore\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use function Sodium\add;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Search extends Widget_Base {
	public function get_name() {
		return 'ama_search';
	}

	public function get_title() {
		return esc_html__( 'Ama Search', 'ama-core' );
	}

	public function get_icon() {
		return 'eicon-search';
	}

	public function get_style_depends() {
		return [ 'ama-core-style' ];
	}

	public function get_categories() {
		return [ 'ama-elements' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'search_form_sec', [
				'label' => esc_html__( 'Form', 'ama-core' ),
			]
		);

		$this->add_control(
			'placeholder', [
				'label'       => esc_html__( 'Placeholder', 'ama-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'Search for Topics....',
				'separator'   => 'before'
			]
		);

		$this->add_control(
			'submit_btn_icon',
			[
				'label'   => esc_html__( 'Submit Button Icon', 'ama-core' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [
					'value'   => 'icon_search',
					'library' => 'fa-solid',
				],
			]
		);

		$this->add_control(
			'is_keywords', [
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
					'is_keywords' => 'yes'
				]
			]
		);

		$keywords = new \Elementor\Repeater();

		$keywords->add_control(
			'title', [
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
					'is_keywords' => 'yes'
				]
			]
		);

		$this->end_controls_section();

		/**
		 * Style Keywords
		 * Global
		 */
		$this->start_controls_section(
			'style_form', [
				'label' => esc_html__( 'Form', 'ama-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'border-radius', [
				'label'      => esc_html__( 'Border Radius', 'ama-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .search-box input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'input_padding',
			[
				'label'      => __( 'Input Padding', 'ama-core' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .ama-search-widget input[type="search"]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'placeholder_heading',
			[
				'label'     => esc_html__( 'Placeholder', 'ama-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before'
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(), [
				'name'     => 'typography_placeholder',
				'selector' => '{{WRAPPER}} ::placeholder ',
			]
		);

		$this->add_control(
			'placeholder_color',
			[
				'label'     => esc_html__( 'Color', 'ama-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} ::placeholder' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'icon_heading', [
				'label'     => esc_html__( 'Icon', 'ama-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before'
			]
		);

		$this->add_control(
			'color_icon', [
				'label'     => esc_html__( 'Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .search-box i' => 'color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_control(
			'search_bg',
			[
				'label'     => esc_html__( 'Background', 'ama-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .search-box i' => 'background: {{VALUE}}',
				],
			]
		);

//		$this->add_control(
//			'icon_position',
//			[
//				'label' => esc_html__(   'Icon Position', 'ama-core' ),
//				'type' => \Elementor\Controls_Manager::CHOOSE,
//				'default' => 'left',
//				'options' => [
//					'left' => [
//						'title' => esc_html__( 'Left', 'ama-core' ),
//						'icon' => 'eicon-text-align-left',
//					],
//                    'right' => [
//						'title' => esc_html__( 'right', 'ama-core' ),
//						'icon' => 'eicon-text-align-right',
//					],
//				],
//				'toggle' => true,
//				'selectors' => [
//					'{{WRAPPER}} .search_icon' => 'position: absolute; {{VALUE}}: 0;',
//				],
//			]
//		);


		$this->end_controls_section();

		$this->start_controls_section(
			'style_keywords', [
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
				],
			]
		);

		$this->add_control(
			'keywords_heading', [
				'label'     => esc_html__( 'Keywords', 'ama-core' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'keyword_typography',
				'selector' => '{{WRAPPER}} .header_search_keyword ul li a',
			]
		);

		$this->add_control(
			'color_keywords', [
				'label'     => esc_html__( ' Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .header_search_keyword ul li a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'color_keywords_bg', [
				'label'     => esc_html__( 'Background Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .header_search_keyword ul li a' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'keywords_align',
			[
				'label'     => esc_html__( 'Position', 'ama-core' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'ama-core' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'ama-core' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'ama-core' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'   => 'center',
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .header_search_keyword ' => 'justify-content: {{VALUE}};',
				],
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
		$settings  = $this->get_settings();
		$title_tag = ! empty( $settings['title_tag'] ) ? $settings['title_tag'] : 'h2';

		?>
        <div class="focus_overlay"></div>
        <form action="<?php echo esc_url( home_url( '/' ) ) ?>" class="ama-search-widget mx-auto">
            <div class="form-group">
                <div class="search-box">
                    <span class="search_icon"><?php \Elementor\Icons_Manager::render_icon( $settings['submit_btn_icon'],
							[ 'aria-hidden' => 'true' ] ); ?></span>
                    <!--                    <i class="icon_search"></i>-->
                    <input type='search' id="searchInput" autocomplete="off" name="s" placeholder="<?php echo esc_attr( $settings['placeholder'] ) ?>">

                    <!-- Ajax Search Loading Spinner -->
					<?php include( 'inc/hero/search-spinner.php' ); ?>

                    <!-- WPML Language Code -->
					<?php if ( defined( 'ICL_LANGUAGE_CODE' ) ) : ?>
                        <input type="hidden" name="lang" value="<?php echo( ICL_LANGUAGE_CODE ); ?>"/>
					<?php endif; ?>
                </div>
            </div>

			<?php include 'inc/hero/ajax-search-results.php'; ?>
            <div class="ama-search-keyword-wrapper">
				<?php include 'inc/hero/keywords.php' ?>
            </div>
        </form>

		<?php
	}
}