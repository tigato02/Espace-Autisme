<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
?>
<div class="pmagic">
<!-----Form Starts----->
<form class="pmagic-form pm-dbfl" method="post" action="" id="pm_add_wall_post" name="pm_add_wall_post"  enctype="multipart/form-data" onsubmit="return profile_magic_wallpost_validation()">
      
      <div class="pmrow">        
        <div class="pm-col">
        <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                    <label for="wall_description"><?php _e('Description','profilegrid-group-wall');?></label>
              </div>
              <div class="pm-field-input">
                  <?php wp_editor('', 'wall_description',$settings);?>                
                  <div class="errortext">
                      <?php if(isset($wall_error))echo $wall_error;?>
                  </div>
              </div>
            </div>
        </div>
     
      <?php if($dbhandler->get_global_option_value('pm_wall_feature_image','0')==1):?>
       <div class="pmrow">        
        <div class="pm-col">
        <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                <label for="wall_image"><?php _e('Image','profilegrid-group-wall');?></label>
            </div>
            <div class="pm-field-input pm_fileinput">
               <div class="pm_repeat">
                 <input title="" type="file" class="" id="" name="wall_image" data-filter-placeholder="" />
                  <div class="errortext" style="display:none;"></div>
               </div>
            </div>             
            </div>
        </div>
      <?php endif;?>
     <div class="pmrow">        
        <div class="pm-col">
        <div class="pm-form-field-icon"></div>
            <div class="pm-field-lable">
                <label for="select_group"><?php _e('Select Group(s)','profilegrid-group-wall');?></label>
            </div>
            <div class="pm-field-input pm_fileinput pm_select_required">
               
                <select name="pm_accessible_groups[]" id="pm_accessible_groups" multiple>
                    <?php
                    foreach($available_group_ids as $gid)
                    {
                        $group_name = $dbhandler->get_value('GROUPS','group_name',$gid);
                        echo '<option value="'.$gid.'">'.$group_name.'</option>';
                    }
                    ?>
                </select>
                  <div class="errortext" style="display:none;"></div>
                  <div class="errortext">
                      <?php if(isset($group_error))echo $group_error;?>
                  </div>
               
            </div>             
            </div>
        </div>
        <?php do_action('pg_gorup_wall_post_additional_options') ?>
      <div class="all_errors" style="display:none;"></div>
        <div class="buttonarea pm-full-width-container">
            <input type="hidden" id="redirectgid" name="redirectgid" value="<?php echo $redirectgid; ?>" />
           <input type="submit" value="<?php _e('Submit','profilegrid-group-wall');?>" name="pg_wall_submit" />
           <input type="submit" value="<?php _e('Cancel','profilegrid-group-wall');?>" name="pg_wall_cancel"/>
		<?php wp_nonce_field( 'pg_wall_post' ); ?>
    </div>
  </form>
</div>
