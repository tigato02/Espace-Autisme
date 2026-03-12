<?php
/**
 * Elementor oEmbed Widget.
 *
 * Elementor widget that inserts an embbedable content into the page, from any given URL.
 *
 * @since 1.0.0
 */
class Elementor_PG_Widget_ProfileImage extends \Elementor\Widget_Base {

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
		return 'profilegridelementorprofileimage';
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
		return __( 'Profilegrid Profile Image', 'profilegrid-elementor-groups-widget' );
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
				'label' => __( 'Profilegrid Profile Image', 'profilegrid-elementor-groups-widget' ),
				'tab' 	=> \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

        $args = array('orderby' => 'display_name');
		$wp_user_query = new WP_User_Query($args);
		$users = $wp_user_query->get_results();
		$usersList = array();
        foreach ($users as $user) {
        	$usersList[$user->ID] = $user->display_name; 
        }

		

		$this->add_control(
			'pg_elementor_users_widget_list',
			[
				'label' => __( 'Select the Users', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT2,
				'options' => $usersList,
				'multiple' => false,
                    		'description' => esc_html__( 'Leave it blank if you want to show current logged users data.', 'plugin-name' ),

				'default'=>'',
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
		$settings 				= $this->get_settings_for_display();
		$dbhandler 				= new PM_DBhandler;
		$pmrequests 				= new PM_request;
                $current_user = wp_get_current_user();
		//$limit					= $settings['pg_elementor_user_count'];
		$uid = $settings['pg_elementor_users_widget_list'];
                if(!isset($uid) || empty($uid))
                {
                    $uid = $current_user->ID;
                }
                $user_info = get_user_by('ID', $uid);
           echo '<div class="pm-profile-title-header pm-dbfl">';
          echo wp_kses_post($pmrequests->pm_show_profile_image_profile_page($uid, $current_user->ID, $user_info));
          
    echo'</div>';
    
    if($uid == $current_user->ID):
        ?>
<div class="pm-popup-mask"></div>
    <div id="pm-change-image-dialog">
    <div class="pm-popup-container pm-update-image-container pm-radius5">
      <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
          <i class="fa fa-camera-retro" aria-hidden="true"></i>
        <?php esc_html_e('Change Profile Image','profilegrid-user-profiles-groups-and-communities');?>
          <div class="pm-popup-close pm-difr">
              <img src="<?php echo esc_url($path.'images/popup-close.png');?>" height="24px" width="24px">
          </div>
      </div>
      <div class="pm-popup-image pm-dbfl pm-bg pm-pad10"> 
          <?php echo get_avatar($user_info->user_email,150,'',false,array('class'=>'pm-user','id'=>'avatar-edit-img','force_display'=>true));?>
        <div class="pm-popup-action">
          <a type="button" class="btn btn-primary" id="change-pic"><?php esc_html_e('Change Image','profilegrid-user-profiles-groups-and-communities');?></a>
	  <div id="changePic" class="" style="display:none">
            <form id="cropimage" method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url( 'admin-ajax.php' ));?>">
                <div class="pm-dbfl">
	           <label><?php esc_html_e('Upload your image','profilegrid-user-profiles-groups-and-communities');?></label>
                <input type="file" name="photoimg" id="photoimg" />
                    </div>
            <input type="hidden" name="action" value="pm_upload_image" id="action" />
            <input type="hidden" name="status" value="" id="status" />
            <input type="hidden" name="filepath" id="filepath" value="<?php echo esc_url($path);?>" />
            <input type="hidden" name="user_id" id="user_id" value="<?php echo esc_attr($user_info->ID); ?>" />
            <input type="hidden" name="user_meta" id="user_meta" value="<?php echo esc_attr('pm_user_avatar'); ?>" />
            <input type="hidden" id="x" name="x" />
            <input type="hidden" id="y" name="y" />
            <input type="hidden" id="w" name="w" />
            <input type="hidden" id="h" name="h" />
            <div id="preview-avatar-profile"></div>
	    <div id="thumbs" style="padding:5px; width:600px"></div>	
            </form>
            <div class="modal-footer">
                <button type="button" id="btn-cancel" class="btn btn-default"><?php esc_html_e('Cancel','profilegrid-user-profiles-groups-and-communities');?></button>
                <button type="button" id="btn-crop" class="btn btn-primary"><?php esc_html_e('Crop & Save','profilegrid-user-profiles-groups-and-communities');?></button>
            </div>
          </div>
          <form method="post" action="" enctype="multipart/form-data" onsubmit="return pg_prevent_double_click(this);">
            <input type="hidden" name="user_id" value="<?php echo esc_attr($user_info->ID); ?>" />
            <input type="hidden" name="user_meta" value="<?php echo esc_attr('pm_user_avatar'); ?>" />
            <input type="submit" value="<?php esc_attr_e('Remove','profilegrid-user-profiles-groups-and-communities');?>" name="remove_image" id="pg_remove_profile_image_btn" />
          </form>
        </div>
        <p class="pm-popup-info pm-dbfl pm-pad10">
          <?php esc_html_e('For best visibility choose square image with minimum size of 200 x 200 pixels','profilegrid-user-profiles-groups-and-communities');?>
        </p>
      </div>
    </div>
  </div>
        <?php
    endif;
	}

}