<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Group_Multi_Admins
 * @subpackage Profilegrid_Group_Multi_Admins/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Group_Multi_Admins
 * @subpackage Profilegrid_Group_Multi_Admins/public
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Group_Multi_Admins_Public {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $profilegrid_user_content    The ID of this plugin.
     */
    private $profilegrid_group_multi_admins;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $profilegrid_user_content       The name of the plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($profilegrid_group_multi_admins, $version) {

        $this->profilegrid_group_multi_admins = $profilegrid_group_multi_admins;
        $this->version = $version;
    }

    /**
     * Register the stylesheets for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_styles() {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Profilegrid_User_Content_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_User_Content_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_style($this->profilegrid_group_multi_admins, plugin_dir_url(__FILE__) . 'css/profilegrid-group-multi-admins-public.css', array(), $this->version, 'all');
        wp_register_style('profilegrid_select2_css', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css');
        wp_enqueue_style('profilegrid_select2_css');
    }

    /**
     * Register the JavaScript for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts() {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Profilegrid_User_Content_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_User_Content_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        $error = array();
        $error['select_multiple_secondary'] = __('Select a Multiple Secondary','profilegrid-multi-group-managers');
        $error['you_can_only_select'] = __('You can only select','profilegrid-multi-group-managers');
        $error['no_user'] = __('Sorry, no user with this username in this group.','profilegrid-multi-group-managers');
                
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-tabs');
        wp_register_script('profilegrid_select2_js', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js', null, null, true);
        wp_enqueue_script('profilegrid_select2_js');
        wp_enqueue_script($this->profilegrid_group_multi_admins, plugin_dir_url(__FILE__) . 'js/profilegrid-group-multi-admins-public.js', array('jquery'), $this->version, true);
        wp_localize_script( $this->profilegrid_group_multi_admins, 'pm_group_multi_admins',$error);
         
         
    }

    public function profile_magic_multi_admin_tab($current_uid, $gid) {
        $dbhandler = new PM_DBhandler;
        $pmrequest = new PM_request;
        $pm_manager_label = $pmrequest->pm_get_group_admin_label($gid);
       wp_localize_script( $this->profilegrid_group_multi_admins, 'pm_manager_label',array($pm_manager_label));
        $row = $dbhandler->get_row('GROUPS', $gid);
        $leaders = $pmrequest->pg_get_group_leaders($gid);
        $options = maybe_unserialize($row->group_options);
        $leader_enabled = $row->is_group_leader;
        if ((isset($options['show_admin_manager']) && $options['show_admin_manager'] ==1 && $leader_enabled && isset($leaders)) && $dbhandler->get_global_option_value('pm_show_group_settings_subtab_group_manager','1')=='1') {
            if (($current_uid == $leaders['primary'] || is_super_admin($current_uid))) {
                ?>
                <li class="pm-dbfl pm-border-bt pm-pad10"><a class="pm-dbfl" href="#pg-edit-admins"><?php echo $pmrequest->pm_get_group_admin_label($gid); ?></a></li>
                <?php
            }
        }
    }

    public function profile_magic_multi_admin_tab_content($current_uid, $gid) {
       $dbhandler = new PM_DBhandler;
        $pmrequest = new PM_request;
        $row = $dbhandler->get_row('GROUPS', $gid);
        $leaders = $pmrequest->pg_get_group_leaders($gid);
        $options = maybe_unserialize($row->group_options);
        $leader_enabled = $row->is_group_leader;
         if ((isset($options['show_admin_manager']) && $options['show_admin_manager'] ==1 && $leader_enabled && isset($leaders)) && $dbhandler->get_global_option_value('pm_show_group_settings_subtab_group_manager','1')=='1') {
            if (($current_uid == $leaders['primary'] || is_super_admin($current_uid))) {
            include 'partials/profile-magic-multi-admin-tab-content.php';
        }
         }
    }

    public function pm_get_all_admins_from_group() {
        $pmrequest = new Profilegrid_Group_Multi_Admins_Request();
        $gid = filter_input(INPUT_POST, 'gid');
        $sort_by = filter_input(INPUT_POST, 'sortby');
        $search = filter_input(INPUT_POST, 'search');
        $pagenum = filter_input(INPUT_POST, 'pagenum');
        $pmrequest->pm_get_all_admins_from_group($gid, $pagenum, $sort_by, $search);
        die;
    }

    public function pm_add_admin() {

        $popoup_html = new Profilegrid_Group_Multi_Admins_Html_Creator();
        $pmrequest = new PM_request;
        $pm_emails = new PM_Emails;
        $dbhandler = new PM_DBhandler;
        $gid = filter_input(INPUT_POST, 'gid');
        $ids = $_POST['pm_admin_ids'];
        $leaders = $pmrequest->pg_get_group_leaders($gid);
        $retrieved_nonce = filter_input(INPUT_POST, '_wpnonce');
        if (!wp_verify_nonce($retrieved_nonce, 'invite_pm_admin'))
            die('Failed security check');
        $message = '';
        foreach ($ids as $id) {
            if (!is_array($leaders)):
                $leaders = maybe_unserialize($leaders);
            endif;
            array_push($leaders, $id);
            $leaders = maybe_serialize($leaders);
            $user = get_user_by('ID', $id);
            $result = $dbhandler->update_row('GROUPS', 'id', $gid, array('group_leaders' => $leaders));
            $message .= ' <div class="pg-invited-user-result pg-invitation-failed pm-pad10 pm-bg pm-dbfl">
                 <div class="pm-difl pg-invited-user-info">
                     <div class="pm-dbfl">' . $user->user_login . '</div>
                 </div>
             </div>';
            $user_data = get_user_by('ID', $id);
            do_action('pm_assign_group_manager_privilege',$gid,$user_data->ID);
            $pm_emails->pm_send_group_based_notification($gid, $user_data->ID, 'on_admin_assignment');
        }

        $popoup_html->send_add_admin_success_popup($message,$gid);
        die;
    }

    public function pm_remove_admin() {
        $pmrequests = new PM_request;
        $pm_emails = new PM_Emails;
        $popoup_html = new Profilegrid_Group_Multi_Admins_Html_Creator();
        $user_id = filter_input(INPUT_POST, 'user_id');
        $gid = filter_input(INPUT_POST, 'gid');
        $retrieved_nonce = filter_input(INPUT_POST, '_wpnonce');
        if (!wp_verify_nonce($retrieved_nonce, 'remove_pm_admin_from_group'))
            die('Failed security check');
        if (is_numeric($user_id)) {
            $result = $this->pg_leave_admin($user_id, $gid);
            if ($result) {
                $user_data = get_user_by('ID', $user_id);
                $pm_emails->pm_send_group_based_notification($gid, $user_data->ID, 'on_admin_removal');
            }
            $popoup_html->pm_remove_admins_success_popup($result);
        } else {
            $ids = maybe_unserialize($pmrequests->pm_encrypt_decrypt_pass('decrypt', $user_id));
            foreach ($ids as $id) {
                $result = $this->pg_leave_admin($id, $gid);
                if ($result) {
                    $user_data = get_user_by('ID', $id);
                    $pm_emails->pm_send_group_based_notification($gid, $user_data->ID, 'on_admin_removal');
                }
            }
            $change_status = array();
            $change_status['change_status'] = 'bulk';
            $change_status['count'] = count($ids);
            $popoup_html->pm_remove_admins_success_popup($change_status);
        }

        die;
    }

    public function pg_leave_admin($uid, $gid) {
        $pmrequest = new PM_request();
        $dbhandler = new PM_DBhandler;
        $leaders = $pmrequest->pg_get_group_leaders($gid);
        $key = array_search($uid, $leaders);
        unset($leaders[$key]);
        if(!isset($leaders['primary']) && !empty($leaders))
        {
            foreach($leaders as $primary)
            {
                $leaders['primary'] = $primary;
            }
        }
        
        $leaders = maybe_serialize($leaders);
        $result = $dbhandler->update_row('GROUPS', 'id', $gid, array('group_leaders' => $leaders));
        if ($result === false) {
            return false;
        } else {
            return true;
        }
    }

    public function pm_send_message_to_admin() {
        $popoup_html = new Profilegrid_Group_Multi_Admins_Html_Creator();
        $pmrequests = new PM_request;
        $postid = filter_input(INPUT_POST, 'post_id');
        $type = filter_input(INPUT_POST, 'type');
        $content = filter_input(INPUT_POST, 'pm_author_message');
        $current_user = wp_get_current_user();
        $sid = $current_user->ID;
        $retrieved_nonce = filter_input(INPUT_POST, '_wpnonce');
        if (!wp_verify_nonce($retrieved_nonce, 'send_pm_message_to_author'))
            die('Failed security check');
        if (is_numeric($postid)) {
            $rid = $postid;
            $is_msg_sent = $pmrequests->pm_create_message($sid, $rid, $content);
            if ($is_msg_sent) {
                $popoup_html->admin_msg_send_success_popup($rid);
            } else {
                //echo 'failed';
                $popoup_html->admin_msg_send_success_popup('failed');
            }
        } else {
            $ids = maybe_unserialize($pmrequests->pm_encrypt_decrypt_pass('decrypt', $postid));
            //print_r($ids);
            foreach ($ids as $id) {
                $pmrequests->pm_create_message($sid, $id, $content);
            }
            $change_status = array();
            $change_status['change_status'] = 'bulk';
            $change_status['count'] = count($ids);
            $popoup_html->admin_msg_send_success_popup($change_status);
        }
        die;
    }

    public function show_total_multi_admins($gid) {
        $pmrequests = new PM_request;
        $leaders = $pmrequests->pg_get_group_leaders($gid);
        
        $html = '';
        
        if (isset($leaders) && !empty($leaders)) {
            //$countadmins = count(array_values($leaders));
            $countadmins = count(array_values(array_filter($leaders)));
            if ($countadmins > 1) {
                $html .= '<div class="pm-card-row pm-dbfl">
                        <div class="pm-card-label pm-difl">' . $pmrequests->pm_get_group_admin_label($gid) . '</div>
                        <div class="pm-card-value pm-difl pm-group-leader-small pm-difl">'
                        . $countadmins . '</div>
                     </div>';
                //echo $html;
                ?>
                <div class="pm-card-row pm-dbfl">
                    <div class="pm-card-label pm-difl"><?php echo $pmrequests->pm_get_group_admin_label($gid); ?></div>
                    <div class="pm-card-value pm-difl pm-group-leader-small pm-difl">
                        <?php foreach($leaders as $leader){ if(!empty($leader)){
                            
                        $profile_url = $pmrequests->profile_magic_get_frontend_url('pm_user_profile_page', '');
                        $slug = $pmrequests->pm_get_profile_slug_by_id($leader);
                        $profile_url = add_query_arg( 'uid',$slug,$profile_url );
                        ?>
                        <?php echo get_avatar($leader, 16, '', false, array('class' => 'pm-infl')); ?>
                        <a href="<?php echo $profile_url; ?>"><?php echo $pmrequests->pm_get_display_name($leader); ?></a>
                        <?php } }?>
                    </div>
                </div>
                <?php
            } else if ($countadmins == 1) {
                $profile_url = $pmrequests->profile_magic_get_frontend_url('pm_user_profile_page', '');
                if(isset($leaders['primary']) && !empty($leaders['primary'])){
                    $slug = $pmrequests->pm_get_profile_slug_by_id($leaders['primary']);
                    $user_id = $leaders['primary'];
                }elseif(isset($leaders[0]) && !empty($leaders[0])){
                    $slug = $pmrequests->pm_get_profile_slug_by_id($leaders[0]);
                    $user_id = $leaders[0];
                }
                
                $profile_url = add_query_arg( 'uid',$slug,$profile_url );
                                                
                ?>
                <div class="pm-card-row pm-dbfl">
                    <div class="pm-card-label pm-difl"><?php echo $pmrequests->pm_get_group_admin_label($gid); ?></div>
                    <div class="pm-card-value pm-difl pm-group-leader-small pm-difl">
                        <?php echo get_avatar($user_id, 16, '', false, array('class' => 'pm-infl')); ?>
                        <a href="<?php echo $profile_url; ?>"><?php echo $pmrequests->pm_get_display_name($user_id); ?></a>
                        
                    </div>
                </div>
                <?php
            } else {
                return;
            }
        }
    }

    public function pm_make_admin_option($uid, $gid) {
        $pmrequests = new PM_request;
        $dbhandler = new PM_DBhandler;
        $row = $dbhandler->get_row('GROUPS', $gid);
        $options = maybe_unserialize($row->group_options);
        $pm_manager_label = $pmrequests->pm_get_group_admin_label($gid);
        $current_uid = get_current_user_id();
        $leaders = $pmrequests->pg_get_group_leaders($gid);
         if (!empty($leaders))
         {
             if(!in_array($uid, $leaders))
             {
                 $show = true;
             }
             else
             {
                 $show = false;
             }
             
         }
         else
         {
             $show = true;
         }
          
         if($show && isset($options['show_admin_manager']) && $options['show_admin_manager'] ==1 )
         {
            if ((!empty($leaders) && isset($leaders['primary']) && $leaders['primary']==$current_uid) || is_super_admin($current_uid)) :

                ?>
                <li><a onclick="pg_edit_admin_popup('admins', 'add_cog_admin', '<?php echo $uid; ?>', '<?php echo $gid; ?>')"><?php printf(__('Make %s', 'profilegrid-multi-group-managers'),$pm_manager_label); ?></a></li>   
                <?php
            endif;
         }
    }

}
