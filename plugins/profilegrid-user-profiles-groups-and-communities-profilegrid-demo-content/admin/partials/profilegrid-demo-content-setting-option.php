<?php
$path =  plugin_dir_url(__FILE__);
?>
<div class="uimrow"> <a href="admin.php?page=pm_demo_content_settings">
  <div class="pm_setting_image"> <img src="<?php echo $path;?>images/demo-content.png" class="options" alt="options"> </div>
  <div class="pm-setting-heading"> <span class="pm-setting-icon-title">
    <?php _e( 'Demo Content','profilegrid-demo-content' ); ?>
    </span> <span class="pm-setting-description">
    <?php _e( 'Import demo content like groups fields and users.', 'profilegrid-demo-content' ); ?>
    </span> </div>
  </a> </div>
