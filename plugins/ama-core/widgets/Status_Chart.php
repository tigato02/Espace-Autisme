<?php

namespace AmaCore\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class Status_Chart extends Widget_Base
{
    public function get_name()
    {
        return 'ama_status_chart';
    }

    public function get_title()
    {
        return esc_html__('Status Chart', 'ama-core');
    }

    public function get_icon()
    {
        return 'eicon-gallery-justified';
    }

    public function get_keywords()
    {
        return ['chart', 'pi', 'stat', 'statistics'];
    }

    public function get_categories()
    {
        return ['ama-elements'];
    }

    public function get_script_depends()
    {
        return ['chart', 'ama-main'];
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'contents', [
                'label' => __('Chart Contents', 'ama-core'),
            ]
        );

        //Center Counter
        $this->add_control(
            'center_counter',
            [
                'label' => __('Center counter value', 'ama-core'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'default' => 100,
            ]
        );

        $this->add_control(
            'center_counter_suffix',
            [
                'label' => __('Center counter suffix', 'ama-core'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('%', 'ama-core'),
            ]
        );

        //----------Left Top Counter
        $this->add_control(
            'left_counter_top',
            [
                'label' => __('Left Top Counter value', 'ama-core'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'default' => 75,
                'separator' => 'before'
            ]
        );

        $this->add_control(
            'left_counter_top_suffix',
            [
                'label' => __('Left Top Counter suffix', 'ama-core'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('%', 'ama-core'),
            ]
        );

        $this->add_control(
            'left_counter_top_text',
            [
                'label' => __('Left Top Counter Text', 'ama-core'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('90 Out of 205 issues resolved in last tow months', 'ama-core'),
            ]
        );

        //--------Left Bottom Counter
        $this->add_control(
            'left_counter_bottom',
            [
                'label' => __('Left Bottom Counter value', 'ama-core'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'default' => 75,
                'separator' => 'before'
            ]
        );

        $this->add_control(
            'left_counter_bottom_suffix',
            [
                'label' => __('Left Bottom Counter suffix', 'ama-core'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('%', 'ama-core'),
            ]
        );

        $this->add_control(
            'left_counter_bottom_text',
            [
                'label' => __('Left Counter Text', 'ama-core'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __(' 20 Out of 205 issues haven\'t got a reply', 'ama-core'),
            ]
        );

        //---------Right Counter Top
        $this->add_control(
            'right_counter_top',
            [
                'label' => __('Right counter top value', 'ama-core'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'default' => 22,
                'separator' => 'before'
            ]
        );

        $this->add_control(
            'right_counter_top_suffix',
            [
                'label' => __('Right counter top suffix', 'ama-core'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('%', 'ama-core'),
            ]
        );

        $this->add_control(
            'right_counter_top_text',
            [
                'label' => __('Right Counter Bottom', 'ama-core'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('35 out of 205 issues unanswered', 'ama-core'),
            ]
        );

        //----------Right Counter Bottom
        $this->add_control(
            'right_counter_bottom',
            [
                'label' => __('Right counter bottom value', 'ama-core'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'default' => 35,
                'separator' => 'before'
            ]
        );

        $this->add_control(
            'right_counter_bottom_suffix',
            [
                'label' => __('Right counter bottom suffix', 'ama-core'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('%', 'ama-core'),
            ]
        );

        $this->add_control(
            'right_counter_bottom_text',
            [
                'label' => __('Right Counter Bottom', 'ama-core'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __('We are working on 42 out of 205 issues'),
            ]
        );

        $this->end_controls_section();

        //--------- Style tab
        $this->start_controls_section(
            'style_content_sec', [
                'label' => esc_html__('Counter Center Style', 'ama-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'center_counter_text',
                'label' => esc_html__('Center Counter Typography', 'ama-core'),
                'selector' => '{{WRAPPER}} .total-count .counter',
            ]
        );

        $this->add_control(
            'center_counter_color',
            [
                'label' => __('Center Counter Color', 'ama-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .total-count span' => 'color: {{VALUE}}',
                ],
                'default' => '#a262f8'
            ]
        );

        $this->end_controls_section();

        //-----Left Top Counter Style
        $this->start_controls_section(
            'left_counter_top_style', [
                'label' => esc_html__('Left Top Counter Style', 'ama-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'left_counter_top',
                'label' => esc_html__('Value Typography', 'ama-core'),
                'selector' => '{{WRAPPER}} .color-one .counterup',
            ]
        );

        $this->add_control(
            'left_counter_top_color',
            [
                'label' => __('Value Color', 'ama-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .color-one .counterup span' => 'color: {{VALUE}}',
                ],
                'default' => '#42dabf',
                'separator' => 'after'
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'left_counter_top_text',
                'label' => esc_html__('Description Typography', 'ama-core'),
                'selector' => '{{WRAPPER}} .color-one .counterup',
            ]
        );

        $this->add_control(
            'left_counter_top_text_color',
            [
                'label' => __('Description color', 'ama-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .color-one p' => 'color: {{VALUE}}',
                ],
                'default' => '#6b707f'
            ]
        );

        $this->end_controls_section();

        //-----Left Bottom Counter Style
        $this->start_controls_section(
            'left_counter_bottom_style', [
                'label' => esc_html__('Left Bottom Counter Style', 'ama-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'left_counter_bottom',
                'label' => esc_html__('Value Typography', 'ama-core'),
                'selector' => '{{WRAPPER}} .color-three .counterup',
            ]
        );

        $this->add_control(
            'left_counter_bottom_color',
            [
                'label' => __('Value Color', 'ama-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .color-three .counterup span' => 'color: {{VALUE}}',
                ],
                'default' => '#35bae9',
                'separator' => 'after'
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'left_counter_bottom_text',
                'label' => esc_html__('Description Typography', 'ama-core'),
                'selector' => '{{WRAPPER}} .color-three p',
                'default' => '#6b707f'
            ]
        );

        $this->add_control(
            'left_counter_bottom_text_color',
            [
                'label' => __('Description Color', 'ama-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .color-three p' => 'color: {{VALUE}}',
                ],
                'default' => '#6b707f'
            ]
        );

        $this->end_controls_section();

        //-----Right Counter Top Style
        $this->start_controls_section(
            'right_counter_top_style', [
                'label' => esc_html__('Right Counter Top Style', 'ama-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'right_counter_top',
                'label' => esc_html__('Value Typography', 'ama-core'),
                'selector' => '{{WRAPPER}} .color-two .counterup',
            ]
        );

        $this->add_control(
            'right_counter_top_color',
            [
                'label' => __('Value Color', 'ama-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .color-two .counterup span' => 'color: {{VALUE}}',
                ],
                'default' => '#42dabf',
                'separator' => 'after'
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'right_counter_top_text',
                'label' => esc_html__('Description Typography', 'ama-core'),
                'selector' => '{{WRAPPER}} .color-two p',
                'default' => '#6b707f'
            ]
        );

        $this->add_control(
            'right_counter_top_text_color',
            [
                'label' => __('Description Color', 'ama-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .color-two p' => 'color: {{VALUE}}',
                ],
                'default' => '#6b707f'
            ]
        );

        $this->end_controls_section();

        //-----Right Counter Bottom Style
        $this->start_controls_section(
            'right_counter_bottom_style', [
                'label' => esc_html__('Right Counter Bottom Style', 'ama-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'right_counter_bottom',
                'label' => esc_html__('Value Typography', 'ama-core'),
                'selector' => '{{WRAPPER}} .color-four .counterup',
            ]
        );

        $this->add_control(
            'right_counter_bottom_color',
            [
                'label' => __('Value Color', 'ama-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .color-four .counterup span' => 'color: {{VALUE}}',
                ],
                'default' => '#fcc103',
                'separator' => 'after'
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'right_counter_bottom_text',
                'label' => esc_html__('Description Typography', 'ama-core'),
                'selector' => '{{WRAPPER}} .color-four p',
                'default' => '#6b707f'
            ]
        );

        $this->add_control(
            'right_counter_bottom_text_color',
            [
                'label' => __('Description Color', 'ama-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .color-four p' => 'color: {{VALUE}}',
                ],
                'default' => '#6b707f'
            ]
        );

        $this->end_controls_section();


    }

    protected function render()
    {
        $settings = $this->get_settings();
        $center_counter = !empty($settings['center_counter']) ? $settings['center_counter'] : '';
        ?>
        <section class="status-chart">
            <div class="container">
                <div class="chart-wrapper">
                    <ul class="chart-info">
                        <li class="info-left-top color-one">
                            <div class="counterup">
                                <?php if(!empty($settings['left_counter_top'])): ?>
                                    <span class="counter"> <?php echo $settings['left_counter_top']; ?> </span>
                                    <span> <?php echo $settings['left_counter_top_suffix'] ?> </span>
                                <?php endif; ?>
                            </div>
                            <div class="border-image">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                     width="370" height="61" viewBox="0 0 370 61">
                                    <path fill-rule="evenodd" fill="rgb(66, 218, 191)"
                                          d="M319.500,1.423 L370.005,60.139 L369.200,60.721 L318.689,2.000 L-0.000,2.000 L-0.000,1.000 L318.497,1.000 L318.891,0.715 L319.136,1.000 L319.500,1.000 L319.500,1.423 Z"/>
                                </svg>
                            </div>
                            <p>
                                <?php echo $settings['left_counter_top_text'] ?>
                            </p>
                        </li>
                        <li class="info-right-top color-two">
                            <div class="counterup">
                                 <?php if(!empty($settings['right_counter_top'])): ?>
                                    <span class="counter"> <?php echo $settings['right_counter_top']; ?> </span>
                                    <span> <?php echo $settings['right_counter_top_suffix']; ?> </span>
                                 <?php endif;?>
                            </div>
                            <div class="border-image">
                                <!-- <img src="img/home_support/brt.png" alt="chart"> -->
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                     width="330px" height="60px">
                                    <path fill-rule="evenodd" fill="rgb(249, 50, 122)"
                                          d="M330.000,1.281 L51.455,1.281 L0.802,60.002 L-0.005,59.421 L50.656,0.689 L50.656,0.281 L51.008,0.281 L51.253,-0.003 L51.648,0.281 L330.000,0.281 L330.000,1.281 Z"/>
                                </svg>
                            </div>
                            <p>
                                <?php echo $settings['right_counter_top_text']; ?>
                            </p>
                        </li>
                        <li class="info-left-bottom color-three">
                            <div class="counterup">
                                <?php if(!empty($settings['left_counter_bottom'])): ?>
                                    <span class="counter"> <?php echo $settings['left_counter_bottom']; ?> </span>
                                    <span> <?php echo $settings['left_counter_bottom_suffix']; ?> </span>
                                <?php endif;?>
                            </div>
                            <div class="border-image">
                                <!-- <img src="img/home_support/blb.png" alt="chart"> -->
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                     width="350px" height="60px">
                                    <path fill-rule="evenodd" fill="rgb(53, 186, 233)"
                                          d="M350.005,0.578 L299.344,59.310 L299.344,59.718 L298.992,59.718 L298.747,60.002 L298.353,59.718 L-0.000,59.718 L-0.000,58.719 L298.544,58.719 L349.198,-0.003 L350.005,0.578 Z"/>
                                </svg>
                            </div>
                            <p>
                                <?php echo $settings['left_counter_bottom_text']; ?>
                            </p>
                        </li>
                        <li class="info-right-bottom color-four">
                            <div class="counterup">
                                <?php if(!empty($settings['right_counter_bottom'])): ?>
                                    <span class="counter"> <?php echo $settings['right_counter_bottom']; ?> </span>
                                    <span> <?php echo $settings['right_counter_bottom_suffix']; ?> </span>
                                <?php endif; ?>
                            </div>
                            <div class="border-image">
                                <!-- <img src="img/home_support/brb.png" alt="chart"> -->
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                     width="390px" height="60px">
                                    <path fill-rule="evenodd" fill="rgb(252, 193, 3)"
                                          d="M390.000,59.719 L51.647,59.719 L51.253,60.002 L51.008,59.719 L50.656,59.719 L50.656,59.310 L-0.005,0.579 L0.802,-0.004 L51.456,58.719 L390.000,58.719 L390.000,59.719 Z"/>
                                </svg>
                            </div>
                            <p>
                                <?php echo $settings['right_counter_bottom_text']; ?>
                            </p>
                        </li>
                    </ul>

                    <div class="canvas">
                        <canvas id="cirle-chart"></canvas>
                    </div>
                    <!-- /.canvas -->

                    <div class="full-amount">
                        <?php if(!empty($settings['center_counter'])): ?>
                            <h3 class="total-count">
                                <span class="counter"> <?php echo $settings['center_counter']; ?></span>
                                <span><?php echo $settings['center_counter_suffix'] ?></span>
                            </h3>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- /.chart-wrapper -->
            </div>
            <!-- /.container -->
        </section>

        <?php
    }
}