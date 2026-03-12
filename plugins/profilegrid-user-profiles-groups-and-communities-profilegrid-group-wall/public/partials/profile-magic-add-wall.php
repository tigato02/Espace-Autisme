<?php
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$permalink = get_permalink();
$identifier = 'WALL';
$tiny = ($dbhandler->get_global_option_value('pm_wall_editor','0')==0?false:true);
$editorclass = ($dbhandler->get_global_option_value('pm_wall_editor','0')==0?'pm_textarearequired':'pm_tinytextarearequired');

$poststatus = $dbhandler->get_global_option_value('pm_wall_status','pending');
$settings = array('wpautop' => true,'media_buttons' => false,'textarea_name' => 'wall_description',
    'textarea_rows' => 10,'tabindex' => '','tabfocus_elements' => ':prev,:next','editor_css' => '',
    'editor_class' => $editorclass,'teeny' => false,'dfw' => false,'tinymce' => $tiny,'quicktags' => false
);
$current_user = wp_get_current_user();
$uid = $current_user->ID;
$themepath = $this->profile_magic_get_pm_theme('add-wall-tpl');
$gids = $pmrequests->profile_magic_get_user_field_value($uid,'pm_group');
$user_gids = $pmrequests->pg_filter_users_group_ids($gids);
$available_group_ids = $user_gids;
if(current_user_can('manage_options'))
{
    $all_groups = $dbhandler->get_all_result('GROUPS');
    if(!empty($all_groups))
    {
        $available_group_ids = array();
        foreach($all_groups as $group)
        {
            $available_group_ids[] = (int) $group->id;
        }
    }
}
$user_gid = $pmrequests->pg_get_primary_group_id($user_gids);
if(is_array($user_gid)){$gid = $user_gid[0];} else{$gid = $user_gid;}
$redirectgid = filter_input(INPUT_GET, 'gid');
if(empty($redirectgid))
{
    $redirectgid = $gid;
}
if(isset($_POST['redirectgid']))
{
    $gid = $_POST['redirectgid'];
}

if(isset($_POST['pg_wall_cancel']))
{
    $redirect_url = $pmrequests->profile_magic_get_frontend_url('pm_group_page',site_url('/wp-login.php'));
    $redirect_url = add_query_arg( 'gid', $gid, $redirect_url );
    wp_redirect( $redirect_url.'#pg-groupwalls' );
    exit;
}
if(isset($_POST['wall_description']))
{
    $retrieved_nonce = filter_input(INPUT_POST,'_wpnonce');
    if (!wp_verify_nonce($retrieved_nonce, 'pg_wall_post' ) ) die( __('Failed security check','profilegrid-group-wall') );
    $exclude = array("_wpnonce","_wp_http_referer","pg_wall_submit");
    //print_r($_POST);
    $post = $pmrequests->sanitize_request($_POST,$identifier,$exclude);
    //print_r($post);die;
    $allowed_ext = 'jpg|jpeg|png|gif';
    $selected_groups = isset($_POST['pm_accessible_groups']) ? array_map('intval',(array) $_POST['pm_accessible_groups']) : array();
    $selected_groups = array_values(array_intersect($selected_groups,$available_group_ids));
    if(!current_user_can('manage_options'))
    {
        $selected_groups = array_values(array_intersect($selected_groups,$user_gids));
    }
    if(trim($post['wall_description'])==''):
        $wall_error = __('This is required field','profilegrid-group-wall');
    elseif(empty($selected_groups)):
        $group_error = esc_html__('Please select at least one group.','profilegrid-group-wall');
    else:
        $pg_wall_title = substr(sanitize_text_field($post['wall_description']),0,30).'...';
        $arg = array('post_type' => 'pg_groupwalls',
            'post_title' =>$pg_wall_title,
            'post_status' => $poststatus,
            'post_content' => $post['wall_description']
            );
        $postid = wp_insert_post($arg);
        //print_r($postid);
        update_post_meta($postid,'pm_accessible_groups',$selected_groups);
        if(isset($_FILES['wall_image']))
        {
            $attchment_id = $pmrequests->make_upload_and_get_attached_id($_FILES['wall_image'],$allowed_ext,array(),$postid);
            set_post_thumbnail($postid, $attchment_id );
        }	
        $redirect_url = $pmrequests->profile_magic_get_frontend_url('pm_group_page',site_url('/wp-login.php'));
        $redirect_url = add_query_arg( 'gid', $gid, $redirect_url );
        wp_redirect( $redirect_url.'#pg-groupwalls' );
        exit;
    endif;
}
if(is_user_logged_in())
{
    if(!empty($user_gids))
    {
        include $themepath;
    }
    else
    {
        echo '<div class="pg-alert-warning pg-alert-info">'. __('Adding Group Wall posts is only available to Group members. Join a User Group now to begin posting your updates to the Group Wall.','profilegrid-group-wall').'</div>';
    }
    
}
else
{
    $redirect_url = $pmrequests->profile_magic_get_frontend_url('pm_user_login_page',site_url('/wp-login.php'));
    $redirect_url = add_query_arg( 'errors','loginrequired', $redirect_url );
    wp_redirect( $redirect_url );
    exit;	
}
?>
