<?php  
$dbhandler = new PM_DBhandler;
$pm_activator = new Profile_Magic_Activator;
$pmrequests = new PM_request;
$path =  plugin_dir_url(__FILE__);
$user_info = get_userdata($uid);
 $current_user = wp_get_current_user();
$status = $this->pg_get_user_status($uid);
$appearance_time = $dbhandler->get_global_option_value('pm_profile_status_appearance_time','0');
if(isset($status))
{
    $laststaus = count($status)-1;
    $thread_timestamp = human_time_diff(strtotime($status[$laststaus]->status_date), strtotime(current_time('mysql')));
}
else
{
    $thread_timestamp = '';
}
?>
   <div class="pm-status-popup-mask" style="display:none;"></div>
<div id="pm-view-status-dialog" style="display:none;">
 
    <div class="pm-status-popup-container pm-view-status-container pm-radius5">
      <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
          <div class="pg-view-status-profile pm-profile-image"><?php echo get_avatar($user_info->user_email,50,'',false,array('class'=>'pm-user','force_display'=>true));?></div>
          <div class="pg-view-status-name"><?php echo $pmrequests->pm_get_display_name($uid);?></div>
          <div class="pg-view-status-time"><?php echo $thread_timestamp.' '.__('ago','profilegrid-user-profile-status') ;?></div>
          <div></div>
          <div class="pm-popup-close pm-difr <?php if($appearance_time==0){echo 'pmstatus_popup_close';} ?>">
              <img src="<?php echo $path;?>images/popup-close.png" height="24px" width="24px">
          </div>
      </div>
      <div class="pm-view-status-slider pm-dbfl pm-bg pm-pad10"> 
         <ul id="pg-status-slider" class="<?php if($appearance_time==0){echo 'pg-status-container';} ?>">
             <?php foreach($status as $slide):
                 $seen = $this->pm_status_seen_by_id($slide->id);
                 ?>
             <li class="<?php if($appearance_time==0){echo 'pgStatusSlides fade';} ?>" data-statusid='<?php echo $slide->id;?>' data-statusuid='<?php echo $uid;?>' data-uid='<?php echo $current_user->ID;?>'>
                 <div class="pg-status-slide">
                     <?php 
                     if($slide->status_type=='image')
                     {
                         $bg_src = wp_get_attachment_image_src($slide->status_image,array(300,300),false);
                         ?>
                         <div class="pg-status-slide-image" style="background:url(<?php echo $bg_src[0]; ?>)"></div>
                         <?php
                     }
                     else
                     {
                         $length = strlen($slide->status_text);
                         if($length < 30) {
                             $font_size = '70px';
                         }else if($length < 40) {
                              $font_size = '60px';
                         }else if($length < 30) {
                              $font_size = '70px';
                         }
                         else if($length < 70) {
                              $font_size = '30px';
                         } 
                         else if($length < 90) {
                              $font_size = '25px';
                         }
                         else if($length < 100) {
                               $font_size = '22px';
                         } else  {
                               $font_size = '20px';
                         } 
                        
                         
                         echo '<div class="pg-status-slide-text" style="color:'.$slide->text_color.'; background-color:'.$slide->background_color.'; font-size:'.$font_size.';">'. $slide->status_text.'</div>';
                     }
                     
                     ?>
                         
                    
                 </div>
         <?php if(!empty($seen)):
                    $i = 0;
                    foreach($seen as $seen_user)
                    {
                        $check_user = get_user_by('ID',$seen_user->viewer_uid);
                        if($check_user)
                        {
                            $i++;
                        }
                    }
                    $count_seen = $i;
                 ?>
                 
             <div class="pg-status-seen"><i class="fa fa-eye" aria-hidden="true"></i><?php echo $count_seen; ?></div>
               <?php endif;?> 
 <?php if($slide->status_type=='image'): ?>
                 <div class="pg-status-image-caption"><?php echo $slide->image_caption; ?></div>
                 <?php endif;?>
                 <div class="pg-status-user-seen" style="display:none;">
               
               <div class="pg-status-user-seen-head"><i class="fa fa-eye" aria-hidden="true"></i><?php echo __('Seen by ','profilegrid-user-profile-status').$count_seen; ?></div>
                     <?php 
                     if(!empty($seen))
                     {
                        foreach($seen as $seen_user)
                        {
                            $check_user = get_user_by('ID',$seen_user->viewer_uid);
                            if($check_user)
                            {
                            ?>
                        <div class='pg-status-viewer-detail'>
                            <div class="pg-status-viewer-profile-image"><?php echo get_avatar($seen_user->viewer_uid,30,'',false,array('class'=>'pm-user','force_display'=>true));?></div>
                            <div class="pg-status-viewer-name"><?php echo $pmrequests->pm_get_display_name($seen_user->viewer_uid);?></div>
                             <div class="pg-status-viewer-time"><?php echo human_time_diff(strtotime($seen_user->viewer_time), strtotime(current_time('mysql'))).' '.'ago';?></div>
                        </div>
                            <?php
                            }
                        }
                     }
                     
                     
                     ?>
                 </div> 
                 <?php if(isset($current_user->ID) && $current_user->ID==$uid):?>
                 <div class="pg-status-delete">
                     <div class="pg-status-delete-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#fff" viewBox="0 0 24 24"><path d="M0 0h24v24H0z" fill="none"/><path d="M6 10c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm12 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm-6 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg></div>
                     <div class="pg-status-delete-button" style="display: none;" onclick="pg_delete_user_status(<?php echo $slide->id;?>)"><?php _e('Delete','profilegrid-user-profile-status');?></div>
                 </div>
                 <?php endif;?>
             </li>
             
             <?php endforeach;?>
             <?php
             $count = 0;
             if(isset($status)&& is_array($status))
             {
                 $count = count($status);
             }
             if($appearance_time==0 && $count>1): ?>
             <a class="pg_status_prev" onclick="plusUserStatus(-1)">&#10094;</a>
             <a class="pg_status_next" onclick="plusUserStatus(1)">&#10095;</a>
             <?php endif;?>
        </ul>
          
        
          
          
        
       
      </div>
    </div>
    
    
    
</div>
