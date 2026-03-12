<?php
namespace AmaCore\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Titlebar extends Widget_Base {
	public function get_name() {
		return 'ama_titlebar';
	}

	public function get_title() {
		return esc_html__( 'Ama Titlebar', 'ama-core' );
	}

	public function get_icon() {
		return 'eicon-header';
	}

	public function get_keywords() {
		return [ 'titlebar', 'banner', 'searchbar', 'page title', 'page heading' ];
	}

	public function get_categories() {
		return [ 'ama-elements' ];
	}

	protected function register_controls() {

		//--------- Choose Style -------- //
		$this->start_controls_section(
			'style_sec', [
				'label' => esc_html__( 'Choose Style', 'ama-core' ),
			]
		);

		$this->add_control(
			'style',
			[
				'label'   => esc_html__( 'Title Bar Style', 'ama-core' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'1' => esc_html__( 'Bar With Title', 'ama-core' ),
					'2' => esc_html__( 'Bar With Search Form', 'ama-core' ),
				],
				'default' => '2',
			]
		);

		$this->add_control(
		    'show_shapes',
		    [
		        'label' => esc_html__( 'Show ornamental shapes', 'ama-core' ),
		        'type' => \Elementor\Controls_Manager::SWITCHER,
		        'label_on' => esc_html__( 'Show', 'ama-core' ),
		        'label_off' => esc_html__( 'Hide', 'ama-core' ),
		        'return_value' => 'yes',
		        'default' => 'yes',
		    ]
		);

		$this->end_controls_section();

		// Title bar Content
		$this->start_controls_section(
			'title_content',
			[
				'label' => esc_html__( 'Title Text Content', 'ama-core' ),
				'condition' => [
					'style' => '1'
				]
			]
		);

		$this->add_control(
		    'title',
		    [
		        'label' => esc_html__( 'Page Title', 'ama-core' ),
		        'type' => \Elementor\Controls_Manager::TEXT,
		        'default' => get_the_title(),
		    ]
		);

		$this->end_controls_section();
		
		$this->start_controls_section(
		    'search-content', [
		        'label' => esc_html__( 'Search content', 'ama-core' ),
		        'tab'   => Controls_Manager::TAB_STYLE,
		    ]
		 ); 
		 
		$this->add_control(
		    'search-placeholder',
		    [
		        'label' => esc_html__( 'Search box Placeholder', 'ama-core' ),
		        'type' => \Elementor\Controls_Manager::TEXT,
		        'default' => esc_html__( 'Type your keyword...', 'ama-core' ),
		    ]
		);

		 $this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings();
		$snbr_shapes = $settings['show_shapes'];
		$placeholder = $settings['search-placeholder'];

		include( "inc/titlebar/titlebar-{$settings['style']}.php" );
	}
}