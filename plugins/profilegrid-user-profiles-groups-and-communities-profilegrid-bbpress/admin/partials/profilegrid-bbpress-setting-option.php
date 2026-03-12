<?php
$path =  plugin_dir_url(__FILE__);
?>
<div class="uimrow"> <a href="admin.php?page=pm_bbpress_settings">
  <div class="pm_setting_image"> <img src="<?php echo $path;?>images/bbpress.png" class="options" alt="options"> </div>
  <div class="pm-setting-heading"> <span class="pm-setting-icon-title" style="text-transform: none;">
    <?php _e( 'bbPress Integration','profilegrid-bbpress' ); ?>
    </span> <span class="pm-setting-description">
    <?php _e( 'Configure bbPress related settings.', 'profilegrid-bbpress' ); ?>
    </span> </div>
  </a> </div>