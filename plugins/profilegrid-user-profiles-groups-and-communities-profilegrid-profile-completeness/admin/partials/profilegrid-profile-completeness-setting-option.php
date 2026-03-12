<?php
$path =  plugin_dir_url(__FILE__);
?>
<div class="uimrow"> <a href="admin.php?page=pm_profile_completeness_settings">
  <div class="pm_setting_image"> <img src="<?php echo $path;?>images/profile-completness.png" class="options" alt="options"> </div>
  <div class="pm-setting-heading"> <span class="pm-setting-icon-title">
    <?php _e( 'Profile Completeness','profilegrid-user-profile-completeness' ); ?>
    </span> <span class="pm-setting-description">
    <?php _e( 'Configure profile completeness settings.', 'profilegrid-user-profile-completeness' ); ?>
    </span> </div>
  </a> </div>   