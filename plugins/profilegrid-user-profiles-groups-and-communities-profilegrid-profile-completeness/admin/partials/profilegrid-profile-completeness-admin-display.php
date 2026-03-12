<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$path =  plugin_dir_url(__FILE__);
global $wpdb;
$identifier = 'SETTINGS';
$table_name = $wpdb->prefix.'promag_fields';
$qry ="select * from $table_name group by field_key order by field_id asc";
$fields = $wpdb->get_results($qry);
$excluded_field_type = array('user_pass','confirm_pass','heading','paragraph','read_only','term_checkbox','divider','spacing');
//print_r($fields);die
$selected_fields= maybe_unserialize($dbhandler->get_global_option_value('pg_profile_completeness_fields',array()));
if(filter_input(INPUT_POST,'submit_settings'))
{
	$retrieved_nonce = filter_input(INPUT_POST,'_wpnonce');
	if (!wp_verify_nonce($retrieved_nonce, 'save_profile_completeness_settings' ) ) die( 'Failed security check' );
	$exclude = array("_wpnonce","_wp_http_referer","submit_settings");
	  if(!isset($_POST['pm_enable_profile_completeness'])) $_POST['pm_enable_profile_completeness'] = 0;
          if(!isset($_POST['pg_profile_completeness_fields'])) $_POST['pg_profile_completeness_fields'] = array('');
          $post = $pmrequests->sanitize_request($_POST,$identifier,$exclude);
	if($post!=false)
	{
		foreach($post as $key=>$value)
		{
			$dbhandler->update_global_option_value($key,$value);
		}
	}
	
	wp_redirect('admin.php?page=pm_settings');exit;
}
?>

<div class="uimagic">
    <form name="pm_display_settings" id="pm_display_settings" method="post">
    <!-----Dialogue Box Starts----->
    <div class="content">
        <div class="uimheader">
            <?php _e( 'User Profile Completeness Settings','profilegrid-user-profile-completeness' ); ?>
        </div>
     
        <div class="uimsubheader">
        <?php
            //Show subheadings or message or notice
        ?>
        </div>
    
        <div class="uimrow">
            <div class="uimfield">
                <?php _e( 'Enable Profile Completeness','profilegrid-user-profile-completeness' ); ?>
                
            </div>
            <div class="uiminput">
                <input name="pm_enable_profile_completeness" id="pm_enable_profile_completeness" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_profile_completeness','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" onClick="pm_show_hide(this,'pm_profile_completeness_html')" />
                <label for="pm_enable_profile_completeness"></label>
            </div>
            <div class="uimnote"><?php _e("Turn on to show profile completeness bar on user profile page. The bar is only visible to profile owner.",'profilegrid-user-profile-completeness');?></div>
        </div>
        
        <div class="childfieldsrow" id="pm_profile_completeness_html" style="<?php if($dbhandler->get_global_option_value('pm_enable_profile_completeness','0')=='1'){echo 'display:block;';} else { echo 'display:none;';} ?>">
      
            <div class="uimrow">
            <div class="uimfield">
            <?php _e('Select Fields:', 'profile-magic'); ?>
            </div>
            <div class="uiminput pm_secondary_admin <?php if($dbhandler->get_global_option_value('pm_enable_profile_completeness','0')=='1'){echo 'pm_select_required';}?>">
                <select name="pg_profile_completeness_fields[]" class="profile_fields" multiple="multiple">
                <option></option>
                    <?php foreach ($fields as $field): 
                        if(in_array($field->field_type,$excluded_field_type))
                        {
                            continue;
                        }
                        ?>
                    <option value="<?php echo $field->field_id; ?>" <?php if (in_array($field->field_id, $selected_fields)) echo 'selected'; ?>><?php echo $field->field_name; ?></option>                
                    <?php endforeach; ?>
                </select>
                <div class="errortext"></div>
                <div class="user_name_error"></div>
            </div>
                <div class="uimnote"><?php _e('Select the fields which will count in profile progress. Only when all of these fields have been filled, the progress bar will reach 100%.', 'profile-magic'); ?></div>
            </div>   
            
        </div>
        
 
        <div class="buttonarea"> 
            <a href="admin.php?page=pm_settings">
        <div class="cancel">&#8592; &nbsp;
            <?php _e('Cancel','profilegrid-user-profile-completeness');?>
        </div>
            </a>
            <?php wp_nonce_field('save_profile_completeness_settings'); ?>
            <input type="submit" value="<?php _e('Save','profilegrid-user-profile-completeness');?>" name="submit_settings" id="submit_settings" onClick="return add_completeness_validation()" />
            <div class="all_error_text" style="display:none;"></div>
        </div>
    </div>
   
    </form>
</div>