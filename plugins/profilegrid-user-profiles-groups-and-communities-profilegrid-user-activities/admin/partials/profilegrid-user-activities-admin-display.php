<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$path =  plugin_dir_url(__FILE__);
$identifier = 'SETTINGS';
if(filter_input(INPUT_POST,'submit_settings'))
{
	$retrieved_nonce = filter_input(INPUT_POST,'_wpnonce');
	if (!wp_verify_nonce($retrieved_nonce, 'save_user_activities_settings' ) ) die( 'Failed security check' );
	$exclude = array("_wpnonce","_wp_http_referer","submit_settings");
	  if(!isset($_POST['pm_enable_registration_activities'])) $_POST['pm_enable_registration_activities'] = 0;
          if(!isset($_POST['pm_enable_blog_post_published_activities'])) $_POST['pm_enable_blog_post_published_activities'] = 0;
          if(!isset($_POST['pm_enable_group_icon_change_activities'])) $_POST['pm_enable_group_icon_change_activities'] = 0;
          if(!isset($_POST['pm_enable_group_name_change_activities'])) $_POST['pm_enable_group_name_change_activities'] = 0;
          if(!isset($_POST['pm_enable_user_left_activities'])) $_POST['pm_enable_user_left_activities'] = 0;
          if(!isset($_POST['pm_enable_registration_full_activities'])) $_POST['pm_enable_registration_full_activities'] = 0;
          if(!isset($_POST['pm_enable_group_create_activities'])) $_POST['pm_enable_group_create_activities'] = 0;
          if(!isset($_POST['pm_enable_new_group_manager_activities'])) $_POST['pm_enable_new_group_manager_activities'] = 0;
          if(!isset($_POST['pm_enable_remove_group_manager_activities'])) $_POST['pm_enable_remove_group_manager_activities'] = 0;
          if(!isset($_POST['pm_enable_group_members_reach_activities'])) $_POST['pm_enable_group_members_reach_activities'] = 0;
          
          // Group wall activities 
           if(!isset($_POST['pm_enable_wall_post_created_activities'])) $_POST['pm_enable_wall_post_created_activities'] = 0;
           if(!isset($_POST['pm_enable_comment_on_wall_post_activities'])) $_POST['pm_enable_comment_on_wall_post_activities'] = 0;
         // Group Photo
           if(!isset($_POST['pm_enable_group_photo_upload_activities'])) $_POST['pm_enable_group_photo_upload_activities'] = 0;
          if(!isset($_POST['pm_enable_group_album_create_activities'])) $_POST['pm_enable_group_album_create_activities'] = 0;
           if(!isset($_POST['pm_enable_group_photo_comment_activities'])) $_POST['pm_enable_group_photo_comment_activities'] = 0;
         // bbPress
           if(!isset($_POST['pm_enable_create_bbpress_topic_activities'])) $_POST['pm_enable_create_bbpress_topic_activities'] = 0;
          if(!isset($_POST['pm_enable_reply_bbpress_topic_activities'])) $_POST['pm_enable_reply_bbpress_topic_activities'] = 0;
         //Mycred
          if(!isset($_POST['pm_enable_user_award_points_activities'])) $_POST['pm_enable_user_award_points_activities'] = 0;
          // Profile labels
           if(!isset($_POST['pm_enable_assign_profile_label_activities'])) $_POST['pm_enable_assign_profile_label_activities'] = 0;
          // Profile Status
           if(!isset($_POST['pm_enable_upload_image_status_activities'])) $_POST['pm_enable_upload_image_status_activities'] = 0;
           if(!isset($_POST['pm_enable_add_text_status_activities'])) $_POST['pm_enable_add_text_status_activities'] = 0;
          // user photo
           if(!isset($_POST['pm_enable_upload_user_photo_activities'])) $_POST['pm_enable_upload_user_photo_activities'] = 0;
           if(!isset($_POST['pm_enable_create_user_album_activities'])) $_POST['pm_enable_create_user_album_activities'] = 0;
              
        
             
          
        
    $post = $pmrequests->sanitize_request($_POST,$identifier,$exclude);
	if($post!=false)
	{
		foreach($post as $key=>$value)
		{
			$dbhandler->update_global_option_value($key,$value);
		}
	}
	
	wp_redirect('admin.php?page=pm_settings');exit;
}
?>

<div class="uimagic">
  <form name="pm_user_activities_settings" id="pm_user_activities_settings" method="post">
    <!-----Dialogue Box Starts----->
    <div class="content">
      <div class="uimheader">
        <?php _e( 'User Activities Settings','profilegrid-user-activities' ); ?>
      </div>
     
      <div class="uimsubheader">
        <?php
		//Show subheadings or message or notice
		?>
      </div>
    
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display New Registrations','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_registration_activities" id="pm_enable_registration_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_registration_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_registration_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display newly registered users. (eg.: John Doe joined the Group.)",'profilegrid-user-activities');?></div>
      </div>
        
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display New Blog Posts','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_blog_post_published_activities" id="pm_enable_blog_post_published_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_blog_post_published_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_blog_post_published_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display recently added blog posts. ( eg.: John Doe published a new post How to... )",'profilegrid-user-activities');?></div>
      </div>
             
        
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display Group Icon Updates','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_group_icon_change_activities" id="pm_enable_group_icon_change_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_group_icon_change_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_group_icon_change_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display updates to the group icon/ badge. (eg.: Group icon was updated)",'profilegrid-user-activities');?></div>
      </div>
        
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display Group Name Changes','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_group_name_change_activities" id="pm_enable_group_name_change_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_group_name_change_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_group_name_change_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display updates to the group name. (eg.: Group name was changed to New Name)",'profilegrid-user-activities');?></div>
      </div>
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display User Exits','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_user_left_activities" id="pm_enable_user_left_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_user_left_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_user_left_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display recent user exits from the group. (eg.: John Doe left the group)",'profilegrid-user-activities');?></div>
      </div>
        
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display Group Membership Limit Reached','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_registration_full_activities" id="pm_enable_registration_full_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_registration_full_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_registration_full_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display an update when group membership reaches its admin prescribed limit. (eg.: Group membership limit reached)",'profilegrid-user-activities');?></div>
      </div>
        
         <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display New Groups Added','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_group_create_activities" id="pm_enable_group_create_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_group_create_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_group_create_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display recently created groups. (eg.: Group started by John Doe on 23rd Jan 2019)",'profilegrid-user-activities');?></div>
      </div>
        
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display Updates to Group Managers','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_new_group_manager_activities" id="pm_enable_new_group_manager_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_new_group_manager_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_new_group_manager_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display members recently promoted as group mangers. (eg.: John Doe is now manager of the group)",'profilegrid-user-activities');?></div>
      </div>
        
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display Group Manager Exits','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_remove_group_manager_activities" id="pm_enable_remove_group_manager_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_remove_group_manager_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_remove_group_manager_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display Group Managers leaving the group. (eg.: John Doe is no longer manager of the group)",'profilegrid-user-activities');?></div>
      </div>
        
         <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display Member Count Milestones','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_group_members_reach_activities" id="pm_enable_group_members_reach_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_group_members_reach_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" onClick="pm_show_hide(this,'pm_group_memeber_reach_html')" />
          <label for="pm_enable_group_members_reach_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display updates whenever the member count reaches a predefined limit, or multiples thereof. (eg.: Group now has 100 members!)",'profilegrid-user-activities');?></div>
      </div>
      
       <div class="childfieldsrow" id="pm_group_memeber_reach_html" style=" <?php  if($dbhandler->get_global_option_value('pm_enable_group_members_reach_activities','0')==1){echo 'display:block;';} else { echo 'display:none;';} ?>">  
            <div class="uimrow">
                <div class="uimfield">
                  <?php _e( 'Members reach multiply of','profilegrid-user-activities' ); ?>
                </div>
                <div class="uiminput">
                    <input name="pm_activities_members_reach_multiply" id="pm_activities_members_reach_multiply" type="text" value="<?php echo $dbhandler->get_global_option_value('pm_activities_members_reach_multiply','100');?>" />
                </div>
                <div class="uimnote"></div>
            </div>
       </div> 
     
        
        <!------------------------------------ Group wall------------------------------------->
        
        <?php if(class_exists('Profilegrid_Group_Wall') && $dbhandler->get_global_option_value('pm_enable_wall')==1 ):?>
         <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display Wall Posts','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_wall_post_created_activities" id="pm_enable_wall_post_created_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_wall_post_created_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_wall_post_created_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display recently added wall posts. (eg.: John Doe created a new post",'profilegrid-user-activities');?></div>
      </div>
        
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display Wall Post Comments','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_comment_on_wall_post_activities" id="pm_enable_comment_on_wall_post_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_comment_on_wall_post_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_comment_on_wall_post_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display recently posted comments on the group wall. (eg.: John Doe replied to a post by Jane Doe)",'profilegrid-user-activities');?></div>
      </div>
        
        <?php endif; ?>
       
        <!-----------------------Group Photo-------------------------------------------------------->
        <?php if(class_exists('Profilegrid_Group_photos') && $dbhandler->get_global_option_value('pm_enable_photos')==1):?>
         <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display New Photo Uploads on Group','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_group_photo_upload_activities" id="pm_enable_group_photo_upload_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_group_photo_upload_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_group_photo_upload_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display recently added photos to group albums. (eg.: John Doe added a new photo to Beach Party )",'profilegrid-user-activities');?></div>
      </div>
        
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display New Group Album create','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_group_album_create_activities" id="pm_enable_group_album_create_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_group_album_create_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_group_album_create_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display recently added photos to group albums. (eg.: John Doe added a new photo to Beach Party )",'profilegrid-user-activities');?></div>
      </div>
        
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display Group Photo Comments','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_group_photo_comment_activities" id="pm_enable_group_photo_comment_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_group_photo_comment_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_group_photo_comment_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display recently added photos to group albums. (eg.: John Doe added a new photo to Beach Party )",'profilegrid-user-activities');?></div>
      </div>
        <?php endif;?>
        
        
          <!-----------------------bbPress-------------------------------------------------------->
          <?php if(class_exists('Profilegrid_Bbpress') && $dbhandler->get_global_option_value('pm_enable_bbpress')==1):?> 
          
           <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display user created a new bbPress topic','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_create_bbpress_topic_activities" id="pm_enable_create_bbpress_topic_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_create_bbpress_topic_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_create_bbpress_topic_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display bbPress topic created. (eg.: John Doe created a Topic )",'profilegrid-user-activities');?></div>
      </div>
           <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display user replied to bbPress topic.','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_reply_bbpress_topic_activities" id="pm_enable_reply_bbpress_topic_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_reply_bbpress_topic_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_reply_bbpress_topic_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display replies on bbPress Topic. (eg.: John Doe replied to a topic )",'profilegrid-user-activities');?></div>
      </div>
          <?php endif;?>
        
          
           <!-----------------------MyCred-------------------------------------------------------->
          <?php if(class_exists('Profilegrid_Mycred') && $dbhandler->get_global_option_value('pm_enable_mycred')==1):?> 
          <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display user awarded by points','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_user_award_points_activities" id="pm_enable_user_award_points_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_user_award_points_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_user_award_points_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display user awarded by points. (eg.: John Doe awarded by points )",'profilegrid-user-activities');?></div>
      </div>
          
         <?php endif;?>
           
             <!-----------------------ProfileGrid Labels-------------------------------------------------------->
          <?php if(class_exists('Profilegrid_Profile_Labels')):?> 
           <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display labels assigned to user','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_assign_profile_label_activities" id="pm_enable_assign_profile_label_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_assign_profile_label_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_assign_profile_label_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display user awarded by points. (eg.: John Doe awarded by points )",'profilegrid-user-activities');?></div>
      </div>
           
           <?php endif;?>
           
        <!-----------------------ProfileGrid status-------------------------------------------------------->
          <?php if(class_exists('Profilegrid_User_Profile_Status')&& $dbhandler->get_global_option_value('pm_enable_profile_status')==1):?> 
              <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display user upload image status','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_upload_image_status_activities" id="pm_enable_upload_image_status_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_upload_image_status_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_upload_image_status_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display user uploaded image status. (eg.: John Doe added a image on status )",'profilegrid-user-activities');?></div>
      </div>
           
              <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display user add text status','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_add_text_status_activities" id="pm_enable_add_text_status_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_add_text_status_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_add_text_status_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display user uploaded image status. (eg.: John Doe added a image on status )",'profilegrid-user-activities');?></div>
      </div>
            
            <?php endif;?>  
        
        
       <!-----------------------user photo -------------------------------------------------------->
        <?php if(class_exists('Profilegrid_User_Photos_Extension')&& $dbhandler->get_global_option_value('pm_enable_user_photos')==1):?>   
        
         <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display user uploaded new photo','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_upload_user_photo_activities" id="pm_enable_upload_user_photo_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_upload_user_photo_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_upload_user_photo_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display user uploaded new photo. (eg.: John Doe added a image on status )",'profilegrid-user-activities');?></div>
      </div>
           
              <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Display user created a new album','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_create_user_album_activities" id="pm_enable_create_user_album_activities" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_create_user_album_activities','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_create_user_album_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to display user created new album. (eg.: John Doe added a image on status )",'profilegrid-user-activities');?></div>
      </div>
    
        <?php endif;?>  
       
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Speed of activities displayed in widget','profilegrid-user-activities' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_speed_user_activities" id="pm_speed_user_activities" type="number" value="<?php echo ($dbhandler->get_global_option_value('pm_speed_user_activities')=="")?300:$dbhandler->get_global_option_value('pm_speed_user_activities');?>" min="100" />
          <label for="pm_speed_user_activities"></label>
        </div>
        <div class="uimnote"><?php _e("Speed of activities displayed in widget",'profilegrid-user-activities');?></div>
      </div>
       
       
      <div class="buttonarea"> 
          <a href="admin.php?page=pm_settings">
        <div class="cancel">&#8592; &nbsp;
          <?php _e('Cancel','profilegrid-user-activities');?>
        </div>
        </a>
        <?php wp_nonce_field('save_user_activities_settings'); ?>
        <input type="submit" value="<?php _e('Save','profilegrid-user-activities');?>" name="submit_settings" id="submit_settings" />
        <div class="all_error_text" style="display:none;"></div>
      </div>
    </div>
   
  </form>
</div>