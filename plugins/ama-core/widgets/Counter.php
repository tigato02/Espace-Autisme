<?php

namespace amaCore\Widgets;

use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Class Counter
 * @package amaCore\Widgets
 */
class Counter extends Widget_Base {

	public function get_name() {
		return 'ama_counter';
	}

	public function get_title() {
		return __( 'Counter Fun Facts', 'ama-core' );
	}

	public function get_icon() {
		return 'eicon-counter-circle';
	}

	public function get_categories() {
		return [ 'ama-elements' ];
	}

	public function get_keywords() {
		return [ 'Count', 'Stats', 'fun facts' ];
	}

	public function get_script_depends() {
		return [ 'tweenmax', 'wavify', 'counterup', 'waypoints' ];
	}

	protected function register_controls() {

        $this->start_controls_section(
			'style_sec',
			[
				'label' => esc_html__( 'Hero', 'ama-core' ),
			]
		);

		$this->end_controls_section();

		//----------------------------- Counter Section --------------------------------------//
		$this->start_controls_section(
			'counter_sec',
			[
				'label' => esc_html__( 'Counter', 'ama-core' ),
			]
		);

		$counter1 = new \Elementor\Repeater();

		$counter1->add_control(
			'count_value', [
				'label'       => esc_html__( 'Count Value', 'ama-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => '354',
			]
		);

		$counter1->add_control(
			'count_label', [
				'label'       => esc_html__( 'Count Label', 'ama-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'Global Customer',
			]
		);

		$this->add_control(
			'counter_section', [
				'label'       => esc_html__( 'Counter', 'ama-core' ),
				'type'        => Controls_Manager::REPEATER,
				'title_field' => '{{{ count_value }}}',
				'fields'      => $counter1->get_controls(),
			]
		);

		$counter2 = new \Elementor\Repeater();

		$counter2->add_control(
			'count_value', [
				'label'       => esc_html__( 'Count Value', 'ama-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => '354',
			]
		);

		$counter2->add_control(
			'count_label', [
				'label'       => esc_html__( 'Count Label', 'ama-core' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'Global Customer',
			]
		);

		$counter2->add_control(
			'icon', [
				'label' => esc_html__( 'Icon Image', 'ama-core' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);

		$counter2->add_control(
			'color_count_label', [
				'label'     => esc_html__( 'Count Label Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .counter' => 'color: {{VALUE}};',
				],
			]
		);

		$counter2->add_control(
			'image_shadow_color', [
				'label'     => esc_html__( 'Icon Shadow Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} {{CURRENT_ITEM}} .fanfact-icon img' => 'filter: drop-shadow(0px 20px 40px {{VALUE}});',
				],
			]
		);

		$this->end_controls_section();


		/**
		 * Style Tab
		 * Theme Counter Style
		 */
		/****************************** Theme Counter **************************/
		$this->start_controls_section(
			'theme_counter_sec',
			[
				'label' => esc_html__( 'Counter Style', 'ama-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'sec_padding', [
				'label'      => __( 'Section padding', 'ama-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .doc_fun_fact_area' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .funfact-area'      => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'default'    => [
					'unit' => 'px', // The selected CSS Unit. 'px', '%', 'em',
				],
			]
		);

		$this->add_control(
			'sec_bg_color', [
				'label'     => esc_html__( 'Background Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .doc_fun_fact_area' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'sec_bg_color2', [
				'label'     => esc_html__( 'Background Color 02', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .funfact-area' => 'background-image: linear-gradient(45deg, {{sec_bg_color.VALUE}} 0%, {{VALUE}} 100%);',
				],
			]
		);

		$this->add_control(
			'color_count_value', [
				'label'     => esc_html__( 'Count Text Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .doc_fact_item .counter' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(), [
				'name'     => 'typography_count_value',
				'label'    => esc_html__( 'Count Text Typography', 'ama-core' ),
				'selector' => '{{WRAPPER}} .doc_fact_item .counter',
			]
		);


		$this->add_control(
			'color_count_label', [
				'label'     => esc_html__( 'Count Label Color', 'ama-core' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .doc_fact_item p' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(), [
				'name'     => 'typography_count_label',
				'label'    => esc_html__( 'Count Text Typography', 'ama-core' ),
				'selector' => '{{WRAPPER}} .doc_fact_item p',
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings();
		$counters = $settings['counter_section'];
		?>
        <section class="doc_fun_fact_area">
            <div class="animated-waves">
                <svg width="100%" height="100%" version="1.1" xmlns="http://www.w3.org/2000/svg" class="animated-wave">
                    <title>Wave</title>
                    <defs></defs>
                    <path id="animated-wave-three" d=""/>
                </svg>
                <svg width="100%" height="100%" version="1.1" xmlns="http://www.w3.org/2000/svg" class="animated-wave">
                    <title>Wave</title>
                    <defs></defs>
                    <path id="animated-wave-four" d=""/>
                </svg>
            </div>
            <div class="container">
                <div class="row">
					<?php
					if ( ! empty( $counters ) ) {
						foreach ( $counters as $counter ) {
							?>
                            <div class="col-lg-3 col-md-3 col-sm-6 wow fadeInUp elementor-repeater-item-<?php echo $counter['_id'] ?>">
                                <div class="doc_fact_item">
                                    <div class="counter"><?php echo esc_attr( $counter['count_value'] ) ?></div>
									<?php if ( ! empty( $counter['count_label'] ) ) : ?>
                                        <p><?php echo esc_html( $counter['count_label'] ) ?></p>
									<?php endif; ?>
                                </div>
                            </div>
							<?php
						}
					}
					?>
                </div>
            </div>
        </section>
		<?php
	}
}