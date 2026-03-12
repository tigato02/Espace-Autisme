<?php
$path =  plugin_dir_url(__FILE__);
?>
<div class="uimrow"> <a href="admin.php?page=pm_profile_user_status_settings">
  <div class="pm_setting_image"> <img src="<?php echo $path;?>images/profile_status.png" class="options" alt="options"> </div>
  <div class="pm-setting-heading"> <span class="pm-setting-icon-title">
    <?php _e( 'User Profile Status','profilegrid-user-profile-status' ); ?>
    </span> <span class="pm-setting-description">
    <?php _e( 'Enable/ Disable Profile Status and set Profile Status visibility duration.', 'profilegrid-user-profile-status' ); ?>
    </span> </div>
  </a> </div>
