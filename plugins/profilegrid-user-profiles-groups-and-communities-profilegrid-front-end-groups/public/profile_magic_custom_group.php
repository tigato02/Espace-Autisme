<?php
$dbhandler = new PM_DBhandler;
$pm_activator = new Profile_Magic_Activator;
$pmrequests = new PM_request;
$basicfunctions = new Profile_Magic_Basic_Functions($this->profilegrid_front_end_groups, $this->version);
$leader='';
$path =  plugin_dir_url(__FILE__);
$identifier = 'GROUPS';
$group_options = array();
$uid = get_current_user_id();

if(filter_input(INPUT_POST,'submit_group'))
{
        $uid = get_current_user_id();
	$retrieved_nonce = filter_input(INPUT_POST,'_wpnonce');
	if (!wp_verify_nonce($retrieved_nonce, 'save_pm_add_group' ) ) die( 'Failed security check' );
	$groupid = filter_input(INPUT_POST,'group_id');
	$exclude = array("_wpnonce","_wp_http_referer","submit_group","group_id");
	$post = $pmrequests->sanitize_request($_POST,$identifier,$exclude);
	if($post!=false)
	{
		if(!isset($post['is_group_limit'])) $post['is_group_limit'] = 0;
		if(!isset($post['is_group_leader'])) $post['is_group_leader'] = 0;
		if(!isset($post['show_success_message'])) $post['show_success_message'] = 0;
		if(isset($post['group_icon']))
                 {
                    $filefield = $_FILES['group_icon'];
                    $allowed_ext ='jpg|jpeg|png|gif';

                    $attachment_id = $pmrequests->make_upload_and_get_attached_id($filefield,$allowed_ext);
                    $post['group_icon']=$attachment_id ;
                }
                
		foreach($post as $key=>$value)
		{
		  $data[$key] = $value;
		  $arg[] = $pm_activator->get_db_table_field_type($identifier,$key);
		}
                $data['associate_role']= 'subscriber';
	}
        
	if($groupid==0)
	{
	    $gid = $dbhandler->insert_row($identifier, $data,$arg);
            $group_type = $pmrequests->profile_magic_get_group_type($gid);  
            //$pmrequests->profile_magic_join_group_fun($uid,$gid,$group_type);
            
            $section_data = array('gid'=>$gid,'section_name'=>'default','ordering'=>$gid);
            $section_arg = array('%d','%s','%d');
            $sid = $dbhandler->insert_row('SECTION', $section_data,$section_arg);
            $lastrow = $dbhandler->pm_count('FIELDS');
            $lastrow = $dbhandler->get_all_result('FIELDS','field_id',1,'var',0,1,'field_id','DESC');
            $ordering = $lastrow + 1;
            $field_option = 'a:15:{s:17:"place_holder_text";s:0:"";s:19:"css_class_attribute";s:0:"";s:14:"maximum_length";s:0:"";s:13:"default_value";s:0:"";s:12:"first_option";s:0:"";s:21:"dropdown_option_value";s:0:"";s:18:"radio_option_value";a:1:{i:0;s:0:"";}s:14:"paragraph_text";s:0:"";s:7:"columns";s:0:"";s:4:"rows";s:0:"";s:18:"term_and_condition";s:0:"";s:18:"allowed_file_types";s:0:"";s:12:"heading_text";s:0:"";s:11:"heading_tag";s:2:"h1";s:5:"price";s:0:"";}';
            $field_data = array('field_name'=>'User Email','field_type'=>'user_email','field_options'=>$field_option,'field_icon'=>0,'associate_group'=>$gid,'associate_section'=>$sid,'show_in_signup_form'=>1,'is_required'=>1,'ordering'=>$ordering,'field_key'=>'user_email');
            $field_arg = array('%s','%s','%s','%d','%d','%d','%d','%d','%d','%s');
            $newgid = $dbhandler->insert_row('FIELDS', $field_data,$field_arg);
            
            do_action('ProfileGrid_after_create_group',$gid);
            $pmrequests->profile_magic_join_group_fun($uid,strval($gid),'open');
	}
        
	$redirect_url = $pmrequests->profile_magic_get_frontend_url('pm_groups_page','');
	wp_redirect($redirect_url);
}


?>

<div class="pmagic">
    <form class="pmagic-form pm-dbfl  " name="pm_add_group" id="pm_add_group" method="post" onsubmit="return profile_magic_frontend_group_validation()" enctype="multipart/form-data">
    <!-----Dialogue Box Starts----->
     
    <div class="content">
      <fieldset id="fieldset_12">
          <legend><?php _e( 'Create Group','profilegrid-front-end-group-creator' ); ?></legend>
      <div class="pmrow">
        <div class="pm-col">
             <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                <label for="group_name"><?php _e('Group Name','profilegrid-front-end-group-creator');?><sup class="pm_estric">*</sup></label>
            </div>
          
        <div class="pm-field-input pm_required">
          <input type="text" class="" name="group_name" id="group_name" value="" />
          <div class="errortext" style="display:none;"></div>
        </div>
      </div>
      </div>  
          
        <?php 
            $enable_open_close_group_option  = $dbhandler->get_global_option_value('pm_enable_open_close_group_option','0');
            if($enable_open_close_group_option!=0)
            {
        ?>
          
        <div class="pmrow">
            <div class="pm-col">
                <div class="pm-form-field-icon"></div>
                <div class="pm-field-lable">
                    <label><?php _e( 'Group Type:','profilegrid-front-end-group-creator' ); ?></label>
                </div>
                <div class="pm-field-input">
                    <div class="pmradio">
                        <div class="pm-radio-option">
                            <input type="radio" name="group_options[group_type]" id="group_type_open" value="open" checked="checked" />
                            <?php _e('Open','profilegrid-front-end-group-creator' ); ?>
                        </div>
                        <div class="pm-radio-option">
                           <input type="radio" name="group_options[group_type]" id="group_type_closed" value="closed" />
                           <?php _e('Closed','profilegrid-front-end-group-creator' ); ?>
                        </div>
                    </div>
                   <div class="errortext" style="display:none;"></div>
                </div>
           </div>
      </div>    
               
        <?php } ?>      
       
      <div class="pmrow">
       <div class="pm-col">
             <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                <label for="group_desc"><?php _e( 'Group Description:','profilegrid-front-end-group-creator' ); ?></label>
            </div>
        
         <div class="pm-field-input">
           <textarea name="group_desc" id="group_desc"> </textarea>
          <div class="errortext" style="display:none;"></div>
        </div>
      </div>
      </div>    
     
      <div class="pmrow">
          <div class="pm-col">
             <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                <label for="group_icon"><?php _e( 'Group Icon/ Badge','profilegrid-front-end-group-creator' ); ?></label>
            </div>
          <div class="pm-field-input">
           <input id="group_icon" type="hidden" name="group_icon" class="icon_id" value="" />
          <input id="group_icon_button" name="group_icon" class="button group_icon_button" type="file" value="" />
          <div class="errortext" style="display:none;"></div>
        </div>
      </div>
      </div>    
      
      <div class="pmrow">
          <div class="pm-col">
             <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                <label for="is_hide_group_card"><?php _e( 'Hide Group Card','profilegrid-front-end-group-creator' ); ?></label>
            </div>
             <div class="pm-field-input">
                 <input name="group_options[is_hide_group_card]" id="is_hide_group_card" type="checkbox"  value="1" >
          <div class="errortext" style="display:none;"></div>
        </div>
      </div>
      </div>  
        
       <div class="pmrow">
          <div class="pm-col">
             <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                <label for="is_group_limit"><?php _e( 'Membership Limit','profilegrid-front-end-group-creator' ); ?></label>
            </div>
             <div class="pm-field-input">
                 <input name="is_group_limit" id="is_group_limit" type="checkbox"  value="1" onClick="pm_group_option_showhide(this,'grouplimit_html')"/>
         <div class="errortext" style="display:none;"></div>
        </div>
      </div>
      </div>  
    
      <div id="grouplimit_html" style="display:none;">
       
          <div class="pmrow" id="pg_grouplimit_max_number">
          <div class="pm-col">
             <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                <label for="group_limit"><?php _e( 'Max no. of Members','profilegrid-front-end-group-creator' ); ?></label>
            </div>
             <div class="pm-field-input ">
                   <input type="number" name="group_limit" min="0" id="group_limit" value="" />
         <div class="errortext" style="display:none;"></div>
        </div>
      </div>
      </div>  
          
          <div class="pmrow pg-group-limit-message-editor" id="group_limit_message_html" >
          <div class="pm-col">
             <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                <label><?php _e( 'Limit Reached Message','profilegrid-front-end-group-creator' ); ?></label>
            </div>
             <div class="pm-field-input">
                   <?php  $group_limit_message = ''; wp_editor( $group_limit_message, 'group_limit_message');?>
             <div class="errortext" style="display:none;"></div>
        </div>
      </div>
      </div>    
      </div>
   
      <div class="pmrow" id="sucess_message">
          <div class="pm-col">
             <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                <label for="show_success_message"><?php _e( 'Display a Message after Registration','profilegrid-front-end-group-creator' ); ?></label>
            </div>
             <div class="pm-field-input">
                 <input name="show_success_message" id="show_success_message" type="checkbox"   value="1" <?php if(!empty($row) && $row->show_success_message==1){ echo "checked";}?> onClick="pm_group_option_showhide(this,'success_message_html')" />
         <div class="errortext" style="display:none;"></div>
        </div>
      </div>
      </div>   
       
       <div  id="success_message_html" style=" <?php if(!empty($row) && $row->show_success_message==1){echo 'display:block;';} else { echo 'display:none;';} ?>">
       
           <div class="pmrow pg-sucess-message-editor" >
          <div class="pm-col">
             <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                <label><?php _e( 'Success Message','profilegrid-front-end-group-creator' ); ?></label>
            </div>
             <div class="pm-field-input">
                   <?php  $success_message = ''; wp_editor( $success_message, 'success_message');?>
             <div class="errortext" style="display:none;"></div>
        </div>
      </div>
      </div>    
      </div>
           
     <?php do_action('pm_front_group_additional_fields');?>
      </fieldset>  
    
       
      
      <div class="buttonarea pm-full-width-container"> 
          <div class="all_errors" style="display:none;"></div>
        <?php
        $enable_group_creator_become_manager   =   $dbhandler->get_global_option_value('pm_enable_group_creator_become_manager','0');
        if($enable_group_creator_become_manager == 1 )
        {
            
            
            ?>
           <input type="hidden" name="is_group_leader" value="1" /> 
           <input type="hidden"  name="group_leaders[primary]" value="<?php echo $uid; ?>" />
          
          <?php
        }
       
        
        ?>
             
        <input type="hidden" name="group_id" id="group_id" value="0" />
        <?php wp_nonce_field('save_pm_add_group'); ?>
        <input type="submit" value="<?php _e('Save','profilegrid-front-end-group-creator');?>" name="submit_group" id="submit_group"   />
      </div>
    </div>
  </form>
</div>

