<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$labels = $dbhandler->get_all_result('PROLABELS');
?>
<div class="uimrow" id="notification">
       <div class="uimfield">
         <?php _e( 'Profile Labels','profilegrid-user-profile-status' ); ?>
       </div>
       <div class="uiminput">
           
        <select name="group_options[pm_user_label][]" id="pm_dashboard_user_label" multiple style="width: 100%">
           <option value=""><?php _e('Select Label(s)','profilegrid-user-profile-status');?></option>
           <?php
                         foreach($labels as $label)
                         {?>
           <option value="<?php echo $label->id;?>" data-border_color="<?php echo $label->border_color;?>" data-fill_color="<?php echo $label->fill_color;?>" <?php if(!empty($group_options) && isset($group_options['pm_user_label']) && in_array($label->id,$group_options['pm_user_label'])) echo 'selected'; ?>><?php echo $label->label_title; ?></option>
           <?php }
                         ?>
        </select>  
       </div>
         <div class="uimnote"><?php _e('Select Profile Labels that will automatically get assigned to all members of this Group.','profilegrid-user-profile-status');?></div>
</div>