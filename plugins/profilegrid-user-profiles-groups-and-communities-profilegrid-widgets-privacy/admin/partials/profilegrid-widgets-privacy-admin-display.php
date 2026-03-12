<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$path =  plugin_dir_url(__FILE__);
$identifier = 'SETTINGS';
if(filter_input(INPUT_POST,'submit_settings'))
{
	$retrieved_nonce = filter_input(INPUT_POST,'_wpnonce');
	if (!wp_verify_nonce($retrieved_nonce, 'save_custom_notification_settings' ) ) die( 'Failed security check' );
	$exclude = array("_wpnonce","_wp_http_referer","submit_settings");
	if(!isset($_POST['pm_enable_widgets-privacy'])) $_POST['pm_enable_widgets-privacy'] = 0;
        
         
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
  <form name="pm_widgets_privacy_settings" id="pm_widgets_privacy_settings" method="post">
    <!-----Dialogue Box Starts----->
    <div class="content">
      <div class="uimheader">
        <?php _e( 'Widget Privacy Settings','profilegrid-widgets-privacy' ); ?>
      </div>
     
      <div class="uimsubheader">
        <?php
		//Show subheadings or message or notice
		?>
      </div>
    
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Enable Widget Privacy','profilegrid-widgets-privacy' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_widgets-privacy" id="pm_enable_widgets-privacy" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_widgets-privacy','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;"  />
          <label for="pm_enable_widgets-privacy"></label>
        </div>
        <div class="uimnote"><?php _e("Enable to turn-on the Privacy Widget in Appearance &#8594; Widgets area of your Dashboard. ",'profilegrid-widgets-privacy');?></div>
      </div>
        
       
        

      <div class="buttonarea"> 
          <a href="admin.php?page=pm_settings">
        <div class="cancel">&#8592; &nbsp;
          <?php _e('Cancel','profilegrid-widgets-privacy');?>
        </div>
        </a>
        <?php wp_nonce_field('save_custom_notification_settings'); ?>
        <input type="submit" value="<?php _e('Save','profilegrid-widgets-privacy');?>" name="submit_settings" id="submit_settings" />
        <div class="all_error_text" style="display:none;"></div>
      </div>
    </div>
   
  </form>
</div>


