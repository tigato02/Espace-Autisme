<?php
$path =  plugin_dir_url(__FILE__);
?>
<div class="uimrow"> <a href="admin.php?page=pm_users_slider_settings">
  <div class="pm_setting_image"> <img src="<?php echo $path;?>images/user-carousel-slider.png" class="options" alt="options"> </div>
  <div class="pm-setting-heading"> <span class="pm-setting-icon-title">
    <?php _e( 'Users Slider','profilegrid-user-slider' ); ?>
    </span> <span class="pm-setting-description">
    <?php _e( 'Turn Users Profile Slider on/off.', 'profilegrid-user-slider' ); ?>
    </span> </div>
  </a> </div>