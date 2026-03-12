<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$path =  plugin_dir_url(__FILE__);
$identifier = 'SETTINGS';
if(filter_input(INPUT_POST,'submit_settings'))
{
	$retrieved_nonce = filter_input(INPUT_POST,'_wpnonce');
	if (!wp_verify_nonce($retrieved_nonce, 'save_profile_user_status_settings' ) ) die( 'Failed security check' );
	$exclude = array("_wpnonce","_wp_http_referer","submit_settings");
        if(!isset($_POST['pm_enable_profile_status'])) $_POST['pm_enable_profile_status'] = 0;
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
  <form name="pm_profile_user_status_settings" id="pm_profile_user_status_settings" method="post">
    <!-----Dialogue Box Starts----->
    <div class="content">
      <div class="uimheader">
        <?php _e( 'Profile Status Settings','profilegrid-user-profile-status' ); ?>
      </div>
     
      <div class="uimsubheader">
        <?php
		//Show subheadings or message or notice
		?>
      </div>
    
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Enable Profile Status ','profilegrid-user-profile-status' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_profile_status" id="pm_enable_profile_status" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_profile_status','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" onClick="pm_show_hide(this,'pm_profile_status_html')" />
          <label for="pm_enable_profile_status"></label>
        </div>
        <div class="uimnote"><?php _e("Choose whether to allow users to upload and view profile statuses on their user profiles or not.",'profilegrid-user-profile-status');?></div>
      </div>
        
      <div class="childfieldsrow" id="pm_profile_status_html" style="<?php if($dbhandler->get_global_option_value('pm_enable_profile_status','0')=='1'){echo 'display:block;';} else { echo 'display:none;';} ?>">
      
      
   	 <div class="uimrow">
        <div class="uimfield">
          <?php _e('Profile Status Duration','profilegrid-user-profile-status');?>
        </div>
        <div class="uiminput">
         <input name="pm_profile_status_duration" id="pm_profile_status_duration" type="number" value="<?php  echo $dbhandler->get_global_option_value('pm_profile_status_duration','24');?>" />
       
          <div class="errortext"></div>
        </div>
        <div class="uimnote"><?php _e("Enter the numerical value of duration for which Profile Status will appear from the time of its uploading.",'profilegrid-user-prodisplaying namesfile-status');?></div>
      </div>
            
          <div class="uimrow">
        <div class="uimfield">
          <?php _e('Profile Status Duration Type','profilegrid-user-profile-status');?>
        </div>
        <div class="uiminput">
          <select name="pm_profile_status_duration_type" id="pm_profile_status_duration_type">
              <option value="seconds" <?php selected($dbhandler->get_global_option_value('pm_profile_status_duration_type','hours'), 'seconds' ); ?>><?php _e('Second(s)','profilegrid-user-profile-status');?></option>
              <option value="minutes" <?php selected($dbhandler->get_global_option_value('pm_profile_status_duration_type','hours'), 'minutes' ); ?>><?php _e('Minute(s)','profilegrid-user-profile-status');?></option>
              <option value="hours" <?php selected($dbhandler->get_global_option_value('pm_profile_status_duration_type','hours'), 'hours' ); ?>><?php _e('Hour(s)','profilegrid-user-profile-status');?></option>
              <option value="days" <?php selected($dbhandler->get_global_option_value('pm_profile_status_duration_type','hours'), 'days' ); ?>><?php _e('Day(s)','profilegrid-user-profile-status');?></option>
          </select>
          <div class="errortext"></div>
        </div>
        <div class="uimnote"><?php _e("Select the duration type for which Profile Status will appear from the time of its uploading.",'profilegrid-user-profile-status');?></div>
      </div>
          
          <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Profile Status Appearance Time','profilegrid-user-profile-status' ); ?>
        </div>
        <div class="uiminput">
          <input name="pm_profile_status_appearance_time" id="pm_profile_status_appearance_time" type="number" value="<?php  echo ( $dbhandler->get_global_option_value('pm_profile_status_appearance_time'));?>" />
       
        </div>
        <div class="uimnote"><?php _e("Enter the number of seconds for which a status will appear before moving onto the next status. Set this to 0 if you want to disable auto changing of statuses.",'profilegrid-user-profile-status');?></div>
      </div>
      
      
            
            
      </div>
        
 
      <div class="buttonarea"> 
          <a href="admin.php?page=pm_settings">
        <div class="cancel">&#8592; &nbsp;
          <?php _e('Cancel','profilegrid-user-profile-status');?>
        </div>
        </a>
        <?php wp_nonce_field('save_profile_user_status_settings'); ?>
        <input type="submit" value="<?php _e('Save','profilegrid-user-profile-status');?>" name="submit_settings" id="submit_settings" />
        <div class="all_error_text" style="display:none;"></div>
      </div>
    </div>
   
  </form>
</div>