<?php
/**
 * Elementor oEmbed Widget.
 *
 * Elementor widget that inserts an embbedable content into the page, from any given URL.
 *
 * @since 1.0.0
 */
class Elementor_PG_Widget_CoverImage extends \Elementor\Widget_Base {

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
		return 'profilegridelementorcoverimage';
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
		return __( 'Profilegrid Cover Image', 'profilegrid-elementor-groups-widget' );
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
				'label' => __( 'Profilegrid Cover Image', 'profilegrid-elementor-groups-widget' ),
				'tab' 	=> \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
		$dbhandler = new PM_DBhandler;
        $groups = $dbhandler->get_all_result('GROUPS');
        foreach($groups as $group){
            $ids = $group->id;
            $options[$ids] = $group->group_name;
        }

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
		$uid 			= $settings['pg_elementor_users_widget_list'];
                if($uid != $current_user->ID){ $id = 'id="pm-show-cover-image"';}else{$id="";}
              $user_info = get_user_by('ID', $uid);
              if(isset($user_info) && !empty($user_info))
              {
                echo "<div class='pm-cover-image pm-dbfl' $id>"; 
           
                echo wp_kses_post($pmrequests->profile_magic_get_cover_image($user_info->ID,'pm-cover-image'));
                 if($uid == $current_user->ID && $dbhandler->get_global_option_value('pm_show_change_profile_cover_image_option','1')=='1'):
                    echo' <div class="pm-bg-dk pg-profile-change-img dbfl" id="pm-coverimage-mask">';
                          echo '<div id="pm-change-cover-image" class="pg-item-image-change">';
                               echo '<i class="fa fa-camera-retro" aria-hidden="true"></i>';
                              echo  esc_html__('Update Cover Image','profilegrid-user-profiles-groups-and-communities');
                          echo' </div>
                       </div>';
                endif;
                echo'</div>';
              }
    if($uid == $current_user->ID && $dbhandler->get_global_option_value('pm_show_change_profile_cover_image_option','1')=='1'):
        ?>
<div class="pm-popup-mask"></div>
  <div id="pm-change-cover-image-dialog">
    <div class="pm-popup-container pm-update-image-container pm-radius5">
      <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
        <?php esc_html_e('Change Cover Image','profilegrid-user-profiles-groups-and-communities');?>
          <div class="pm-popup-close pm-difr">
              <img src="<?php echo esc_url($path.'images/popup-close.png');?>" height="24px" width="24px">
          </div>
      </div>
      <div class="pm-popup-image pm-dbfl pm-pad10 pm-bg"> 
          <?php echo wp_get_attachment_image($pmrequests->profile_magic_get_user_field_value($user_info->ID,'pm_cover_image'),array(85,85),true,array('class'=>'pm-cover-image','id'=>'cover-edit-img'));?>
        <div class="pm-popup-action pm-dbfl pm-pad10">
          <a type="button" class="btn btn-primary" id="change-cover-pic"><?php esc_html_e('Change Cover Image','profilegrid-user-profiles-groups-and-communities');?></a>
	  <div id="changeCoverPic" class="" style="display:none">
            <form id="cropcoverimage" method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url( 'admin-ajax.php' ));?>">
	    <label><?php esc_html_e('Upload Your Cover Image','profilegrid-user-profiles-groups-and-communities');?></label>
            <input type="file" name="coverimg" id="coverimg"  />
            <input type="hidden" name="action" value="pm_upload_cover_image" id="action" />
            <input type="hidden" name="cover_status" value="" id="cover_status" />
            <input type="hidden" name="cover_filepath" id="cover_filepath" value="<?php echo esc_url($path);?>" />
            <input type="hidden" name="user_id" id="user_id" value="<?php echo esc_attr($user_info->ID); ?>" />
            <input type="hidden" id="cx" name="cx" />
            <input type="hidden" id="cy" name="cy" />
            <input type="hidden" id="cw" name="cw" />
            <input type="hidden" id="ch" name="ch" />
            <input type="hidden" id="cover_minwidth" name="cover_minwidth" value="" />
           
            <div id="preview-cover-image"></div>
	    <div id="thumbs" style="padding:5px; width:600px"></div>	
            </form>
            <div class="modal-footer">
                <button type="button" id="btn-cover-cancel" class="btn btn-default"><?php esc_html_e('Cancel','profilegrid-user-profiles-groups-and-communities');?></button>
                <button type="button" id="btn-cover-crop" class="btn btn-primary"><?php esc_html_e('Crop & Save','profilegrid-user-profiles-groups-and-communities');?></button>
            </div>
          </div>
            
            
          <form method="post" action="" enctype="multipart/form-data" onsubmit="return pg_prevent_double_click(this);">     
            <input type="hidden" name="user_id" value="<?php echo esc_attr($user_info->ID); ?>" />
            <input type="hidden" name="user_meta" value="<?php echo esc_attr('pm_cover_image'); ?>" />
            <input type="submit" value="<?php esc_attr_e('Remove','profilegrid-user-profiles-groups-and-communities');?>" name="remove_image" id="pg_remove_cover_image_btn" />
          </form>
        </div>
        <p class="pm-popup-info pm-dbfl pm-pad10">
          <?php echo wp_kses_post('For best visibility choose a landscape aspect ratio image with size of <span id="pm-cover-image-width">1200</span> x 300 pixels','profilegrid-user-profiles-groups-and-communities');?>
        </p>
      </div>
    </div>
  </div>
        <?php
    endif;

	}

}