<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$path = plugin_dir_url(__FILE__);
$identifier = 'SETTINGS';
if (filter_input(INPUT_POST, 'submit_settings')) {
    $retrieved_nonce = filter_input(INPUT_POST, '_wpnonce');
    if (!wp_verify_nonce($retrieved_nonce, 'save_custom_notification_settings'))
        die('Failed security check');
    $exclude = array("_wpnonce", "_wp_http_referer", "submit_settings");
    if (!isset($_POST['pm_enable_user_slider']))$_POST['pm_enable_user_slider'] = 0;
    if (!isset($_POST['pm_selected_users']))$_POST['pm_selected_users'] = 0;
    if (!isset($_POST['pm_user_emailid']))$_POST['pm_user_emailid'] = 0;
    if (!isset($_POST['pm_user_profile_link']))$_POST['pm_user_profile_link'] = 0;
    if (!isset($_POST['pm_user_name']))$_POST['pm_user_name'] = 0;
    if (!isset($_POST['pm_user_slider_bottom_dots']))$_POST['pm_user_slider_bottom_dots'] = 0;
    if (!isset($_POST['pm_selected_users_show']))$_POST['pm_selected_users_show'] = 0;
    if (!isset($_POST['pm_no_of_users_slide_click']))$_POST['pm_no_of_users_slide_click'] = 0;
    if (!isset($_POST['pm_allow_selected_user_group_type']))$_POST['pm_allow_selected_user_group_type'] = 0;
    if (!isset($_POST['pm_user_slider_auto_play']))$_POST['pm_user_slider_auto_play'] = 0;
    if (!isset($_POST['pm_first_last_name']))$_POST['pm_first_last_name'] = 0;
    $post = $pmrequests->sanitize_request($_POST, $identifier, $exclude);
    if ($post != false) {
        foreach ($post as $key => $value) {
            $dbhandler->update_global_option_value($key, $value);
        }
    }

    wp_redirect('admin.php?page=pm_settings');
    exit;
}

$selected_users = maybe_unserialize($dbhandler->get_global_option_value('pm_selected_users', array()));
$no_of_users_in_slider = maybe_unserialize($dbhandler->get_global_option_value('pm_selected_users_show', array()));
$no_of_users_slide_on_click = maybe_unserialize($dbhandler->get_global_option_value('pm_no_of_users_slide_click', array()));
$enable_group = $dbhandler->get_global_option_value('pm_allow_selected_user_group_type');


?>

<div class="uimagic">
    <form name="pm_users_slider_settings" id="pm_users_slider_settings" method="post">
        <!-----Dialogue Box Starts----->
        <div class="content">
            <div class="uimheader">
<?php _e('Users Slider Settings', 'profilegrid-user-slider');  ?>
            </div>

            <div class="uimsubheader">
<?php
//Show subheadings or message or notice
?>
            </div>

            <div class="uimrow">
                <div class="uimfield">
<?php _e('Enable Users Slider ', 'profilegrid-user-slider'); ?>
                </div>
                <div class="uiminput">
                    <input name="pm_enable_user_slider" id="pm_enable_user_slider" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_user_slider', '0'), '1'); ?> class="pm_toggle" value="1" style="display:none;"  onClick="pm_show_hide(this, 'pm_custom_notifications_child')"/>
                    <label for="pm_enable_user_slider"></label>
                </div>
                <div class="uimnote"><?php _e("Turns on the Users Slider extension functionality. ", 'profilegrid-user-slider'); ?></div>
            </div>

            <div class="childfieldsrow" id="pm_custom_notifications_child" style="<?php if ($dbhandler->get_global_option_value('pm_enable_user_slider', '0') == '1') {echo 'display:block;';} else {echo 'display:none;';} ?>"  >         
                <!-- multiselect dropdown to select groups-->
                <div class="uimrow">
                    <div class="uimfield">
                        <?php _e('Select Users to Display: ', 'profilegrid-user-slider'); ?>
                    </div>
                    <div class="uiminput">
                        <select multiple name="pm_selected_users[]" id="pm_selected_users">
                            <?php 
                            $dbhandler = new PM_DBhandler;
                            $users = $dbhandler->pm_get_all_users();
                            foreach ($users as $user) 
                            {   $user_name = $pmrequests->pm_get_display_name($user->ID); ?>
                                <option value="<?php echo $user->ID; ?>" <?php if(is_array($selected_users)){ if (in_array((int)$user->ID, $selected_users)) {echo 'selected';}} ?> ><?php echo $user_name; ?></option>
                                <?php 
                            }   ?>
                        </select>
                        <p class="description"><?php _e('Use ctrl or ⌘ (in Mac) while clicking to select multiple users. ', 'profilegrid-user-slider') ?></p>
                    </div>
                    <div class="uimnote"><?php _e("Select the users you wish to display in the slider. ", 'profilegrid-user-slider'); ?></div>
                </div>    
                <!-- end multiselect dropdown. -->


                <div class="uimrow">
                    <div class="uimfield">
                        <?php _e('Display Username ', 'profilegrid-user-slider'); ?>
                    </div>
                    <div class="uiminput">
                        <input name="pm_user_name" onchange=""  id="pm_user_name" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_user_name', '0'), '1'); ?> class="pm_toggle" value="1" style="display:none;"  />
                        <label for="pm_user_name"></label>
                    </div>
                    <div class="uimnote"><?php _e("Show usernames in corresponding slides. ", 'profilegrid-user-slider'); ?></div>
                </div>

                <div class="uimrow">
                    <div class="uimfield">
                        <?php _e('Display Email ', 'profilegrid-user-slider'); ?>
                    </div>
                    <div class="uiminput">
                        <input name="pm_user_emailid" onchange=""  id="pm_user_emailid" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_user_emailid', '0'), '1'); ?> class="pm_toggle" value="1" style="display:none;"  />
                        <label for="pm_user_emailid"></label>
                    </div>
                    <div class="uimnote"><?php _e("Show user’s Email in corresponding slides. ", 'profilegrid-user-slider'); ?></div>
                </div>


                <div class="uimrow">
                    <div class="uimfield">
                        <?php _e('Display Full Name ', 'profilegrid-user-slider'); ?>
                    </div>
                    <div class="uiminput">
                        <input name="pm_first_last_name" id="pm_first_last_name" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_first_last_name', '0'), '1'); ?> class="pm_toggle" value="1" style="display:none;" />
                        <label for="pm_first_last_name"></label>
                    </div>
                    <div class="uimnote"><?php _e("Show user’s first and last names in corresponding slides. ", 'profilegrid-user-slider'); ?></div>
                </div>
                
                <div class="uimrow">
                    <div class="uimfield">
                            <?php _e('Link to User Profile ', 'profilegrid-user-slider'); ?>
                    </div>
                    <div class="uiminput">
                        <input name="pm_user_profile_link" id="pm_user_profile_link" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_user_profile_link', '0'), '1'); ?> class="pm_toggle" value="1" style="display:none;" />
                        <label for="pm_user_profile_link"></label>
                    </div>
                    <div class="uimnote"><?php _e("Links the slide to profile page of corresponding user. ", 'profilegrid-user-slider'); ?></div>
                </div>
                
                <div class="uimrow">
                    <div class="uimfield">
                            <?php _e('Enable Auto play ', 'profilegrid-user-slider'); ?>
                    </div>
                    <div class="uiminput">
                        <input name="pm_user_slider_auto_play" id="pm_user_slider_auto_play" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_user_slider_auto_play', '0'), '1'); ?> class="pm_toggle" value="1" style="display:none;" />
                        <label for="pm_user_slider_auto_play"></label>
                    </div>
                    <div class="uimnote"><?php _e("Automatically start turning slides in the slider on page load.", 'profilegrid-user-slider'); ?></div>
                </div>
                
                <div class="uimrow">
                    <div class="uimfield">
                            <?php _e('Display Slider Controls ', 'profilegrid-user-slider'); ?>
                    </div>
                    <div class="uiminput">
                        <input name="pm_user_slider_bottom_dots" id="pm_user_slider_bottom_dots" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_user_slider_bottom_dots', '0'), '1'); ?> class="pm_toggle" value="1" style="display:none;" />
                        <label for="pm_user_slider_bottom_dots"></label>
                    </div>
                    <div class="uimnote"><?php _e("Show dots UI below the slider allowing viewer to manually interact with the slides.", 'profilegrid-user-slider'); ?></div>
                </div>

                <div class="uimrow">
                    <div class="uimfield">
                        <?php _e('Number Of Users to Display ', 'profilegrid-user-slider'); ?>
                    </div>
                    <div class="uiminput">
                        <select name="pm_selected_users_show[]" id="pm_selected_users_show">
                            <?php 
                            for ($i = 1; $i <= 5; $i++) 
                            {    ?>
                                <option value="<?php echo $i; ?>" <?php if (in_array($i, $no_of_users_in_slider)) {echo 'selected';} ?> ><?php echo $i; ?></option>
                                <?php 
                            } ?>
                        </select>    
                    </div>
                    <div class="uimnote"><?php _e("Total number of users to display in a single slider view. ", 'profilegrid-user-slider'); ?></div>
                </div>

                <div class="uimrow">
                    <div class="uimfield">
                        <?php _e('Number of Users to Scroll ', 'profilegrid-user-slider'); ?>
                    </div>
                    <div class="uiminput">
                        <select name="pm_no_of_users_slide_click[]" id="pm_no_of_users_slide_click">
                        <?php 
                            for ($i = 1; $i <= 5; $i++) 
                            { ?>
                                <option value="<?php echo $i; ?>" <?php if(isset($no_of_users_slide_on_click)){ if(in_array($i, $no_of_users_slide_on_click)) {echo 'selected';}} ?> ><?php echo $i; ?></option>
                              <?php 
                            } ?>
                        </select>
                    </div>
                    <div class="uimnote"><?php _e("Number of user slides to scroll at each turn of the slider.", 'profilegrid-user-slider'); ?></div>
                </div>
                
            </div>


            <div class="buttonarea"> 
                <a href="admin.php?page=pm_settings">
                    <div class="cancel">&#8592; &nbsp;
<?php _e('Cancel', 'profilegrid-user-slider'); ?>
                    </div>
                </a>
<?php wp_nonce_field('save_custom_notification_settings'); ?>
                <input type="submit" value="<?php _e('Save', 'profilegrid-user-slider'); ?>" name="submit_settings" id="submit_settings" />
                <div class="all_error_text" style="display:none;"></div>
            </div>
        </div>

    </form>
</div>


