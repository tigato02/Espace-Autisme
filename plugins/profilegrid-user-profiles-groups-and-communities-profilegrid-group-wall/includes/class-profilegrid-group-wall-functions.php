<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
class PG_Group_Wall_Functions
{
    public function pg_get_group_wall_posts($gid,$pagenum=1,$limit=5)
    {
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
        $gid_raw = $gid;
        $meta_query = array(
            'relation' => 'OR',
            array('key' => 'pm_accessible_groups','value' => sprintf(':"%s";',$gid_raw),'compare' => 'like'),
        );
        if(is_numeric($gid_raw))
        {
            $meta_query[] = array('key' => 'pm_accessible_groups','value' => sprintf('i:%d;', (int) $gid_raw),'compare' => 'like');
        }
        $offset = ( $pagenum - 1 ) * $limit;
        $args = array(
        'orderby'          => 'date',
        'order'            => 'DESC',
        'post_type'        => 'pg_groupwalls',
        'post_status'      => 'publish',
        'posts_per_page' => -1,
        'meta_query' => $meta_query
            
        );
        $total_posts = count(get_posts( $args ));
        //echo $total_posts;
        $args['posts_per_page'] = $limit;
        $args['offset']= $offset;
        $posts_array = get_posts( $args );
      // echo count($posts_array);
        $num_of_pages = ceil( $total_posts/$limit);
        //echo $num_of_pages;
        $pagination = $dbhandler->pm_get_pagination($num_of_pages,$pagenum); 
        if($pagenum<=$num_of_pages)
        {
            $path =  plugins_url( '../public/partials/images', __FILE__ );
            $query = new WP_Query( $args );
            while ( $query->have_posts() ) : $query->the_post();
                $current_id = get_the_ID();
                $num_comments = get_comments_number();
                $post_author_id = get_the_author_meta('ID');
                $displayname = $pmrequests->pm_get_display_name($post_author_id);
                ?>
                <div class="pg-group-wall pg-gw-block pm-dbfl">
                    <div class="pg-group-wall-user-info pm-dbfl">
                        <div class="pg-group-wall-user-pic"> 
                            <?php echo get_avatar($post_author_id, 50, '', false, array('class' => 'pm-user-profile'));?>
                        </div>
                        <div class="pg-group-wall-user-name pm-color"><?php echo $displayname;?> </div>
                        <div class="pg-group-wall-post-time-wrap"><?php _e('Posted on','profilegrid-group-wall');?> <span class="pg-group-wall-post-date"><?php echo get_the_date('jS F. Y');?></span>
                        <span class="pg-group-wall-post-time"><?php the_time('g:i A');?></span></div>
                        
                    </div>  
                     <?php if( has_post_thumbnail() ) :?>
                    <div class="pg-group-wall-featured-image pm-dbfl"> 
                       <?php the_post_thumbnail('full');?>
                    </div>
                     <?php endif;?>
                    <div class="pg-group-wall-post pm-dbfl pg-show">
                        <?php the_content(); ?>
                    </div>
                    
                    <div class="pm-popup-mask"></div>    
                    <div id="pm-show-comment-form-dialog<?php echo $current_id;?>" class="pg-gw-comment-form" style="display: none">
            
                        
                        
                        <div class="pm-popup-container">
                          
                            
                           <div class="pm-popup-header">
                                                <div class="pm-popup-title pm-dbfl pm-bg-lt pm-pad10 pm-border-bt">
                                                    <?php _e('Add Comment','profilegrid-group-wall');?>  
                                                
                                                 <img class="pm-popup-close pm-difr" src="<?php echo $path; ?>/popup-close.png">
                                                
                                                </div>
                                               
                                            </div>   
                            
                        <?php  comment_form( $args, $current_id );?>
                        </div>
                    </div>
                    
                   
                    <div class="pg-group-wall-comment-wrap pm-dbfl">
                        <div class="pg-group-wall-comments-count pm-color pg-gw-block"><span class="pm-difl">
                                <svg fill="#ececec" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M21.99 4c0-1.1-.89-2-1.99-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14l4 4-.01-18z"></path>
                                 <path d="M0 0h24v24H0z" fill="none"></path>
                                </svg>
                            </span>
                                <?php comments_number(__('0 Comment','profilegrid-group-wall'), __('1 Comment','profilegrid-group-wall'), __('% Comments','profilegrid-group-wall')); ?>
                            <?php if(comments_open($current_id)): ?>
                            <span class="" id="pm-show-comment-form" onclick="pg_open_comment_form('#pm-show-comment-form-dialog<?php echo $current_id;?>')"><?php _e('Add Comment','profilegrid-group-wall');?></span>
                            <?php endif; ?>
                            <?php 
                            $this->pg_group_is_user_can_delete_post($post_author_id,$current_id,$gid);
                            do_action('pg_wall_additional_features', $post_author_id,$current_id,$gid);
                            ?>
                        </div>
                            <div class="pg-group-wall-comment-threads pm-dbfl">
                                <?php $this->pg_group_wall_blog_post_comments($current_id,$num_comments,$gid); ?>
                            </div>
                    </div>
                </div>
                <?php
            endwhile;
             if($pagenum<$num_of_pages):
            ?>
            <div class="pg-group-wall-load-post  pm-dbfl">
                <div class="pm-loader" style="display:none;"></div>
                <span onclick="load_more_pg_walls('<?php echo $gid;?>','<?php echo $pagenum + 1; ?>')"><?php _e('Load More','profilegrid-group-wall'); ?></span>
            </div>
            <?php
            endif;

        }
        else
        {
            ?>
            <div class="pg-groupwall-message  pm-dbfl">
                <div class="pg-alert-warning pg-alert-info"> <?php _e('This group does not have any wall post yet.','profilegrid-group-wall');?></div>
            </div> 
           <?php     
        }
        wp_reset_query();
    }
    
    public function pg_group_is_user_can_delete_post($post_author_id,$postid,$gid=false)
    {
        $pmrequests = new PM_request;
        $current_user = wp_get_current_user();
        $uid = $current_user->ID;
        //$group_leader_id = $pmrequests->profile_magic_check_is_group_leader($uid,1);
        $leaders = $pmrequests->pg_get_group_leaders($gid);
        if($uid == $post_author_id || in_array($uid, $leaders))
        {
            ?>
            <div class="pg-group-wall-action pm-difr">
                <form action="" method="post" >
                <?php  wp_nonce_field('delete_pg_wall_post');?>
                <input type="hidden" value="<?php echo esc_attr($postid);?>" name="wall_post_id" />
                <input type="submit" name="delete_pg_wall" class="pg-delete-gw-wall" id="delete_pg_wall" value="<?php _e('Delete Post','profilegrid-group-wall');?>" onclick="return pg_delte_wall_confirm('<?php _e('Are you sure you wish to delete this post? This action cannot be reversed.','profilegrid-group-wall');?>')" />
                </form>
            </div>
             <?php
        }
    }
    
    public function pg_group_is_user_can_delete_comment($comment_author_id,$comment_id,$post_id,$gid=false)
    {
        $path =  plugins_url( '../public/partials/images', __FILE__ );
        $pmrequests = new PM_request;
        $current_user = wp_get_current_user();
        $uid = $current_user->ID;
        $post_author_id = get_post_field( 'post_author', $post_id );
        //$group_leader_id = $pmrequests->profile_magic_check_is_group_leader($uid,$gid);
        $leaders = $pmrequests->pg_get_group_leaders($gid);
        if($uid ==$comment_author_id || $uid==$post_author_id || in_array($uid, $leaders))
        {
            ?>
            <div class="pg-group-wall-action">
                <form method="post" >
                <?php  wp_nonce_field('delete_pg_wall_post_comment');?>
                <input type="hidden" value="<?php echo esc_attr($comment_id);?>" name="wall_comment_id" />
                <input type="hidden" value="yes" name="delete_wall_comment_pg" />
                <input type="image" name="delete_pg_wall_comment" src="<?php echo $path;?>/popup-close.png" id="delete_pg_wall_comment" value="<?php _e('Delete This comment','profilegrid-group-wall');?>" onclick="return pg_delte_wall_confirm('<?php _e('Are you sure you wish to delete this comment? This action cannot be reversed.','profilegrid-group-wall');?>')" />
                </form>
            </div>
             <?php
        }
    }
    
    public function pg_group_wall_blog_post_comments($post_id,$num_comments,$gid,$pagenum=1,$limit=2)
    {
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
        $offset = ( $pagenum - 1 ) * $limit;
        $args = array('status' => 'approve',
                'orderby' => '',
                'order' => 'DESC',
                'number' => $limit,
                'offset'=> $offset,
                'post_id' => $post_id, // use post_id, not post_ID
        );
        $total_posts = $num_comments;
        $num_of_pages = ceil( $total_posts/$limit);
        //echo $num_of_pages;
        $pagination = $dbhandler->pm_get_pagination($num_of_pages,$pagenum); 
        $comments = get_comments($args);
        if(!empty($comments)):
        if($pagenum<=$num_of_pages)
        {
        foreach($comments as $comment) :
            //print_r($comment);die;
            $displayname = $pmrequests->pm_get_display_name($comment->user_id);
            $comment_time = strtotime($comment->comment_date);
        ?>
            <div class="pg-group-wall-comment-thread pm-dbfl">
                
                <div class="pg-group-wall-comment-author pm-difl">
                    <?php echo get_avatar($comment->user_id, 50, '', false, array('class' => 'pm-user-profile'));?>
                    </div>
                
                <div class="pg-group-wall-comment-content-wrap pm-difl">
                                        <div class="pg-group-wall-meta">

                                            <div class="pg-group-wall-author pm-color pm-difl"><?php echo $displayname; ?></div> <span> <?php printf(_x('%s ago', '%s = human-readable time difference', 'profilegrid-group-wall'), human_time_diff($comment_time, current_time('timestamp'))); ?></span>
                                            <div class="pg-delete-comment pm-difr">
                                                <?php $this->pg_group_is_user_can_delete_comment($comment->user_id, $comment->comment_ID,$post_id,$gid); ?>
                                            </div>
                                        </div>
                                        <div class="pg-group-wall-comment-content pm-difl"><?php echo $comment->comment_content; ?> </div>
                                    </div>
                
            </div>
        <?php
        endforeach;
        }
        endif;
        if($pagenum<$num_of_pages)
        {
        ?>
                <div class="pg-group-wall-more-btn pg-gw-block pm-dbfl"> 
                   <a onclick="load_more_pg_walls_comments('<?php echo $post_id;?>','<?php echo $num_comments;?>','<?php echo $gid;?>','<?php echo $pagenum + 1; ?>',this)"><?php _e('See all comments','profilegrid-group-wall');?></a>
                </div>
        <?php 
        }
    }
    
    

}
