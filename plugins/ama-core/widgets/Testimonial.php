<?php
namespace AmaCore\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use WP_Query;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class  Testimonial extends Widget_Base {
    public function get_name() {
        return 'ama_testimonial';
    }

    public function get_title() {
        return esc_html__( 'Ama Testimonial', 'ama-core' );
    }

    public function get_icon() {
        return 'eicon-testimonial-carousel';
    }

    public function get_keywords() {
        return [ 'testimonial', 'carousel', 'review' ];
    }

    public function get_categories() {
        return [ 'ama-elements' ];
    }

    protected function register_controls() {
        //-------------------------------- Choose Style ------------------------------------- //
        $this->start_controls_section(
            'content_sec',
            [
                'label' => esc_html__( 'Testimonial Contents', 'ama-core' ),
            ]
        );

        $testimonial = new \Elementor\Repeater();

        $testimonial->add_control(
            'user_img',
            [
                'label'   => __( 'User Image', 'ama-core' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $testimonial->add_control(
            'user_name',
            [
                'label'       => __( 'Name of the user', 'ama-core' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __( 'John Doe', 'ama-core' ),
            ]
        );

        $testimonial->add_control(
            'user_designation',
            [
                'label'       => __( 'User Designation', 'ama-core' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __( 'e.g.- Marketing Manager', 'ama-core' ),
            ]
        );

        $testimonial->add_control(
            'quote',
            [
                'label'   => __( 'Quote Text', 'ama-core' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'rows'    => 10,
                'default' => __( 'Assertively procrastinate distributed relationships whereas equity invested intellectual capital everything', 'ama-core' ),
            ]
        );

        $this->add_control(
            'testimonial',
            [
                'label'       => __( 'Testimonials', 'ama-core' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $testimonial->get_controls(),
                'title_field' => '{{{ user_name }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings();
        ?>
        <section class="client-testimonial-area">
            <div class="container">
                <div class="client-testimonial-slider" data-rtl="<?php echo esc_attr(ama_rtl()) ?>">
                    <?php
                        $delay = 0.0;
                        foreach ( $settings['testimonial'] as $testimonial ):

                            ?>
                            <div class="client-testimonial-widget wow fadeInUp"
                                 data-wow-delay="<?php echo $delay ?>s">
                                <div class="widget-header">
                                    <?php ama_el_image($testimonial['user_img'],'testimonial_user'); ?>
                                    <div class="client-info">
                                        <h6 class="c-name"><?php echo $testimonial['user_name'] ?></h6>
                                        <span class="c-pos"><?php echo $testimonial['user_designation'] ?></span>
                                    </div>
                                </div>
                                <div class="widget-content">
                                    <p><?php echo $testimonial['quote']; ?></p>
                                </div>
                            </div>
                            <?php
                            $delay += 0.2;
                            $delay > 0.6 && $delay = 0.0;
                        endforeach;
                        unset($delay);
                        ?>
                </div>
            </div>
        </section>

        <script type="text/javascript">

            ;(function ($) {
                "use strict";

                $(document).ready(function () {
                    if ($('.client-testimonial-slider').length) {
                        let dataRtltestimo = $('.client-testimonial-slider').data("rtl");
                        $('.client-testimonial-slider').slick({
                            centerMode: true,
                            autoplay: false,

                            centerPadding: null,
                            slidesToShow: 3,
                            slidesToScroll: 1,
                            autoplaySpeed: 3000,
                            speed: 1000,
                            dots: false,
                            arrows: true,
                            infinite: true,
                            rtl: dataRtltestimo,
                            prevArrow:
                                '<button type="button" class="slick-prev"><i class="arrow_left "></i></button>',
                            nextArrow:
                                '<button type="button" class="slick-next"><i class="arrow_right"></i></button>',
                            responsive: [
                                {
                                    breakpoint: 992,
                                    settings: {
                                        slidesToShow: 2,
                                    },
                                },
                                {
                                    breakpoint: 576,
                                    settings: {
                                        slidesToShow: 1,
                                    },
                                },
                            ],
                        });
                    }
                });

            })(jQuery);

        </script>
        <?php
    }
}