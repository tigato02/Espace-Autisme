<?php
$path =  plugin_dir_url(__FILE__);
?>
<div class="uimrow"> <a href="admin.php?page=pm_group_wall_settings">
  <div class="pm_setting_image"> <img src="<?php echo $path;?>images/groupwall.png" class="options" alt="options"> </div>
  <div class="pm-setting-heading"> <span class="pm-setting-icon-title">
    <?php _e( 'Group Wall','profilegrid-group-wall' ); ?>
    </span> <span class="pm-setting-description">
    <?php _e( 'Configuration for Group Wall Extension.', 'profilegrid-group-wall' ); ?>
    </span> </div>
  </a> </div>