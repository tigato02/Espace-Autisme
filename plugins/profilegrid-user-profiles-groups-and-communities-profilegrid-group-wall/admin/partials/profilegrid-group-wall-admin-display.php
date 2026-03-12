<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$path =  plugin_dir_url(__FILE__);
$identifier = 'SETTINGS';
if(filter_input(INPUT_POST,'submit_settings'))
{
	$retrieved_nonce = filter_input(INPUT_POST,'_wpnonce');
	if (!wp_verify_nonce($retrieved_nonce, 'save_wall_settings' ) ) die( 'Failed security check' );
	$exclude = array("_wpnonce","_wp_http_referer","submit_settings");
	if(!isset($_POST['pm_wall_editor'])) $_POST['pm_wall_editor'] = 0;
        if(!isset($_POST['pm_wall_feature_image'])) $_POST['pm_wall_feature_image'] = 0;
        if(!isset($_POST['pm_enable_wall'])) $_POST['pm_enable_wall'] = 0;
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
  <form name="pm_wall_settings" id="pm_wall_settings" method="post">
    <!-----Dialogue Box Starts----->
    <div class="content">
      <div class="uimheader">
        <?php _e( 'Group Wall Settings','profilegrid-group-wall' ); ?>
      </div>
     
      <div class="uimsubheader">
        <?php
		//Show subheadings or message or notice
		?>
      </div>
    
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Enable Group Wall','profilegrid-group-wall' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_wall" id="pm_enable_wall" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_wall','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" onClick="pm_show_hide(this,'pm_wall_html')" />
          <label for="pm_enable_wall"></label>
        </div>
        <div class="uimnote"><?php _e("Turn on group wall where members of the group can post and comment on others' posts.",'profilegrid-group-wall');?></div>
      </div>
        
    <div class="childfieldsrow" id="pm_wall_html" style=" <?php  if($dbhandler->get_global_option_value('pm_enable_wall','0')==1){echo 'display:block;';} else { echo 'display:none;';} ?>">  
        
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Add Group Wall Page:','profilegrid-group-wall' ); ?>
        </div>
        <div class="uiminput pm_select_required">
        <?php 
	   $pm_group_wall_page = $dbhandler->get_global_option_value('pm_group_wall_page','0');
			$args = array('depth'=>0,'child_of'=>0,'selected'=> $pm_group_wall_page,'echo'=>1,'show_option_none'=>__('Select Page','profilegrid-group-wall'),'option_none_value'=>0,
			'name'=>'pm_group_wall_page');
			wp_dropdown_pages($args); 
		?>
          <div class="errortext"></div>
        </div>
        <div class="uimnote"><?php _e('Select the page that will be used to create new posts for Group wall.','profilegrid-group-wall');?></div>
      </div>
        
        
        <div class="uimrow">
            <div class="uimfield">
              <?php _e( 'Default Group Wall post Status','profilegrid-group-wall' ); ?>
            </div>
            <div class="uiminput">
              <select name="pm_wall_status" id="pm_wall_status">
                <option value="publish" <?php selected($dbhandler->get_global_option_value('pm_wall_status','pending'),'publish'); ?>><?php _e('Published','profilegrid-group-wall');?> </option>
                <option value="pending" <?php selected($dbhandler->get_global_option_value('pm_wall_status','pending'),'pending'); ?>><?php _e('Pending','profilegrid-group-wall');?> </option>
                <option value="draft" <?php selected($dbhandler->get_global_option_value('pm_wall_status','pending'),'draft'); ?>><?php _e('Draft','profilegrid-group-wall');?> </option>
              </select>
            </div>
            <div class="uimnote"><?php _e('Status of the wall post after user submits it. You can allow it to be automatically approved or save it as Pending for moderation.','profilegrid-group-wall');?></div>
         </div>
      
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Feature Image','profilegrid-group-wall' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_wall_feature_image" id="pm_wall_feature_image" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_wall_feature_image','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_wall_feature_image"></label>
        </div>
        <div class="uimnote"><?php _e("Turn on to allow users to add featured image to their post. A featured image is displayed prominently above the wall post.",'profilegrid-group-wall');?></div>
      </div>
        

        
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Use Tinymce Editor','profilegrid-group-wall' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_wall_editor" id="pm_wall_editor" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_wall_editor','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_wall_editor"></label>
        </div>
        <div class="uimnote"><?php _e("Turn it on to allow users to use WordPress' rich text editor for post formatting. Keep it off if you only wish to allow users to post content in plain text.",'profilegrid-group-wall');?></div>
      </div>
        <?php
            do_action('pg_group_wall_additional_settings');
        ?>
    </div>
      <div class="buttonarea"> 
          <a href="admin.php?page=pm_settings">
        <div class="cancel">&#8592; &nbsp;
          <?php _e('Cancel','profilegrid-group-wall');?>
        </div>
        </a>
        <?php wp_nonce_field('save_wall_settings'); ?>
        <input type="submit" value="<?php _e('Save','profilegrid-group-wall');?>" name="submit_settings" id="submit_settings" onClick="return wall_setting_validation()" />
        <div class="all_error_text" style="display:none;"></div>
      </div>
    </div>
   
  </form>
</div>