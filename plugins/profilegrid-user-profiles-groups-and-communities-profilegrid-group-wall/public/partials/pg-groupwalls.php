<?php
$groupwallfunction = new PG_Group_Wall_Functions;
$dbhandler = new PM_DBhandler;
$pmrequests = new PM_request;
$pm_group_wall_page_id = $dbhandler->get_global_option_value('pm_group_wall_page','0');
$pm_group_wall_page = get_permalink($pm_group_wall_page_id);
if(!empty($pm_group_wall_page))
{
    $pm_group_wall_page = add_query_arg( 'gid', $gid, $pm_group_wall_page );
}
//$gid = filter_input(INPUT_GET, 'gid');
if(isset($_POST['delete_pg_wall']))
{
    $retrieved_nonce = filter_input(INPUT_POST,'_wpnonce');
    if (!wp_verify_nonce($retrieved_nonce, 'delete_pg_wall_post' ) ) die( __('Failed security check','profilegrid-group-wall') );
    wp_delete_post($_POST['wall_post_id']);
}

if(isset($_POST['delete_pg_wall_comment']) || isset($_POST['delete_wall_comment_pg']))
{
    $retrieved_nonce = filter_input(INPUT_POST,'_wpnonce');
    if (!wp_verify_nonce($retrieved_nonce, 'delete_pg_wall_post_comment' ) ) die( __('Failed security check','profilegrid-group-wall') );
    wp_delete_comment($_POST['wall_comment_id'],true);
    
}

?>
<div class="pg-group-wall-container pm-dbfl">
<div class="pg-group-wall-wrap ">
    
    <?php if(!empty($pm_group_wall_page)): ?>
        <div class="pg-group-wall-post-btn pg-gw-block pm-dbfl">
            <span class="pm-border"><a href="<?php echo $pm_group_wall_page;?>"><?php esc_html_e('Write New Post','profilegrid-group-wall');?></a></span>
        </div>
    <?php endif; ?>

    <?php 
    do_action('pg_before_group_wall_posts', $gid);
      $groupwallfunction->pg_get_group_wall_posts($gid);   
    ?>
</div>
</div>
