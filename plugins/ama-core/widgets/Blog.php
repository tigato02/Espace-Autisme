<?php
namespace AmaCore\Widgets;

use Elementor\Controls_Manager;
	use Elementor\Widget_Base;
	use WP_Query;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Blog extends Widget_Base {
	public function get_name() {
		return 'ama_blog';
	}

	public function get_title() {
		return esc_html__( 'Ama Blog', 'ama-core' );
	}

	public function get_icon() {
		return 'eicon-posts-carousel';
	}

	public function get_keywords() {
		return [ 'blog', 'post', 'carousel' ];
	}

	public function get_categories() {
		return [ 'ama-elements' ];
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
				'label'   => esc_html__( 'Style', 'ama-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'1' => esc_html__( 'Blog One', 'ama-core' ),
					'2' => esc_html__( 'Blog Two', 'ama-core' ),
				],
				'default' => '1',
			]
		);

		$this->add_control(
			'blog_pagination',
			[
				'label'        => esc_html__( 'Show Pagination', 'ama-core' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'ama-core' ),
				'label_off'    => esc_html__( 'Hide', 'ama-core' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => [
					'style' => '2',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'content_sec',
			[
				'label' => esc_html__( 'Blog Filter', 'ama-core' ),
			]
		);

		$this->add_control(
			'ppp',
			[
				'label'       => esc_html__( 'Show Blogs', 'ama-core' ),
				'description' => esc_html__( 'Show the number of blogs count. Default is 9 forums in a row.', 'ama-core' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 9,
			]
		);

		$this->add_control(
			'blog_columns',
			[
				'label'     => esc_html__( 'Blog Columns', 'ama-core' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'multiple'  => true,
				'options'   => [
					'6' => esc_html__( 'Two Columns', 'ama-core' ),
					'4' => esc_html__( 'Three Columns', 'ama-core' ),
				],
				'default'   => '4',
				'condition' => [
					'style' => '2',
				],
			]
		);

		$this->add_control(
			'order',
			[
				'label'   => esc_html__( 'Order', 'ama-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'ASC'  => 'ASC',
					'DESC' => 'DESC',
				],
				'default' => 'ASC',
			]
		);

		$this->add_control(
			'orderby',
			[
				'label'   => esc_html__( 'Order By', 'ama-core' ),
				'type'    => Controls_Manager::SELECT2,
				'options' => ama_order_by(),
				'default' => 'date',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'blog_styling',
			[
				'label' => esc_html__( 'Blog Style', 'ama-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'item_margin',
			[
				'label'      => esc_html__( 'Item to item margin', 'ama-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .forum-blog-area .col-lg-4' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .forum-blog-area .col-lg-6' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		 $this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings();

		$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
		$posts = new WP_Query(
			[
				'post_type'           => 'post',
				'posts_per_page'      => $settings['ppp'],
				'order'               => $settings['order'],
				'orderby'             => $settings['orderby'],
				'ignore_sticky_posts' => true,
				'paged'               => $paged,
			]
		);

		include "inc/blog/blog-{$settings['style']}.php";
	}
}
