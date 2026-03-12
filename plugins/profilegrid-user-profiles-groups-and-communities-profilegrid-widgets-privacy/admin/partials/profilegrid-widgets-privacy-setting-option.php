<?php
$path =  plugin_dir_url(__FILE__);
?>
<div class="uimrow"> <a href="admin.php?page=pm_widgets_privacy_settings">
  <div class="pm_setting_image"> <img src="<?php echo $path;?>images/widget-privacy.png" class="options" alt="options"> </div>
  <div class="pm-setting-heading"> <span class="pm-setting-icon-title">
    <?php _e( 'Widgets Privacy','profilegrid-widgets-privacy' ); ?>
    </span> <span class="pm-setting-description">
    <?php _e( 'Turn Widgets Privacy on/off.', 'profilegrid-widgets-privacy' ); ?>
    </span> </div>
  </a> </div>