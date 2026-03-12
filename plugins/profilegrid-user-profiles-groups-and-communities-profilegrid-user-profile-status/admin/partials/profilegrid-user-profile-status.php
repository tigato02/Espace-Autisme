<?php
$dbhandler = new PM_DBhandler;
$pm_activator = new Profile_Magic_Activator;
$pmrequests = new PM_request;
$textdomain = $this->profile_magic;
$path =  plugin_dir_url(__FILE__);
$identifier = 'PROLABELS';
$id = filter_input(INPUT_GET, 'id');
if($id==false || $id==NULL)
{
    $id=0;
}
else
{
    $row = $dbhandler->get_row($identifier,$id);
}
if(filter_input(INPUT_POST,'submit_label'))
{
	$retrieved_nonce = filter_input(INPUT_POST,'_wpnonce');
	if (!wp_verify_nonce($retrieved_nonce, 'save_pm_add_profile_label' ) ) die( __('Failed security check','profilegrid-user-profile-status') );
	$label_id = filter_input(INPUT_POST,'label_id');
	$exclude = array("_wpnonce","_wp_http_referer","submit_label","label_id");
	$post = $pmrequests->sanitize_request($_POST,$identifier,$exclude);
	if($post!=false)
	{
		foreach($post as $key=>$value)
		{
		  $data[$key] = $value;
		  $arg[] = $pm_activator->get_db_table_field_type($identifier,$key);
		}
	}
	if($label_id==0)
	{
	    $dbhandler->insert_row($identifier, $data,$arg);
	}
	else
	{
		$dbhandler->update_row($identifier,'id',$label_id,$data,$arg,'%d');	
	}
	
	wp_redirect( esc_url_raw('admin.php?page=pm_profile_labels_menu') );exit;
}
?>
<div class="uimagic">
  <form name="pm_add_profile_label" id="pm_add_profile_label" method="post">
    <!-----Dialogue Box Starts----->
    <div class="content">
      <?php if($id==0): ?>
      <div class="uimheader">
        <?php _e( 'New Label','profilegrid-user-profile-status' ); ?>
      </div>
      <?php else: ?>
      <div class="uimheader">
        <?php _e( 'Edit Label','profilegrid-user-profile-status' ); ?>
      </div>
      <?php endif; ?>
      <div class="uimsubheader">
        <?php
		//Show subheadings or message or notice
		?>
      </div>
      <div class="uimrow">
        <div class="uimfield">
          <?php _e('Title','profilegrid-user-profile-status');?>
          <sup>*</sup></div>
        <div class="uiminput pm_required">
          <input type="text" name="label_title" id="label_title" value="<?php if(!empty($row)) echo esc_attr($row->label_title); ?>" />
          <div class="errortext"></div>
        </div>
        <div class="uimnote"><?php _e('Enter the title of the Profile Label. This will appear inside the Label on user profiles.','profilegrid-user-profile-status');?></div>
      </div>      
     
      
      <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Description','profilegrid-user-profile-status' ); ?>
        </div>
        <div class="uiminput">
          <?php
	   if(!empty($row))
	   {
	  	 $label_desc =  $row->label_desc;
	   }
	   else {$label_desc ='';}
	   $settings = array(
    'wpautop' => false,
    'media_buttons' => true,
    'textarea_name' => 'label_desc',
    'textarea_rows' => 20,
    'tabindex' => '',
    'tabfocus_elements' => ':prev,:next', 
    'editor_css' => '', 
    'editor_class' => '',
    'teeny' => false,
    'dfw' => false,
    'tinymce' => true, // <-----
    'quicktags' => true
);
	  
	  
	    wp_editor( $label_desc, 'label_desc',$settings);
		?>
          <div class="errortext"></div>
        </div>
        <div class="uimnote"><?php _e('Enter the description of the Profile Label. This will appear when users hover over the Profile Label.','profilegrid-user-profile-status');?></div>
      </div>
      
       <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Border Color','profilegrid-user-profile-status' ); ?>
        </div>
        <div class="uiminput">
         <input type="text" name="border_color" id="border_color" class="pm_color_input" value="<?php if(!empty($row)) echo esc_attr($row->border_color); ?>" />
          <div class="errortext"></div>
        </div>
        <div class="uimnote"><?php _e('Select the border color for the label. The title within the label will also display in this color.','profilegrid-user-profile-status');?></div>
      </div>
        
         <div class="uimrow">
        <div class="uimfield">
          <?php _e( 'Fill Color','profilegrid-user-profile-status' ); ?>
        </div>
        <div class="uiminput">
         <input type="text" name="fill_color" id="fill_color" class="pm_color_input" value="<?php if(!empty($row)) echo esc_attr($row->fill_color); ?>" />
          <div class="errortext"></div>
        </div>
        <div class="uimnote"><?php _e('Select the Fill color for the label. The space inside the label border, excluding the text, will display in this color.','profilegrid-user-profile-status');?></div>
      </div>
      
     
      <div class="buttonarea"> <a href="admin.php?page=pm_profile_labels_menu">
        <div class="cancel">&#8592; &nbsp;
          <?php _e('Cancel','profilegrid-user-profile-status');?>
        </div>
        </a>
        <input type="hidden" name="label_id" id="label_id" value="<?php echo $id;?>" />
        <?php wp_nonce_field('save_pm_add_profile_label'); ?>
        <input type="submit" value="<?php _e('Save','profilegrid-user-profile-status');?>" name="submit_label" id="submit_label" onClick="return add_group_validation()"  />
        <div class="all_error_text" style="display:none;"></div>
        <div class="user_name_error" style="display:none;"></div>
      </div>
    </div>
  </form>
</div>