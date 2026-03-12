<?php

class Profilegrid_Group_Multi_Admins_Html_Creator {

    public function add_admin_in_group_cog_popup($id, $gid) {
         $pmrequests = new PM_request;
        $pm_manager_label = $pmrequests->pm_get_group_admin_label($gid);
        $path = plugins_url('../public/partials/images/popup-close.png', __FILE__);
        $user = get_user_by('ID', $id);
        ?>
        <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
            <?php printf(__("Add %s", 'profilegrid-multi-group-managers'),$pm_manager_label); ?>
            <div class="pm-popup-close pm-difr" onclick="pg_edit_popup_close()">
                <img src="<?php echo $path; ?>" height="24px" width="24px">
            </div>
        </div>
        <form action="<?php echo admin_url('admin-ajax.php'); ?>" method="post" name="pg_add_admin" id="pg_add_admin">
            <div class="pm-dbfl pm-pad10 pg-group-setting-popup-wrap">
                <div class="pmrow"> 
                    <div class="pm-dbfl pg-info-message">        

                        <?php
                       printf(__('You are about to make <strong>%s</strong> an %s  of this group.Do you wish to proceed?', 'profilegrid-multi-group-managers'), $user->user_login,$pm_manager_label);
                        ?>         

                    </div>
                </div>

            </div>

            <div class="pg-group-setting-popup-footer pm-dbfl">
                <div class="pg-group-setting-bt pm-difl"><a onclick="pg_add_group_admin_cog_item()"><?php _e('Add', 'profilegrid-multi-group-managers'); ?></a></div> 
                <div class="pg-group-setting-bt pg-group-setting-close-btn pm-difl"><a onclick="pg_edit_popup_close()" class="pm-remove"><?php _e('Cancel', 'profilegrid-multi-group-managers'); ?></a></div> 
            </div>
            <input type="hidden" name="action" id="action" value="pm_add_admin" />
            <input type="hidden" name="pm_admin_ids[]" id="action" value="<?php echo $id; ?>" />
            <?php wp_nonce_field('invite_pm_admin'); ?>
            <input type="hidden" id="gid" name="gid" value="<?php echo esc_attr($gid); ?>" />

        </form>
        <?php
    }

    public function add_admin_in_group_popup($gid) {
        
        $path = plugins_url('../public/partials/images/popup-close.png', __FILE__);
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
        $pm_manager_label = $pmrequests->pm_get_group_admin_label($gid);
        $row = $dbhandler->get_row('GROUPS', $gid);
        $leaders = maybe_unserialize($row->group_leaders);
        $secondary_admins = array_slice($leaders, 1);
        $get = array('gid' => $gid);
        $meta_query_array = $pmrequests->pm_get_user_meta_query($get);
        $users = $dbhandler->pm_get_all_users('', $meta_query_array, '', '', '', 'ASC', 'ID', $secondary_admins, array(), array());
        ?>
        <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
        <?php printf(__("Add %s", 'profilegrid-multi-group-managers'),$pm_manager_label); ?>
            <div class="pm-popup-close pm-difr" onclick="pg_edit_popup_close()">
                <img src="<?php echo $path; ?>" height="24px" width="24px">
            </div>
        </div>
        <form action="<?php echo admin_url('admin-ajax.php'); ?>" method="post" name="pg_add_admin" id="pg_add_admin">
            <div class="pm-dbfl pm-pad10 pg-group-setting-popup-wrap">
                <div class="pmrow"> 
                    <div class="pm-dbfl pg-info-message">        
        <?php
        
        printf(__('You can add upto <strong>5 %s</strong> to your group by entring their usernames below.', 'profilegrid-multi-group-managers'),$pm_manager_label);
        ?>         

                    </div>
                <div class="group-popup-container">
                    <div class="pm-field-input pm-pad10 pm-dbfl">
                        <div class="pm_repeat pm-pad10">
                            <div class="pg-add-admin-wrap">
                        <select name="pm_admin_ids[]" class="group_leader_secondary" multiple="multiple" required>
                            <?php  foreach ($users as $user):
                                $path =  plugin_dir_url(__FILE__);
                                $avatarid = $pmrequests->profile_magic_get_user_field_value($user->ID,'pm_user_avatar');
                                if(isset($avatarid) && $avatarid!='')
                                {
                                         $pm_avatar =  wp_get_attachment_url($avatarid);
                                         if(!empty($pm_avatar))
                                         {
                                                $default_avatar_path = $pm_avatar;	 
                                         }              
                                }
                                else
                                {
                                       $default_avatar_path = $path.'images/default-user.png';
                                } 
                                ?>
                                <option value="<?php echo $user->ID; ?>" data-img="<?php echo $default_avatar_path; ?>"><?php echo $user->user_login; ?></option>                
                            <?php endforeach; ?>
                        </select>
                            <div class="errortext" style="display:none;"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="pg-group-setting-popup-footer pm-dbfl">
                <div class="pg-group-setting-bt pm-difl"><a onclick="pg_add_group_admin()"><?php _e('Add', 'profilegrid-multi-group-managers'); ?></a></div> 
                <div class="pg-group-setting-bt pg-group-setting-close-btn pm-difl"><a onclick="pg_edit_popup_close()" class="pm-remove"><?php _e('Cancel', 'profilegrid-multi-group-managers'); ?></a></div> 
            </div>
            <input type="hidden" name="action" id="action" value="pm_add_admin" />
        <?php wp_nonce_field('invite_pm_admin'); ?>
            <input type="hidden" id="gid" name="gid" value="<?php echo esc_attr($gid); ?>" />

        </form>
        <?php
    }

    public function remove_admin_in_group_popup($id, $gid) {
        $pmrequests = new PM_request;
        $pm_manager_label = $pmrequests->pm_get_group_admin_label($gid);
        $path = plugins_url('../public/partials/images/popup-close.png', __FILE__);
        ($postid == 'failed') ? $title = __('Failed!', 'profilegrid-multi-group-managers') : $title = __('Confirm', 'profilegrid-multi-group-managers');
        ?>
        <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
        <?php echo $title; ?>
            <div class="pm-popup-close pm-difr" onclick="pg_edit_popup_close()">
                <img src="<?php echo $path; ?>" height="24px" width="24px">
            </div>
        </div>
        <form action="<?php echo admin_url('admin-ajax.php'); ?>" method="post" name="pg_remove_admin" id="pg_remove_admin">
            <div class="pm-dbfl pm-pad10 pg-group-setting-popup-wrap">  
                <div class="pmrow">        
                    <div class="pm-col">
        <?php
        $user = get_user_by('ID', $id);
        printf(__('You are going to remove <strong>%s</strong> from the Group %s List. The user will still remain a member of the group. Do you wish to proceed?', 'profilegrid-multi-group-managers'), $user->user_login,$pm_manager_label);
        ?>         
                    </div>
                </div>
            </div>

            <div class="pg-group-setting-popup-footer pm-dbfl">
                <div class="pg-group-setting-bt pm-difl"><a onclick="pm_remove_admin_from_group()"><?php _e('Remove', 'profilegrid-multi-group-managers'); ?></a></div> 
                <div class="pg-group-setting-bt pg-group-setting-close-btn pm-difl"><a class="pm-remove" onclick="pg_edit_popup_close()"><?php _e('Cancel', 'profilegrid-multi-group-managers'); ?></a></div> 
            </div>
            <input type="hidden" name="action" id="action" value="pm_remove_admin" />
        <?php wp_nonce_field('remove_pm_admin_from_group'); ?>
            <input type="hidden" id="user_id" name="user_id" value="<?php echo esc_attr($id); ?>" />
            <input type="hidden" id="gid" name="gid" value="<?php echo esc_attr($gid); ?>" />
        </form>
        <?php
    }

    public function send_message_to_admin_popup($post_id, $gid) {
        $pm_request = new PM_request;
        $path = plugins_url('../public/partials/images/popup-close.png', __FILE__);
        $author_id = $post_id;
        $username = $pm_request->profile_magic_get_user_field_value($author_id, 'user_login');
        $display_name = $pm_request->pm_get_display_name($author_id);
        ?>
        <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
        <?php _e("New Message", 'profilegrid-multi-group-managers'); ?>
            <div class="pm-popup-close pm-difr" onclick="pg_edit_popup_close()">
                <img src="<?php echo $path; ?>" height="24px" width="24px">
            </div>
        </div>
        <form action="<?php echo admin_url('admin-ajax.php'); ?>" method="post" name="pg_send_admin_message" id="pg_send_admin_message">
            <div class="pm-dbfl pm-pad10 pg-group-setting-popup-wrap">
                <div class="pmrow">        
                    <div class="pg-users-send-box pm-dbfl">

                        <div class="pm-field-lable pm-difl">
                            <label><?php _e('To:', 'profilegrid-multi-group-managers'); ?></label>
                        </div>
                        <div class="pm-field-input pm-difl">
                            <span class="pm-message-username"><?php echo '@' . $username; ?></span>
                            <span class="pm-message-dn">(<?php echo $display_name; ?>)</span>
                        </div>
                    </div>
                </div>
                <div class="pmrow">        
                    <div class="pg-users-send-box pm-dbfl">

                        <div class="pm-field-lable pm-difl">
                            <label for="pm_author_message"><?php _e('Message:', 'profilegrid-multi-group-managers'); ?></label>
                        </div>
                        <div class="pm-field-input pm-difl">
                            <textarea name="pm_author_message" id="pm_author_message" placeholder="<?php _e('Type your message here', 'profilegrid-multi-group-managers'); ?>"></textarea>          
                            <div class="errortext" style="display:none;"></div>

                        </div> 
                    </div>
                </div>
            </div>

            <div class="pg-group-setting-popup-footer pm-dbfl">
                <div class="pg-group-setting-bt pm-difl"><a onclick="pg_submit_admin_message()"><?php _e('Send', 'profilegrid-multi-group-managers'); ?></a></div> 
                <div class="pg-group-setting-bt pg-group-setting-close-btn pm-difl"><a onclick="pg_edit_popup_close()" class="pm-remove"><?php _e('Cancel', 'profilegrid-multi-group-managers'); ?></a></div> 
            </div>
            <input type="hidden" name="action" id="action" value="pm_send_message_to_admin" />
        <?php wp_nonce_field('send_pm_message_to_author'); ?>
            <input type="hidden" id="post_id" name="post_id" value="<?php echo esc_attr($post_id); ?>" />
            <input type="hidden" id="type" name="type" value="<?php echo esc_attr($type); ?>" />

        </form>
        <?php
    }

    public function remove_bulk_admin_in_group_popup($id, $gid) {
        $pm_request = new PM_request;
        $path = plugins_url('../public/partials/images/popup-close.png', __FILE__);
        $post_id = $pm_request->pm_encrypt_decrypt_pass('encrypt', maybe_serialize($id));
        $count = count($id);
        $pm_admin_note_content = '';
        $title = __('Remove Users', 'profilegrid-multi-group-managers');
        ?>
        <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
        <?php echo $title; ?>
            <div class="pm-popup-close pm-difr" onclick="pg_edit_popup_close()">
                <img src="<?php echo $path; ?>" height="24px" width="24px">
            </div>
        </div>

        <form action="<?php echo admin_url('admin-ajax.php'); ?>" method="post" name="pg_remove_admin" id="pg_remove_admin">
            <div class="pm-dbfl pm-pad10 pg-group-setting-popup-wrap">  
                <div class="pmrow">        
                    <div class="pm-col">
        <?php
        _e(sprintf('You are going to remove %d users from Manager List. While they will no longer have Manager powers, they will still remain members of the group. Do you wish to proceed?', $count), 'profilegrid-multi-group-managers');
        ?>         
                    </div>
                </div>
            </div>

            <div class="pg-group-setting-popup-footer pm-dbfl">
                <div class="pg-group-setting-bt pm-difl"><a onclick="pm_remove_admin_from_group()"><?php _e('Yes', 'profilegrid-multi-group-managers'); ?></a></div> 
                <div class="pg-group-setting-bt pg-group-setting-close-btn pm-difl"><a class="pm-remove" onclick="pg_edit_popup_close()"><?php _e('Cancel', 'profilegrid-multi-group-managers'); ?></a></div> 
            </div>
            <input type="hidden" name="action" id="action" value="pm_remove_admin" />
        <?php wp_nonce_field('remove_pm_admin_from_group'); ?>
            <input type="hidden" id="user_id" name="user_id" value="<?php echo esc_attr($post_id); ?>" />
            <input type="hidden" id="gid" name="gid" value="<?php echo esc_attr($gid); ?>" />
        <?php
    }

    public function send_message_to_bulk_admin_popup($post_id, $gid) {
        $pm_request = new PM_request;
        $path = plugins_url('../public/partials/images/popup-close.png', __FILE__);
        $count = count($post_id);
        $author_id = $pm_request->pm_encrypt_decrypt_pass('encrypt', maybe_serialize($post_id));
        ?>
            <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
            <?php _e("New Message", 'profilegrid-multi-group-managers'); ?>
                <div class="pm-popup-close pm-difr" onclick="pg_edit_popup_close()">
                    <img src="<?php echo $path; ?>" height="24px" width="24px">
                </div>
            </div>
            <form action="<?php echo admin_url('admin-ajax.php'); ?>" method="post" name="pg_send_admin_message" id="pg_send_admin_message">
                <div class="pm-dbfl pm-pad10 pg-group-setting-popup-wrap">
                    <div class="pmrow">        
                        <div class="pg-users-send-box pm-dbfl">
                            <div class="pm-field-lable pm-difl">
                                <label><?php _e('To:', 'profilegrid-multi-group-managers'); ?></label>
                            </div>
                            <div class="pm-field-input pm-difl">
        <?php _e(sprintf('%d Recipients:', $count), 'profilegrid-multi-group-managers'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="pmrow">        
                        <div class="pg-users-send-box pm-dbfl">

                            <div class="pm-field-lable pm-difl">
                                <label for="pm_author_message"><?php _e('Message:', 'profilegrid-multi-group-managers'); ?></label>
                            </div>

                            <div class="pm-field-input pm-difl">
                                <textarea name="pm_author_message" id="pm_author_message" placeholder="<?php _e('Type your message here', 'profilegrid-multi-group-managers'); ?>"></textarea>          
                                <div class="errortext" style="display:none;"></div>

                            </div> 

                        </div>
                    </div>
                </div>

                <div class="pg-group-setting-popup-footer pm-dbfl">
                    <div class="pg-group-setting-bt pm-difl"><a onclick="pg_submit_admin_message()"><?php _e('Send', 'profilegrid-multi-group-managers'); ?></a></div> 
                    <div class="pg-group-setting-bt pg-group-setting-close-btn pm-difl"><a href="" class="pm-remove" onclick="pg_edit_popup_close()"><?php _e('Cancel', 'profilegrid-multi-group-managers'); ?></a></div> 
                </div>
                <input type="hidden" name="action" id="action" value="pm_send_message_to_admin" />
        <?php wp_nonce_field('send_pm_message_to_author'); ?>
                <input type="hidden" id="post_id" name="post_id" value="<?php echo esc_attr($author_id); ?>" />
                <input type="hidden" id="type" name="type" value="<?php echo esc_attr($type); ?>" />

            </form>
        <?php
    }

    public function send_add_admin_success_popup($result,$gid) {
        $path = plugins_url('../public/partials/images/popup-close.png', __FILE__);
        $pm_request = new PM_request;
        $pm_manager_label = $pm_request->pm_get_group_admin_label($gid);
        ($post_status == 'failed') ? $title = __('Failed!', 'profilegrid-multi-group-managers') : $title = __('Results', 'profilegrid-multi-group-managers');
        ?>
            <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
            <?php echo $title; ?>
                <div class="pm-popup-close pm-difr" onclick="pg_edit_popup_close()">
                    <img src="<?php echo $path; ?>" height="24px" width="24px">
                </div>
            </div>
            <div class="pm-dbfl pm-pad10 pg-group-setting-popup-wrap">  
                <div class="pmrow">        
                    <div class="pm-dbfl pg-info-message">
            <?php printf(__('Following %s were added to the group successfully:', 'profilegrid-multi-group-managers'),$pm_manager_label); ?>         
                    </div>
                </div>

                <div class="pmrow">        
                    <div class="pm-col">
        <?php echo $result; ?>         
                    </div>
                </div>

            </div>

            <div class="pg-group-setting-popup-footer pm-dbfl">
                <div class="pg-group-setting-bt pg-group-setting-close-btn pm-difl"><a class="pm-remove" onclick="pg_edit_popup_close()"><?php _e('Close', 'profilegrid-multi-group-managers'); ?></a></div> 
            </div>

                        <?php
                    }

                    public function pm_remove_admins_success_popup($post_status) {

                        $path = plugins_url('../public/partials/images/popup-close.png', __FILE__);
                        $pm_request = new PM_request;
                        if (is_array($post_status)) {
                            $title = __('Success!', 'profilegrid-multi-group-managers');
                            $content = __(sprintf('%d Managers were removed from the group successfully.', $post_status['count']), 'profilegrid-multi-group-managers');
                        } else {
                            ($post_status != 1) ? $title = __('Failed!', 'profilegrid-multi-group-managers') : $title = __('Success!', 'profilegrid-multi-group-managers');
                            $content = __('Manager successfully removed.', 'profilegrid-multi-group-managers');
                        }
                        ?>
            <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
            <?php echo $title; ?>
                <div class="pm-popup-close pm-difr" onclick="pg_edit_popup_close()">
                    <img src="<?php echo $path; ?>" height="24px" width="24px">
                </div>
            </div>
            <div class="pm-dbfl pm-pad10 pg-group-setting-popup-wrap">  
                <div class="pmrow">        
                    <div class="pm-col">
            <?php
            if ($post_status != 1 && !is_array($post_status)):
                _e("Something went wrong. Please try again or contact the admin.", "profilegrid-multi-group-managers");
            else:
                echo $content;
            endif;
            ?>         

                    </div>
                </div>
            </div>

            <div class="pg-group-setting-popup-footer pm-dbfl">
                <div class="pg-group-setting-bt pg-group-setting-close-btn pm-difl"><a class="pm-remove" onclick="pg_edit_popup_close()"><?php _e('Close', 'profilegrid-multi-group-managers'); ?></a></div> 
            </div>

                        <?php
                    }

                    public function admin_msg_send_success_popup($post_status) {
                        $path = plugins_url('../public/partials/images/popup-close.png', __FILE__);
                        $pm_request = new PM_request;
                        if (is_array($post_status)) {
                            $title = __('Success!', 'profilegrid-multi-group-managers');
                            $content = __(sprintf('Your message was successfully sent to %d recipients.', $post_status['count']), 'profilegrid-multi-group-managers');
                        } else {
                            ($post_status == 'failed') ? $title = __('Failed!', 'profilegrid-multi-group-managers') : $title = __('Success!', 'profilegrid-multi-group-managers');
                            $display_name = $pm_request->pm_get_display_name($post_status);
                            $content = __(sprintf('Your Message to <b> %s </b> was sent successfully.', $display_name), 'profilegrid-multi-group-managers');
                        }
                        ?>
            <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
            <?php echo $title; ?>
                <div class="pm-popup-close pm-difr" onclick="pg_edit_popup_close()">
                    <img src="<?php echo $path; ?>" height="24px" width="24px">
                </div>
            </div>
            <div class="pm-dbfl pm-pad10 pg-group-setting-popup-wrap">  
                <div class="pmrow">        
                    <div class="pm-col">
            <?php
            if ($post_status == 'failed'):
                _e("Something went wrong. Please try again or contact the admin.", "profilegrid-multi-group-managers");
            else:
                echo $content;
            endif;
            ?>         

                    </div>
                </div>
            </div>

            <div class="pg-group-setting-popup-footer pm-dbfl">
                <div class="pg-group-setting-bt pg-group-setting-close-btn pm-difl"><a onclick="pg_edit_popup_close()" class="pm-remove"><?php _e('Close', 'profilegrid-multi-group-managers'); ?></a></div> 
            </div>

        <?php
    }

}
