<div class="uimrow" id="group_field_options_html">
        <div class="uimfield">
          <?php _e( 'Custom Group Fields:', 'profilegrid-custom-group-fields' ); ?>
        </div>
        <div class="uiminput">
         <input name="group_options[group_fields_option]" id="group_fields_option" type="checkbox"  class="pm_toggle" value="1" style="display:none;"  onClick="pm_show_hide(this,'group_fields_option_html')" <?php if(!empty($group_options) && isset($group_options['group_fields_option']) && $group_options['group_fields_option']==1){ echo "checked";}?>/>
         <label for="group_fields_option"></label>
       </div>
         <div class="uimnote"><?php _e('Turn on customized Group fields options for this group.','profilegrid-custom-group-fields');?></div>
</div>   

<div class="childfieldsrow" id="group_fields_option_html" style=" <?php if(!empty($group_options) && isset($group_options['group_fields_option']) && $group_options['group_fields_option']=='1'){echo 'display:block;';} else { echo 'display:none;';} ?>">
       
        <div class="uimrow">
            <div class="uimfield">
          <?php _e( 'Add Fields:', 'profilegrid-custom-group-fields' ); ?>
        </div>
            
            <div class="uiminput">
         <ul  class="uimradio" id="group_option_ul_li_field">
              <?php
                if(!empty($group_options) && !empty($group_options['group_option_label'])&& !empty($group_options['group_option_value']))
                {  
                   
                   foreach($group_options['group_option_label'] as $label_key=>$label_value)
                       {
                 
                           foreach($group_options['group_option_value'] as $value_key=>$value)
                              {
                                      if($label_value=='chl_field' && $value=='chl_group') continue;
                                     
                                      if($value_key==$label_key){
                                          if($label_value!='' && $value==''||$label_value=='' && $value!=''|| $label_value!='' && $value!=''){
                                      ?>
        
             <li   class="pm_radio_option_field" id="pg_remove_group_fields">
                                   <input type="text" name="group_options[group_option_label][]" placeholder="<?php _e('Field Label','profilegrid-custom-group-fields');?>" value="<?php if (!empty($label_value)) echo esc_attr($label_value); ?>">
                                 <span class="pm_remove_field" onClick="remove_pm_group_option(this)"><?php _e('Delete','profilegrid-custom-group-fields');?></span>
                                 <textarea name="group_options[group_option_value][]"  placeholder="<?php _e('Field Value','profilegrid-custom-group-fields');?>"><?php if (!empty($value)) echo esc_attr($value); ?></textarea>

                             </li>
                                      <?php
                              }
                            }  
                         }
                   }
                }
		else
		{
			 ?>                
                                            
                                            


              <li  class="pm_radio_option_field" id="pg_remove_group_fields">
                  <input type="text" name="group_options[group_option_label][]" placeholder="<?php _e('Field Label','profilegrid-custom-group-fields');?>" value="<?php if(!empty($label_value)) echo esc_attr($label_value); ?>">
                <span class="pm_remove_field" onClick="remove_pm_group_option(this)"><?php _e('Delete','profilegrid-custom-group-fields');?></span>
                <textarea name="group_options[group_option_value][]" placeholder="<?php _e('Field Value','profilegrid-custom-group-fields');?>" ><?php if(!empty($value)) echo esc_attr($value); ?></textarea>
                     
                </li>
               
         
     
         
              <?php
		}
	  ?>
         </ul>
         
        <ul class="uimradio" id="pm_group_field_other_option_html">
            <li class="pg-add-field"><input type="button" value="<?php _e('Click to add option','profilegrid-custom-group-fields');?>" placeholder="<?php _e('Click to add option','profilegrid-custom-group-fields');?>" class="button pm_click_add_option" maxlength="0" onClick="add_pm_group_option()" onKeyUp="add_pm_group_option()"></li>
      <?php if(!empty($group_options) && !empty($group_options['group_option_label']) && in_array('chl_field',$group_options['group_option_label'])) 
      if(!empty($group_options) && !empty($group_options['group_option_value']) && in_array('chl_group',$group_options['group_option_value'])){ ?> 
        <li  class="pm_radio_option_field" id="pg_remove_group_fields">
          <input type="text" name="optionlabel[]" id="optionlabel[]" value="<?php _e('Their answer','profilegrid-custom-group-fields');?>" disabled>
          <input type="hidden" name="group_options[group_option_label][]" id="group_options[group_option_label][]" value="chl_field" />
           <span class="removefield" onClick="remove_pm_group_option(this)"><?php _e('Delete','profilegrid-custom-group-fields');?></span>
          <input type="text" name="optionvalue[]" id="optionvalue[]" value="<?php _e('Their answer','profilegrid-custom-group-fields');?>" disabled>
          <textarea name="group_options[group_option_value][]" id="group_options[group_option_value][]" value="chl_group"  ></textarea>
         

            </li>
      <?php }//end if ?>
      </ul>
                </div>
              <div class="uimnote"><?php _e('Add custom fields with labels and values here. To append a new field, press Click to add more.','profilegrid-custom-group-fields');?></div>
        </div>

      </div>



