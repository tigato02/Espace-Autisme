<?php
$path =  plugin_dir_url(__FILE__);
?>
<div class="uimrow"> <a href="admin.php?page=pm_user_activities_settings">
  <div class="pm_setting_image"> <img src="<?php echo $path;?>images/user-activities-icon.png" class="options" alt="options"> </div>
  <div class="pm-setting-heading"> <span class="pm-setting-icon-title">
    <?php _e( 'User Activities','profilegrid-user-activities' ); ?>
    </span> <span class="pm-setting-description">
    <?php _e( 'Manage user activities', 'profilegrid-user-activities' ); ?>
    </span> </div>
  </a> </div>