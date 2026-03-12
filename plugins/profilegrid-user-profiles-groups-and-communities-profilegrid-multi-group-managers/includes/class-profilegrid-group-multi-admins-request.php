<?php

class Profilegrid_Group_Multi_Admins_Request {

    public function pm_get_all_admins_from_group($gid, $pagenum = 1, $sort_by = 'name-asc', $search = '') {
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
        $row = $dbhandler->get_row('GROUPS', $gid);
        $limit = 10;
        $leaders = maybe_unserialize($row->group_leaders);
        
        if (!empty($leaders)) {

            $offset = ( $pagenum - 1 ) * $limit;
            $get = array('gid' => $gid);
            if (trim($search) != '') {
                $get['match_field'] = 'user_login';
                $get['field_value'] = $search;
            }
            switch ($sort_by) {
                case 'name_asc':
                    $sortby = 'login';
                    $order = 'ASC';
                    break;
                case 'name_desc':
                    $sortby = 'login';
                    $order = 'DESC';
                    break;
                case 'latest_first':
                    $sortby = 'registered';
                    $order = 'DESC';
                    break;
                case 'oldest_first':
                    $sortby = 'registered';
                    $order = 'ASC';
                    break;
                case 'suspended':
                    $sortby = 'registered';
                    $order = 'DESC';
                    $get['status'] = '1';
                    break;
                default:
                    $sortby = 'login';
                    $order = 'ASC';
                    break;
            }
            $meta_query_array = $pmrequests->pm_get_user_meta_query($get);
           
        $user_query =  $dbhandler->pm_get_all_users_ajax($search,$meta_query_array,'',$offset,$limit,$order,$sortby,array(), array(), $leaders);
        $total_users = $user_query->get_total();
        $users = $user_query->get_results();
        $num_of_pages = ceil( $total_users/$limit);
        $pagination = $dbhandler->pm_get_pagination($num_of_pages,$pagenum);
            
           
            if(!empty($users)):
                 ?>
            <input type="hidden" name="pg_admin_select_type" id="pg_admin_select_type" value="this_page" />
            <input type="hidden" name="pg_admin_group_members" id="pg_total_group_members" value="<?php echo esc_attr($total_users); ?>" />
            <input type="hidden" name="pg_total_group_members_sigle_page" id="pg_total_group_members_sigle_page" value="<?php echo esc_attr($limit); ?>" />
            <table class="pg-group-members aaa">
                <tbody>
                    <tr>
                        <th><input class="pg-member-checked-all" type="checkbox"   value="1" name="" onclick="pg_checked_all_admins(this)"></th>
                        <th>&nbsp;</th>
                        <th class="pg-group-member-name"><?php _e('Name', 'profilegrid-multi-group-managers'); ?></th>
                        <th>&nbsp;</th>
                        <th><?php _e('Registered on', 'profilegrid-multi-group-managers'); ?></th>
                        <th>&nbsp;</th>
                        <th>&nbsp;</th>

                    </tr>
                    <!--********************************-->
                    
            <?php 
            foreach ($users as $user): ?>
                        <tr>
                            <td><input class="pg-admin-checked" type="checkbox"   value="<?php echo $user->ID; ?>" name="" onclick="pm_show_hide_batch_operation('admins')"></td>
                            <td>
                                <div class="pg-member-avatar">
                                    <a href="<?php echo $pmrequests->pm_get_user_profile_url($user->ID) ?>" target="_blank">
                        <?php echo get_avatar($user->user_email, 26); ?>
                                    </a>
                                </div>
                            </td>
                            <td class="pg-group-member-name"><a href="<?php echo $pmrequests->pm_get_user_profile_url($user->ID) ?>" target="_blank"><?php echo $pmrequests->pm_get_display_name($user->ID); ?></a></td>

                            <td><?php $login_status = ($pmrequests->pm_get_user_online_status($user->ID) == 1 ? 'pm-online' : 'pm-offline'); ?> <span class="pm-friend-status <?php echo $login_status; ?>"></span></td>
                            <td><?php echo $pmrequests->pm_change_date_in_different_format($user->user_registered); ?></td>
                            <?php 
                             $all_leaders = $pmrequests->pg_get_group_leaders($gid);
                        if (isset($all_leaders) && isset($all_leaders["primary"]) && $user->ID != $all_leaders["primary"]) {
                            ?>
                    <td><a class="pm-remove" onclick="pg_edit_admin_popup('admins', 'remove_user', '<?php echo $user->ID; ?>', '<?php echo $gid; ?>')"><?php _e('Remove','profilegrid-multi-group-managers'); ?></a></td>
                        <?php }else{
                            ?>
                            <td>&nbsp;</td>
                        <?php
                        }
                        
                        ?>
                            <td>     
                                <div class="pg-setting-dropdown" onclick="pg_toggle_dropdown_menu(this)">
                                    <div class="pg-dropdown-icon"> <i class="fa fa-cog" aria-hidden="true"></i> </div>
                                    <ul class="pg-dropdown-menu">
                <?php $is_user_active = $pmrequests->pm_is_user_active($user->ID);
                if ($is_user_active): ?>
                                            <li><a onclick="pg_edit_admin_popup('admins', 'message', '<?php echo $user->ID; ?>', '<?php echo $gid; ?>')"><?php _e('Message', 'profilegrid-multi-group-managers'); ?></a></li>
                <?php else: ?>
                                            <li><a><?php _e('Message', 'profilegrid-multi-group-managers'); ?></a></li>
                <?php endif; ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                <?php endforeach; 
                else:
                     echo '<div class="pmrow pg-alert-info pg-alert-warning">'.__('Sorry, no user with this username in this group.','profilegrid-multi-group-managers').'</div>';
                endif;
                ?>
                </tbody>
            </table>
            <?php
            echo '<div class="pm-admin-pagination">' . $pagination . '</div>';
        }
        else {
           echo '<div class="pmrow pg-alert-info pg-alert-warning">'.__('Sorry, no user with this username in this group.','profilegrid-multi-group-managers').'</div>';
        }
    }

}
