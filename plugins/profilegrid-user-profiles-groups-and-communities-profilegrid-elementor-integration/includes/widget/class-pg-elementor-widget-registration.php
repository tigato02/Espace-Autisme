<?php
/**
 * Elementor oEmbed Widget.
 *
 * Elementor widget that inserts an embbedable content into the page, from any given URL.
 *
 * @since 1.0.0
 */
class Elementor_PG_Widget_Registration extends \Elementor\Widget_Base {

	/**
	 * Get widget name.
	 *
	 * Retrieve oEmbed widget name.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'profilegridelementorregistration';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve oEmbed widget title.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Profilegrid Registration Form', 'profilegrid-elementor-groups-widget' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve oEmbed widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-user-circle-o';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the oEmbed widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'profile-grid' ];
	}

	/**
	 * Register Profilegrid Elementor widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function _register_controls() {
            

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Profilegrid Registration Form', 'profilegrid-elementor-groups-widget' ),
				'tab' 	=> \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
		$dbhandler = new PM_DBhandler;
        $groups = $dbhandler->get_all_result('GROUPS');
        foreach($groups as $group){
            $ids = $group->id;
            $options[$ids] = $group->group_name;
        }

        

		$this->add_control(
			'pg_elementor_multipage',
			[
				'label' 	=> __( 'Multi-Page', 'profilegrid-elementor-groups-widget' ),
				'type' 		=> \Elementor\Controls_Manager::SELECT,
				'default' 	=> 'single',
				'options' 	=> [
					'single'  	=> __( 'No', 'profilegrid-elementor-groups-widget' ),
					'paged' 	=> __( 'Yes', 'profilegrid-elementor-groups-widget' )
				],
                            'dynamic' => [
   				'active' => true,
   			],
			]
		);
		$this->add_control(
			'pg_elementor_user_group',
			[
				'label' => __( 'User Group', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT2,
				'options' => $options,
				'multiple' => false,
				'default'=>'',
                            'dynamic' => [
   				'active' => true,
   			],
			]
		);

		


		$this->end_controls_section();
	}

	/**
	 * Render oEmbed widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function render() {
             //$path =  plugin_dir_url(__FILE__);
             //echo $path;
		$settings 				= $this->get_settings_for_display();
		$gid 					= $settings['pg_elementor_user_group'];
		$type					= $settings['pg_elementor_multipage'];
                echo $gid;
                echo $type;
		echo do_shortcode('[profilegrid_register type="'.$type.'" gid="'.$gid.'"]');
	}

}