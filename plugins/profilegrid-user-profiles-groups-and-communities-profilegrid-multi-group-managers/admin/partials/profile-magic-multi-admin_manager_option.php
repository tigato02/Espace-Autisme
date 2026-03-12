<?php
$textdomain = 'profilegrid-multi-group-managers';
$path = plugin_dir_url(__FILE__);
$id = filter_input(INPUT_GET, 'id');
?>
<div class="uimrow">
    <div class="uimfield">
        <?php _e('Front End Admin Manager', 'profilegrid-multi-group-managers'); ?>
    </div>
    <div class="uiminput">
        <input name="group_options[show_admin_manager]" id="show_admin_manager" type="checkbox"  class="pm_toggle" value="1" <?php if (!empty($group_options) && isset($group_options['show_admin_manager']) && $group_options['show_admin_manager'] == 1) {
            echo "checked";
        } if ($id == 0) echo 'checked'; ?> style="display:none;" />
        <label for="show_admin_manager"></label>
    </div>
    <div class="uimnote"><?php _e('Allows Site Managers and Primary Group Managers to Add Secondary Managers from Group Settings in frontend.', 'profilegrid-multi-group-managers'); ?></div>
</div>

