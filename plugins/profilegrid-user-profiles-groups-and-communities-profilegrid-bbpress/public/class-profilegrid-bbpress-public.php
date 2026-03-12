<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Bbpress
 * @subpackage Profilegrid_Bbpress/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Bbpress
 * @subpackage Profilegrid_Bbpress/public
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Bbpress_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_bbpress    The ID of this plugin.
	 */
	private $profilegrid_bbpress;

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
	 * @param      string    $profilegrid_bbpress       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_bbpress, $version ) {

		$this->profilegrid_bbpress = $profilegrid_bbpress;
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
		 * defined in Profilegrid_Bbpress_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Bbpress_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->profilegrid_bbpress, plugin_dir_url( __FILE__ ) . 'css/profilegrid-bbpress-public.css', array(), $this->version, 'all' );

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
		 * defined in Profilegrid_Bbpress_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Bbpress_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		wp_enqueue_script('jquery');
		wp_enqueue_script('jquery-ui-tabs');
                wp_enqueue_script( $this->profilegrid_bbpress, plugin_dir_url( __FILE__ ) . 'js/profilegrid-bbpress-public.js', array( 'jquery' ), $this->version, true );
             
	}
        
        public function profile_magic_filter_bbpress_profile_url($url, $user_id, $user_nicename)
        {
            $pmrequest = new PM_request;
            $profile_url = $pmrequest->pm_get_user_profile_url($user_id);
            return $profile_url;
            //return $url;
        }
        
        public function pg_show_forum_tab($id,$newtab,$uid,$gid)
        {
            if($id=='bbpress_forum' && isset($newtab) && $newtab['status']=='1'):
                $this->enqueue_scripts();
                $this->enqueue_styles();
                $dbhandler = new PM_DBhandler;
                $options = maybe_unserialize($dbhandler->get_value('GROUPS','group_options',$gid,'id'));
                if($dbhandler->get_global_option_value('pm_enable_bbpress','0')==1 && isset($options['bbpress_enable_tab']) && $options['bbpress_enable_tab']==1)
                {
                    echo '<li class="pm-profile-tab pm-pad10"><a class="pm-dbfl" href="#bbpress_forum">'. esc_html($newtab['title']).'</a></li>';
                }
            endif;
        }
        
        public function pg_show_forum_tab_content($id,$newtab,$uid,$gid,$primary_gid)
        {
            if($id=='bbpress_forum' && isset($newtab) && $newtab['status']=='1'):
                $dbhandler = new PM_DBhandler;
                $options = maybe_unserialize($dbhandler->get_value('GROUPS','group_options',$primary_gid,'id'));
                if($dbhandler->get_global_option_value('pm_enable_bbpress','0')==1 && isset($options['bbpress_enable_tab']) && $options['bbpress_enable_tab']==1)
                {
                    echo '<div id="bbpress_forum" class="pm-dbfl">';
                    include 'partials/pg-forum-content.php';
                    echo '</div>';
                }
            endif;
        }
        
        public function pg_get_bbpress_user_topics($uid,$pagenum=1,$limit=10)
        {
            $dbhandler = new PM_DBhandler;
            $pmrequests = new PM_request;
            $offset = ( $pagenum - 1 ) * $limit;
            $args = array(
            'orderby'          => 'date',
            'order'            => 'DESC',
            'post_type'        => 'topic',
            'author'	   => $uid,
            'post_status'      => 'publish',
            'posts_per_page' => -1
            );
            $total_posts = count(get_posts( $args ));
            $args['posts_per_page'] = $limit;
            $args['offset']= $offset;
            $num_of_pages = ceil( $total_posts/$limit);
            if($pagenum<=$num_of_pages)
            {
                $query = new WP_Query( $args );
                while ( $query->have_posts() ) : $query->the_post();
                    $topic_id = get_the_ID(); 
                    ?>
                    <div class="pg-bbpress-list">
			<div class="pg-bbpress-title"><?php if ( bbp_get_topic_status( $topic_id ) == 'closed' ) { ?><i class="fa fa-lock" aria-hidden="true"></i><?php } ?><a href="<?php the_permalink(); ?>"><?php bbp_topic_title( $topic_id ); ?></a></div>
			<div class="pg-bbpress-item-meta">
				<span><?php _e('Voices','profilegrid-bbpress'); ?>: <?php echo bbp_get_topic_voice_count( $topic_id ); ?></span>
				<span><?php _e('Replies','profilegrid-bbpress'); ?>: <?php echo bbp_get_topic_reply_count( $topic_id ); ?></span>
				<?php echo ( bbp_get_topic_last_active_time( $topic_id ) ) ? '<span>' . sprintf(__('Last active %s','profilegrid-bbpress'), bbp_get_topic_last_active_time( $topic_id ) ) . '</span>' : ''; ?>
			</div>
                    </div>
                    <?php
                    
                endwhile;
                 if($pagenum<$num_of_pages):
                ?>
                <div class="pg-bbpress-topics-load-post  pm-dbfl">
                    <div class="pm-loader" style="display:none;"></div>
                    <span onclick="load_more_pg_bbpress_topics('<?php echo $uid;?>','<?php echo $pagenum + 1; ?>')"><?php _e('Load More','profilegrid-bbpress'); ?></span>
                </div>
                <?php
                endif;

            }
            else
            {
                echo '<div class="pg-alert-warning pg-alert-info"><span>';
                if($uid == get_current_user_id()):
                  printf(__("You haven't started any topic yet. You can start one now by going to the <a href='%s'>forums</a>.",'profilegrid-bbpress'),bbp_get_forums_url());
                else:
                    echo __('No topics started by','profilegrid-bbpress').' '.$pmrequests->pm_get_display_name($uid);
                endif;
                echo '</span></div>';
            }
            wp_reset_query();
        }
        
        public function pg_get_bbpress_user_replies($uid,$pagenum=1,$limit=10)
        {
            $dbhandler = new PM_DBhandler;
            $pmrequests = new PM_request;
            $offset = ( $pagenum - 1 ) * $limit;
            $args = array(
            'orderby'          => 'date',
            'order'            => 'DESC',
            'post_type'        => 'reply',
            'author'	   => $uid,
            'post_status'      => 'publish',
            'posts_per_page' => -1
            );
            $total_posts = count(get_posts( $args ));
            $args['posts_per_page'] = $limit;
            $args['offset']= $offset;
            $num_of_pages = ceil( $total_posts/$limit);
            if($pagenum<=$num_of_pages)
            {
                $query = new WP_Query( $args );
                while ( $query->have_posts() ) : $query->the_post();
                    $reply_id = get_the_ID();
                    ?>
                    <div class="pg-bbpress-list">
			<div class="pg-bbpress-title"><a href="<?php bbp_reply_url( $reply_id ); ?>"><?php bbp_reply_title( $reply_id ); ?></a></div>
			<div class="pg-bbpress-item-meta">
			<span><?php printf( __('This topic has %s more replies','profilegrid-bbpress'), bbp_get_topic_reply_count( bbp_get_reply_topic_id( $reply_id ) ) - 1 ); ?></span>
                        </div>
                    </div>
                    <?php
                    
                endwhile;
                 if($pagenum<$num_of_pages):
                ?>
                <div class="pg-bbpress-replies-load-post  pm-dbfl">
                    <div class="pm-loader" style="display:none;"></div>
                    <span onclick="load_more_pg_bbpress_replies('<?php echo $uid;?>','<?php echo $pagenum + 1; ?>')"><?php _e('Load More','profilegrid-bbpress'); ?></span>
                </div>
                <?php
                endif;

            }
            else
            {
                echo '<div class="pg-alert-warning pg-alert-info"><span>';
                if($uid == get_current_user_id()):
                    _e("You haven't replied to any topics yet.",'profilegrid-bbpress');
                else:
                    echo $pmrequests->pm_get_display_name($uid).' '.__("hasn't replied to any topics yet.",'profilegrid-bbpress');
                endif;
                echo '</span></div>';
                
            }
            wp_reset_query();
        }
        
        public function pg_get_bbpress_user_favorites($uid,$pagenum=1,$limit=10)
        {
            $topics = bbp_get_user_favorites_topic_ids($uid ); 
            if ( !$topics ) $topics = array('abc');
            $dbhandler = new PM_DBhandler;
            $pmrequests = new PM_request;
            $offset = ( $pagenum - 1 ) * $limit;
            $args = array(
            'orderby'          => 'date',
            'order'            => 'DESC',
            'post_type'        => 'topic',
            'post_status'      => 'publish',
            'posts_per_page' => -1,
            'post__in' => $topics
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
                $query = new WP_Query( $args );
                while ( $query->have_posts() ) : $query->the_post();
                    $topic_id = get_the_ID();
                    ?>
                    <div class="pg-bbpress-list">
			<div class="pg-bbpress-title"><?php if ( bbp_get_topic_status( $topic_id ) == 'closed' ) { ?><i class="fa fa-lock" aria-hidden="true"></i><?php } ?><a href="<?php the_permalink(); ?>"><?php bbp_topic_title( $topic_id ); ?></a>
                        
                        </div>
			<div class="pg-bbpress-desc">
				<span><?php _e('Voices','profilegrid-bbpress');?>: <?php echo bbp_get_topic_voice_count( $topic_id ); ?></span>
				<span><?php _e('Replies','profilegrid-bbpress');?>: <?php echo bbp_get_topic_reply_count( $topic_id ); ?></span>
				<?php echo ( bbp_get_topic_last_active_time( $topic_id ) ) ? '<span>' . sprintf(__('Last active %s','profilegrid-bbpress'), bbp_get_topic_last_active_time( $topic_id ) ) . '</span>' : ''; ?>
			</div>
                        <?php 
                        if(get_current_user_id()==$uid)
                        {?>
                        <div class="pg-bbpress-remove" > <a href="javascript:void(0)" onclick="pg_remove_user_favorite_topic(this,<?php echo $uid;?>,<?php echo $topic_id;?>,<?php echo $pagenum;?>)"> <?php _e('Remove','profilegrid-bbpress');?></a></div>
                            <?php
                        }
                        ?>
                    </div>
                    <?php
                    
                endwhile;
                 if($pagenum<$num_of_pages):
                ?>
                <div class="pg-bbpress-favorites-load-post  pm-dbfl">
                    <div class="pm-loader" style="display:none;"></div>
                    <span onclick="load_more_pg_bbpress_favorites('<?php echo $uid;?>','<?php echo $pagenum + 1; ?>')"><?php _e('Load More','profilegrid-bbpress'); ?></span>
                </div>
                <?php
                endif;

            }
            else
            {
                echo '<div class="pg-alert-warning pg-alert-info"><span>';
                if($uid == get_current_user_id()):
                    _e("You haven't marked any topic favorite.",'profilegrid-bbpress');
                else:
                    echo __('No topics marked favorite by','profilegrid-bbpress').' '.$pmrequests->pm_get_display_name($uid);
                endif;
                echo '</span></div>';
                
            }
            wp_reset_query();
        }
        
        public function pg_get_bbpress_user_subscribed($uid,$pagenum=1,$limit=10)
        {
            $subscribed_topics = bbp_get_user_subscribed_topic_ids($uid ); 
            $subscribed_forum = bbp_get_user_subscribed_forum_ids($uid);
            $subscribed = array_merge($subscribed_forum,$subscribed_topics);
            if ( !$subscribed ) $subscribed = array('abc');
            $dbhandler = new PM_DBhandler;
            $pmrequests = new PM_request;
            $offset = ( $pagenum - 1 ) * $limit;
            $args = array(
            'orderby'          => 'date',
            'order'            => 'DESC',
            'post_type'        => array('topic','forum'),
            'post_status'      => 'publish',
            'posts_per_page' => -1,
            'post__in' => $subscribed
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
                $query = new WP_Query( $args );
                while ( $query->have_posts() ) : $query->the_post();
                    $topic_id = get_the_ID();
                    $post_type = get_post_type($topic_id); 
                    ?>
                    <div class="pg-bbpress-list">
			<div class="pg-bbpress-title"><?php if ( bbp_get_topic_status( $topic_id ) == 'closed' ) { ?><i class="fa fa-lock" aria-hidden="true"></i><?php } ?><a href="<?php the_permalink(); ?>"><?php bbp_topic_title( $topic_id ); ?></a>
                        
                        </div>
                        <?php if($post_type=='forum'):
                          ?>
                        <div class="pg-bbpress-desc">
				<span><?php _e('Topics:','profilegrid-bbpress');?> <?php echo  bbp_get_forum_topic_count( $topic_id ); ?></span>
				
				<?php echo ( bbp_get_topic_last_active_time( $topic_id ) ) ? '<span>' . sprintf(__('Last active %s','profilegrid-bbpress'), bbp_get_topic_last_active_time( $topic_id ) ) . '</span>' : ''; ?>
			</div>
                        <?php
                        else:
                        ?>
                        <div class="pg-bbpress-desc">
				<span><?php _e('Voices:','profilegrid-bbpress');?> <?php echo bbp_get_topic_voice_count( $topic_id ); ?></span>
				<span><?php _e('Replies:','profilegrid-bbpress');?> <?php echo bbp_get_topic_reply_count( $topic_id ); ?></span>
				<?php echo ( bbp_get_topic_last_active_time( $topic_id ) ) ? '<span>' . sprintf(__('Last active %s','profilegrid-bbpress'), bbp_get_topic_last_active_time( $topic_id ) ) . '</span>' : ''; ?>
			</div>
                        <?php 
                        endif;
                        if(get_current_user_id()==$uid)
                        {?>
                        <div class="pg-bbpress-remove" ><a href="javascript:void(0)" onclick="pg_remove_user_subscribed_topic(this,<?php echo $uid;?>,<?php echo $topic_id;?>,<?php echo $pagenum;?>)"><?php _e('Remove','profilegrid-bbpress');?></a></div>
                            <?php
                        }
                        ?>
                    </div>
                    <?php
                    
                endwhile;
                 if($pagenum<$num_of_pages):
                ?>
                <div class="pg-bbpress-favorites-load-post  pm-dbfl">
                    <div class="pm-loader" style="display:none;"></div>
                    <span onclick="load_more_pg_bbpress_subscribed('<?php echo $uid;?>','<?php echo $pagenum + 1; ?>')"><?php _e('Load More','profilegrid-bbpress'); ?></span>
                </div>
                <?php
                endif;

            }
            else
            {
                echo '<div class="pg-alert-warning pg-alert-info"><span>';
                if($uid == get_current_user_id()):
                    _e("You haven't subscribed to any topic.",'profilegrid-bbpress');
                else:
                    echo $pmrequests->pm_get_display_name($uid).' '.__("hasn't subscribed to any topics.",'profilegrid-bbpress');
                endif;
                echo '</span></div>';
            }
            wp_reset_query();
        }
        
        public function load_more_pg_bbpress_topics()
        {
            $uid = filter_input(INPUT_POST, 'uid');
            $pagenum = filter_input(INPUT_POST, 'pagenum');
            $this->pg_get_bbpress_user_topics($uid, $pagenum);
            die;
        }
        
        public function load_more_pg_bbpress_replies()
        {
            $uid = filter_input(INPUT_POST, 'uid');
            $pagenum = filter_input(INPUT_POST, 'pagenum');
            $this->pg_get_bbpress_user_topics($uid, $pagenum);
            die;
        }
        
        public function load_more_pg_bbpress_favorites()
        {
            $uid = filter_input(INPUT_POST, 'uid');
            $pagenum = filter_input(INPUT_POST, 'pagenum');
            $this->pg_get_bbpress_user_favorites($uid, $pagenum);
            die;
        }
        
        public function pm_remove_bbpress_favorite_topic()
        {
            $uid = filter_input(INPUT_POST, 'uid');
            $topic_id = filter_input(INPUT_POST, 'topic_id');
            $pagenum = filter_input(INPUT_POST, 'pagenum');
             if(bbp_remove_user_favorite($uid, $topic_id))
             {
                 $this->pg_get_bbpress_user_favorites($uid,$pagenum);
             }
            die;
        }
        
        public function load_more_pg_bbpress_subscribed()
        {
            $uid = filter_input(INPUT_POST, 'uid');
            $pagenum = filter_input(INPUT_POST, 'pagenum');
            $this->pg_get_bbpress_user_subscribed($uid, $pagenum);
            die;
        }
        
        public function pm_remove_bbpress_subscribed_topic()
        {
            $uid = filter_input(INPUT_POST, 'uid');
            $topic_id = filter_input(INPUT_POST, 'topic_id');
            $pagenum = filter_input(INPUT_POST, 'pagenum');
             if(bbp_remove_user_subscription($uid, $topic_id))
             {
                 $this->pg_get_bbpress_user_subscribed($uid,$pagenum);
             }
            die;
        }
        
        public function pm_get_bbpress_users_total_susbscription($uid)
        {
            
            $topic_count = count(bbp_get_user_subscribed_topic_ids($uid));
            $forum_count = count(bbp_get_user_subscribed_forum_ids($uid));
            return $forum_count + $topic_count ;
	
        }
        
        public function pg_update_favorite_topic_count()
        {
             $uid = filter_input(INPUT_POST, 'uid');
             echo count( bbp_get_user_favorites_topic_ids( $uid ) );
             die;
        }
        
        public function pg_update_user_subscribed_count()
        {
            $uid = filter_input(INPUT_POST, 'uid');
            echo $this->pm_get_bbpress_users_total_susbscription($uid);
            die;
        }

    public function bbp_current_user_can_publish_topics_filter() {
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
        $user_id = get_current_user_id();
        if($dbhandler->get_global_option_value('pm_enable_bbpress','0')==1) {
            $gids = $pmrequests->profile_magic_get_user_field_value($user_id,'pm_group');
            $user_groups = $pmrequests->pg_filter_users_group_ids($gids);
            $gid = $pmrequests->pg_get_primary_group_id($user_groups);
            if(isset($gid) && $gid!='') {
                $options = maybe_unserialize($dbhandler->get_value('GROUPS','group_options',$gid,'id'));
                if(!isset($options['bbpress_create_topics']) || $options['bbpress_create_topics']=='0') {
                    return false;
                }else{
                    return true;
                }
            } else {
                return true;
            }
        }
    }

    public function bbp_current_user_can_publish_replies_filter() {
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
        $user_id = get_current_user_id();
        if($dbhandler->get_global_option_value('pm_enable_bbpress','0')==1) {
            $gids = $pmrequests->profile_magic_get_user_field_value($user_id,'pm_group');
            $user_groups = $pmrequests->pg_filter_users_group_ids($gids);
            $gid = $pmrequests->pg_get_primary_group_id($user_groups);
            if(isset($gid) && $gid!='') {
                $options = maybe_unserialize($dbhandler->get_value('GROUPS','group_options',$gid,'id'));
                if(!isset($options['bbpress_create_replies']) || $options['bbpress_create_replies']=='0') {
                    return false;
                }else{
                    return true;
                }
            } else {
                return true;
            }
        }
    }
        
    public function profile_magic_profile_tab_link_fun($id,$newtab,$uid,$gid,$primary_gid)
    {
        if(isset($newtab) && $newtab['status']=='1'):
            switch($id)
            {
                case 'bbpress_forum':
                    $this->pg_show_forum_tab($id,$newtab,$uid,$primary_gid);
                    break;
                
            }
        endif;
    }
    
    public function profile_magic_profile_tab_extension_content_fun($id,$newtab,$uid,$gid,$primary_gid)
    {
        if(isset($newtab) && $newtab['status']=='1'):
            switch($id)
            {
                case 'bbpress_forum':
                    $this->pg_show_forum_tab_content($id,$newtab,$uid,$gid,$primary_gid);
                    break;
               
            }
        endif;
    }
    
    public function pg_bbpress_register_shortcode()
    {
        add_shortcode( 'profilegrid_forum_area', array( $this, 'profile_magic_shortcode_user_forum_tab' ) );
    }
    
    public function profile_magic_shortcode_user_forum_tab($content)
    {
        $this->enqueue_scripts();
        $this->enqueue_styles();
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
        ob_start();
        $current_user = wp_get_current_user();
        $default_attributes = array( 'id' => $current_user->ID  );
        $attributes = shortcode_atts( $default_attributes, $content );
        $attributes['id'] = $current_user->ID;
        $uid = $attributes['id'];
        $user_exists = $pmrequests->pm_check_user_exist_by_id($attributes['id']);        
        if($attributes['id']!==0 && is_object($user_exists) && is_user_logged_in()):
            $gids = maybe_unserialize($pmrequests->profile_magic_get_user_field_value($attributes['id'],'pm_group'));
            $gid = $pmrequests->pg_filter_users_group_ids($gids);
            $primary_gid = $pmrequests->pg_get_primary_group_id($gid);
            echo '<div class="pmagic"><div class="pm-group-view pg-shortcode-content">';
            $options = maybe_unserialize($dbhandler->get_value('GROUPS','group_options',$primary_gid,'id'));
            if($dbhandler->get_global_option_value('pm_enable_bbpress','0')==1 && isset($options['bbpress_enable_tab']) && $options['bbpress_enable_tab']==1)
            {
                echo '<div id="bbpress_forum" class="pm-dbfl">';
                include 'partials/pg-forum-content.php';
                echo '</div>';
            }
            echo '</div></div>';
        endif;
        $html = ob_get_contents();
        ob_end_clean();
        return $html;
    }
}
