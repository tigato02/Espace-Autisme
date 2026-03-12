<?php
/**
 * Elementor oEmbed Widget.
 *
 * Elementor widget that inserts an embbedable content into the page, from any given URL.
 *
 * @since 1.0.0
 */
class Elementor_PG_Widget_Friends extends \Elementor\Widget_Base {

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
		return 'profilegridelementorfriends';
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
		return __( 'Profilegrid Friends Area', 'profilegrid-elementor-groups-widget' );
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
				'label' => __( 'Profilegrid Friends Area', 'profilegrid-elementor-groups-widget' ),
				'tab' 	=> \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);


		

		$this->add_control(
			'pg_elementor_friends_area_message',
			[
                            'label' => esc_html__( '', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::RAW_HTML,
				'raw' => esc_html__( 'show Logged In user Friends area.', 'profilegrid-elementor-groups-widget' ),
				'content_classes' => '',
				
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
                $path =  plugin_dir_url(__FILE__);
		//$settings 				= $this->get_settings_for_display();
		$public 				= new Profile_Magic_Public('profilegrid-user-profiles-groups-and-communities',PROGRID_PLUGIN_VERSION);
		$pmrequests 				= new PM_request;
                $current_user = wp_get_current_user();
                $uid = $current_user->ID;
                $user_info = get_user_by('ID', $uid);
                if(is_object( $user_info )):
                $gids = maybe_unserialize( $pmrequests->profile_magic_get_user_field_value( $uid, 'pm_group' ) );
                $gid         = $pmrequests->pg_filter_users_group_ids( $gids );
                $primary_gid = $pmrequests->pg_get_primary_group_id( $gid );
                echo '<div class="pmagic"><div class="pm-group-view pg-shortcode-content">';
			echo '<input type="hidden" name="pm-uid" id="pm-uid" value="' . esc_attr($uid) . '" />';
			$public->pm_profile_friends_tab_content( '', '', $uid, $gid, $primary_gid );
			echo '</div></div>';
                
                endif;

	}

}