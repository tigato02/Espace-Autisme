<?php  
$user_info = wp_get_current_user();
            $path = plugin_dir_url(__FILE__);
            ?>
<div class="pm-popup-mask"></div>
             <div id="pm-change-status-dialog" style="display:none;">                 
    <div class="pm-popup-container pm-update-status-container pm-radius5">
      <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
        <?php _e('Add Status','profilegrid-user-profile-status');?>
          <div class="pm-popup-close pm-difr" onclick="pg_reset_status_form()">
              <img src="<?php echo $path;?>images/popup-close.png" height="24px" width="24px">
          </div>
      </div>
      <div class="pm-add-status-form pm-dbfl pm-bg pm-pad10"> 
         
        <div class="pm-popup-action">
          
            <form id="add_status_form" method="post" enctype="multipart/form-data" action="" onsubmit="return pg_validate_user_status()">
                <input type="hidden" name="status_uid" id="status_uid" value="<?php echo esc_attr($user_info->ID); ?>" />
                <input type="hidden" name="text_color" id="text_color" value="#ffffff" />
                        
                <div class="pg-status-form-options" id="pg-status-text-options"  style="display:none">
                    <div class="pmrow"> 
                            <div class="pm-status-field">                           
                                <textarea class="form-control" cols="40" id="status_text" name="status_text" placeholder="<?php _e('Write something here... ','profilegrid-user-profile-status');?>" rows="10" maxlength="480" style="background-color:#FD6D6D; "></textarea>
                                <div class="errortext" style="display:none;"></div>
                            </div>
                      
                    </div>
                     <div class="pmrow">        
                        <div class="pg-add-status-bg-wrap">
                            <div class="pg-status-background"><input title="" type="radio" class="" id="background_color_BitterSweet" name="background_color" value="#FD6D6D" checked><label class="pg-status-bg pg-BitterSweet" for="background_color_BitterSweet"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="background_color-spectra" name="background_color" value="#304D50"><label class="pg-status-bg pg-spectra" for="background_color-spectra"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-luxor-gold" name="background_color" value="#9D822F"><label class="pg-status-bg pg-luxor-gold" for="pg-luxor-gold"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-flamingo" name="background_color" value="#EB5818"><label class="pg-status-bg pg-flamingo" for="pg-flamingo"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-anakiwa" name="background_color" value="#8DE4FF"><label class="pg-status-bg pg-anakiwa" for="pg-anakiwa"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-deluge" name="background_color" value="#7D5BA6"><label class="pg-status-bg pg-deluge" for="pg-deluge"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-de-york" name="background_color" value="#89CE94"><label class="pg-status-bg pg-de-york" for="pg-de-york"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-san-juan" name="background_color" value="#324376"><label class="pg-status-bg pg-san-juan" for="pg-san-juan"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-marzipan" name="background_color" value="#F5DD90"><label class="pg-status-bg pg-marzipan" for="pg-marzipan"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-tan-hide" name="background_color" value="#F68E5F"><label class="pg-status-bg pg-tan-hide" for="pg-tan-hide"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-camarone" name="background_color" value="#c33737"><label class="pg-status-bg pg-camarone" for="pg-camarone"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-green" name="background_color" value="#007C10"><label class="pg-status-bg pg-green" for="pg-green"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-cornflower-blue" name="background_color" value="#6195ED"><label class="pg-status-bg pg-cornflower-blue" for="pg-cornflower-blue"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-ship-cove" name="background_color" value="#7392B7"><label class="pg-status-bg pg-ship-cove" for="pg-ship-cove"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-mona-lisa" name="background_color" value="#FFA69E"><label class="pg-status-bg pg-mona-lisa" for="pg-mona-lisa"></label></div>
                            <div class="pg-status-background"><input title="" type="radio" class="" id="pg-strikemaster" name="background_color" value="#996888"><label class="pg-status-bg pg-strikemaster" for="pg-strikemaster"></label></div>




                 

                               
                        </div>
                 
                </div>
                </div> 
                
                <div class="pg-status-form-options" id="pg-status-image-options">
                
                    <div class="pmrow"> 
                            <div class="pm-status-field">
                                 <textarea class="form-control" cols="40" id="image_caption" name="image_caption" placeholder="<?php _e('Write Caption here... ','profilegrid-user-profile-status');?>" rows="10"></textarea>
                                <div class="errortext" style="display:none;"></div>
                            </div>
                    </div>    
                    <div class="pg-status-file-upload">
                            <div class="pg-choose-status-image">
                                <div class="pg-file-select-button pm-bg" id="pg-fileName">Choose File</div>
                                <div class="pg-file-select-name" id="pg-noFile">No file chosen...</div>
                                 <input type="file" name="status_image" id="status_image" />
                                <div class="errortext" style="display:none;"></div>

                            </div>
                        </div> 
                </div>  
                
                <div class="pmrow">        
                        <div class="pg-add-status-bg-wrap">
                                <div class="pg-status-type"><input title="" type="radio" class="" id="status_type_image" name="status_type" value="image" checked><label for="status_type_image"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/><path d="M0 0h24v24H0z" fill="none"/></svg><?php _e('Add Photo','profilegrid-user-profile-status');?></label></div>
                                <div class="pg-status-type"><input title="" type="radio" class="" id="status_type_text" name="status_type" value="text"><label for="status_type_text"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M5 17v2h14v-2H5zm4.5-4.2h5l.9 2.2h2.1L12.75 4h-1.5L6.5 15h2.1l.9-2.2zM12 5.98L13.87 11h-3.74L12 5.98z"/><path d="M0 0h24v24H0z" fill="none"/></svg><?php _e('Add Text','profilegrid-user-profile-status');?></label></div>

                                <div class="pg-status-update"><button type="submit" id="add_status" name="add_status" class="btn btn-primary"><?php _e('Update','profilegrid-user-profile-status');?></button></div>
                 
                        </div>
                 
                </div>
     
            </form>
           
          
          
        </div>
       
      </div>
    </div>
  </div>