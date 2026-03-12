<?php
if (class_exists('Profile_Magic') ) 
{
   $dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$path =  plugin_dir_url(__FILE__);
$identifier = 'SETTINGS';
if(filter_input(INPUT_POST,'submit_settings'))
{
	$retrieved_nonce = filter_input(INPUT_POST,'_wpnonce');
	if (!wp_verify_nonce($retrieved_nonce, 'save_front_end_groups_settings' ) ) die( 'Failed security check' );
	$exclude = array("_wpnonce","_wp_http_referer","submit_settings");
	  if(!isset($_POST['pm_enable_front_end_groups'])) $_POST['pm_enable_front_end_groups'] = 0;
          if(!isset($_POST['pm_enable_open_close_group_option'])) $_POST['pm_enable_open_close_group_option'] = 0;
          if(!isset($_POST['pm_enable_group_creator_become_manager'])) $_POST['pm_enable_group_creator_become_manager'] = 0;
            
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
        <?php _e( 'Frontend Group Creator Setting','profilegrid-front-end-group-creator' ); ?>
      </div>
     
      <div class="uimsubheader">
        <?php
		//Show subheadings or message or notice
		?>
      </div>
    
        <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Enable Frontend Group Creator Setting','profilegrid-front-end-group-creator' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_front_end_groups" id="pm_enable_front_end_groups" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_front_end_groups','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" onClick="pm_show_hide(this,'pm_pm_enable_front_end_groups_html')" />
          <label for="pm_enable_front_end_groups"></label>
        </div>
            
          
        <div class="uimnote"><?php _e("Enable this setting to allow creation of Groups on the site front end.",'profilegrid-front-end-group-creator');?></div>
      </div>
       <div class="childfieldsrow" id="pm_pm_enable_front_end_groups_html" style="<?php if($dbhandler->get_global_option_value('pm_enable_front_end_groups','0')=='1'){echo 'display:block;';} else { echo 'display:none;';} ?>"> 
      <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Open-Close group option','profilegrid-front-end-group-creator' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_open_close_group_option" id="pm_enable_open_close_group_option" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_open_close_group_option','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_open_close_group_option"></label>
        </div>
        <div class="uimnote"><?php _e("Enable this setting to allow open-close group type creation of Groups from the site front end.",'profilegrid-front-end-group-creator');?></div>
      </div>
        
       <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Group creator become Manager','profilegrid-front-end-group-creator' ); ?>
        </div>
        <div class="uiminput">
           <input name="pm_enable_group_creator_become_manager" id="pm_enable_group_creator_become_manager" type="checkbox" <?php checked($dbhandler->get_global_option_value('pm_enable_group_creator_become_manager','0'),'1'); ?> class="pm_toggle" value="1" style="display:none;" />
          <label for="pm_enable_group_creator_become_manager"></label>
        </div>
        <div class="uimnote"><?php _e("Enable this setting to allow group creator become group manager",'profilegrid-front-end-group-creator');?></div>
      </div>  
 
      
       </div>
        <div class="buttonarea"> 
          <a href="admin.php?page=pm_settings">
        <div class="cancel">&#8592; &nbsp;
          <?php _e('Cancel','profilegrid-front-end-group-creator');?>
        </div>
        </a>
        <?php wp_nonce_field('save_front_end_groups_settings'); ?>
        <input type="submit" value="<?php _e('Save','profilegrid-front-end-group-creator');?>" name="submit_settings" id="submit_settings" />
        <div class="all_error_text" style="display:none;"></div>
      </div>
    </div>
   
  </form>
</div> <?php 
}
?>