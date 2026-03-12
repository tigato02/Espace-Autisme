
<div class="pg-bbpress-container" id="bbpress_forum_container">
<svg onclick="show_pg_section_left_panel()" class="pg-left-panel-icon" fill="#000000" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
    <path d="M15.41 16.09l-4.58-4.59 4.58-4.59L14 5.5l-6 6 6 6z"/>
    <path d="M0-.5h24v24H0z" fill="none"/>
</svg>
<div class="pm-section-nav-vertical pm-section-left-panel pm-difl pm-radius5">
    <ul class="dbfl">
        <li class="pm-dbfl pm-border-bt pm-pad10"><a class="pm-dbfl" href="#pg_bbpress_topic_started"><?php _e('Topics Started','profilegrid-bbpress');?><span class="pm-difr notification-count"><?php echo bbp_get_user_topic_count_raw($uid);?></span></a></li>
        <li class="pm-dbfl pm-border-bt pm-pad10"><a class="pm-dbfl" href="#pg_bbpress_replies_created"><?php _e('Replies Created','profilegrid-bbpress');?><span class="pm-difr notification-count"><?php echo bbp_get_user_reply_count_raw( $uid );?></span></a></li>
        <li class="pm-dbfl pm-border-bt pm-pad10"><a class="pm-dbfl" href="#pg_bbpress_favorites"><?php _e('Favorites','profilegrid-bbpress');?><span class="pm-difr notification-count" id="pg_bbpress_total_favorites"><?php echo count( bbp_get_user_favorites_topic_ids( $uid ) );?></span></a></li>
        <li class="pm-dbfl pm-border-bt pm-pad10"><a class="pm-dbfl" href="#pg_bbpress_subscribed"><?php _e('Subscriptions','profilegrid-bbpress');?><span class="pm-difr notification-count" id="pg_bbpress_total_subscription"><?php echo $this->pm_get_bbpress_users_total_susbscription($uid);?></span></a></li>
    </ul>
</div>

    <div class="pg-bbpress-sections-warp pm-section-right-panel pm-dbfl">
        <div class="pg-bbpress-sections">
<div id="pg_bbpress_topic_started" class="pm-section-content pm-dbfl">
    <?php $this->pg_get_bbpress_user_topics($uid); ?>
</div> 

<div id="pg_bbpress_replies_created" class="pm-section-content pm-dbfl">
    <?php $this->pg_get_bbpress_user_replies($uid); ?>
</div> 

<div id="pg_bbpress_favorites" class="pm-section-content pm-dbfl">
    <?php $this->pg_get_bbpress_user_favorites($uid);?>
</div> 

<div id="pg_bbpress_subscribed" class="pm-section-content pm-dbfl">
     <?php $this->pg_get_bbpress_user_subscribed($uid);?>
</div> 
    </div>
    </div>
    
</div>
