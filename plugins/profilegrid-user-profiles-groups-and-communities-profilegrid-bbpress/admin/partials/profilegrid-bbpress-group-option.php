<div class="uimrow">
       <div class="uimfield">
         <?php _e( 'Enable Forums Tab','profilegrid-bbpress' ); ?>
       </div>
       <div class="uiminput">
         <input name="group_options[bbpress_enable_tab]" id="bbpress_enable_tab" type="checkbox"  class="pm_toggle" value="1" style="display:none;" <?php if(!empty($group_options) && isset($group_options['bbpress_enable_tab']) && $group_options['bbpress_enable_tab']==1){ echo "checked";}?>/>
         <label for="bbpress_enable_tab"></label>
       </div>
         <div class="uimnote"><?php _e('Display Forums tab in user profile area for members of this group.','profilegrid-bbpress');?></div>
</div>

<div class="uimrow">
       <div class="uimfield">
         <?php _e( 'Member Can Create New Topics','profilegrid-bbpress' ); ?>
       </div>
       <div class="uiminput">
         <input name="group_options[bbpress_create_topics]" id="bbpress_create_topics" type="checkbox"  class="pm_toggle" value="1" style="display:none;" <?php if(!empty($group_options) && isset($group_options['bbpress_create_topics']) && $group_options['bbpress_create_topics']==1){ echo "checked";}?>/>
         <label for="bbpress_create_topics"></label>
       </div>
         <div class="uimnote"><?php _e('Allow members of this group to start new forum topics.','profilegrid-bbpress');?></div>
</div>

<div class="uimrow">
       <div class="uimfield">
         <?php _e( 'Member Can Create New Replies','profilegrid-bbpress' ); ?>
       </div>
       <div class="uiminput">
         <input name="group_options[bbpress_create_replies]" id="bbpress_create_replies" type="checkbox"  class="pm_toggle" value="1" style="display:none;" <?php if(!empty($group_options) && isset($group_options['bbpress_create_replies']) && $group_options['bbpress_create_replies']==1){ echo "checked";}?>/>
         <label for="bbpress_create_replies"></label>
       </div>
         <div class="uimnote"><?php _e('Allow members of this group to reply to topics in forums.','profilegrid-bbpress');?></div>
</div>