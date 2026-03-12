<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Group_Wall
 * @subpackage Profilegrid_Group_Wall/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Group_Wall
 * @subpackage Profilegrid_Group_Wall/public
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Group_Wall_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_group_wall    The ID of this plugin.
	 */
	private $profilegrid_group_wall;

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
	 * @param      string    $profilegrid_group_wall       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_group_wall, $version ) {
                
		$this->profilegrid_group_wall = $profilegrid_group_wall;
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
		 * defined in Profilegrid_Group_Wall_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Group_Wall_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->profilegrid_group_wall, plugin_dir_url( __FILE__ ) . 'css/profilegrid-group-wall-public.css', array(), $this->version, 'all' );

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
		 * defined in Profilegrid_Group_Wall_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Group_Wall_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		wp_enqueue_script('jquery');
		wp_enqueue_script('jquery-ui-tabs');
		wp_enqueue_script( $this->profilegrid_group_wall, plugin_dir_url( __FILE__ ) . 'js/profilegrid-group-wall-public.js', array( 'jquery' ), $this->version, true );
                $error = array();
                $error['more'] = __('More','profilegrid-group-wall');
                $error['less'] = __('Less','profilegrid-group-wall');
                wp_localize_script( $this->profilegrid_group_wall, 'pm_group_wall_error_object',$error);
	}
        
        

        public function pg_createg_group_wall_post_type()
        {
            register_post_type( 'pg_groupwalls',
                array(
                  'labels' => array(
                    'name' => __( 'Group Wall','profilegrid-group-wall' ),
                    'singular_name' => __( 'Group Wall','profilegrid-group-wall' )
                  ),
                  'public' => true,
                  'has_archive' => true,
                  'rewrite' => array('slug' => 'pg_groupwalls'),
                  'supports' => array('title','editor','author','thumbnail','comments'),

                    // 'capabilities' => array(
                    //     'read'                   => 'read_pg_groupwalls',
                    //     'edit_post'              => 'edit_pg_groupwalls',
                    //     'edit_posts'             => 'edit_pg_groupwalls',
                    //     'edit_others_posts'      => 'edit_others_pg_groupwalls',
                    //     'publish_posts'          => 'publish_pg_groupwalls',
                    //     'delete_post'            => 'delete_pg_groupwalls',
                    //     'delete_others_posts'    => 'delete_others_pg_groupwalls',
                    //     'edit_published_posts'   => 'edit_published_pg_groupwalls',
                    //     'delete_published_posts' => 'delete_published_pg_groupwalls',
                    // ),
                )
              );
        }
        
        public function pg_show_group_wall_tab($uid,$gid)
        {
            $this->enqueue_scripts();
            $this->enqueue_styles();
            $dbhandler = new PM_DBhandler;
            $pmrequests = new PM_request;
            $ugid = array();
            if(!empty($uid))
            {
                $gids = $pmrequests->profile_magic_get_user_field_value($uid,'pm_group');
                $ugid = $pmrequests->pg_filter_users_group_ids($gids);
            }
            if($dbhandler->get_global_option_value('pm_enable_wall','0') && $dbhandler->get_global_option_value('pm_show_group_discussions_tab','1')=='1')
            {
                echo '<li class="pm-profile-tab pm-pad10"><a class="pm-dbfl" href="#pg-groupwalls">'. __('Discussions','profilegrid-group-wall').'</a></li>';
            }
            do_action('pg_group_wall_additional_tabs', $gid, $ugid);
        }
        
        public function pm_show_group_wall_content($uid,$gid)
        {
            $this->enqueue_scripts();
            $this->enqueue_styles();
            $dbhandler = new PM_DBhandler;
            
            $pmrequests = new PM_request;
            $ugid = array();
            if(!empty($uid))
            {
                $gids = $pmrequests->profile_magic_get_user_field_value($uid,'pm_group');
                $ugid = $pmrequests->pg_filter_users_group_ids($gids);
            }
            if($dbhandler->get_global_option_value('pm_enable_wall','0') && $dbhandler->get_global_option_value('pm_show_group_discussions_tab','1')=='1')
            {
                echo '<div id="pg-groupwalls" class="pm-dbfl">';
                if(in_array($gid,$ugid))
                {
                    include 'partials/pg-groupwalls.php';
                }
                else
                {
                    echo '<div class="pg-alert-warning pg-alert-info">'. esc_html__('Join this group to view and participate in group discussions.','profilegrid-group-wall').'</div>';
                }
                echo '</div>';
            }
            do_action('pg_group_wall_additional_content', $gid,$ugid);
        }
        
        public function register_shortcodes()
        {
            add_shortcode( 'PM_Add_WallPost', array( $this, 'profile_magic_add_wall_post' ) );
            add_shortcode( 'profilegrid_wall_post', array( $this, 'profile_magic_add_wall_post' ) );
        }
        
        public function profile_magic_add_wall_post($content)
        {
            $this->enqueue_scripts();
            $this->enqueue_styles();
            $dbhandler = new PM_DBhandler;
            if($dbhandler->get_global_option_value('pm_enable_wall','1')==1):
                return $this->profile_magic_get_template_html( 'profile-magic-add-wall', $content );	
            else:
               return  '<div class="pm-login-box-error">'.__('Admin has disabled Wall submissions. You cannot submit a new blog post at the moment.','profilegrid-group-wall').'</div>';
            endif;
        }
        
        private function profile_magic_get_template_html($template_name,$content,$attributes = null) 
        {
                if ( ! $attributes )$attributes = array();
                ob_start();
                do_action( 'profile_magic_before_' . $template_name );
                require( 'partials/' . $template_name . '.php');
                do_action( 'profile_magic_after_' . $template_name );
                $html = ob_get_contents();
                ob_end_clean();
                return $html;
        }
        
        public function profile_magic_get_pm_theme($type)
        {
            $this->enqueue_scripts();
            $this->enqueue_styles();
            $dbhandler = new PM_DBhandler;
            $pm_theme = $dbhandler->get_global_option_value('pm_style','default');
            $plugin_path = plugin_dir_path( __FILE__ );
            $wp_theme_dir = get_template_directory();
            $override_pm_theme_path = $wp_theme_dir . "/profilegrid-user-profiles-groups-and-communities/themes/";
            $override_pm_theme = $override_pm_theme_path.$pm_theme.'/'.$type.'.php';
            $default_pm_theme = $plugin_path.'partials/themes/'.$pm_theme.'/'.$type.'.php';
            if(file_exists($override_pm_theme))
            {
                $path = $override_pm_theme;
            }
            else if(file_exists($default_pm_theme))
            {
                $path = $default_pm_theme;
            }
            else
            {
                $path = $plugin_path.'partials/themes/default/'.$type.'.php';
            }

            return $path;
        }
        
        public function pm_load_pg_walls()
        {
            $this->enqueue_scripts();
            $this->enqueue_styles();
            $uid = filter_input(INPUT_POST, 'uid');
            $pagenum = filter_input(INPUT_POST, 'page');
            $pm_groupwall_function = new PG_Group_Wall_Functions;
            $pm_groupwall_function->pg_get_group_wall_posts($uid, $pagenum);
            die;
        }
        
        public function pm_load_pg_walls_comments()
        {
            $this->enqueue_scripts();
            $this->enqueue_styles();
            $postid = filter_input(INPUT_POST, 'postid');
            $pagenum = filter_input(INPUT_POST, 'page');
            $gid = filter_input(INPUT_POST, 'gid');
            $totalcomments = filter_input(INPUT_POST, 'totalcomments');
            $pm_groupwall_function = new PG_Group_Wall_Functions;
            $pm_groupwall_function->pg_group_wall_blog_post_comments($postid,$totalcomments,$gid,$pagenum);
            die;
        }
        
        public function pg_filter_wall_post_comment($location,$comment)
        {
            //print_r($comment);die;
            $postid = $comment->comment_post_ID;
            $posttype = get_post_type($postid);
            if($posttype=='pg_groupwalls')
            {
                return $_SERVER["HTTP_REFERER"].'#pg-groupwalls';
            }
            else
            {
                return $location;
            }
        }
        
        public function pg_filter_comment_form_defaults($defaults)
        {
           //return print_r($defaults);
        }
        
        public function pg_group_wall_register_shortcode()
        {
            add_shortcode( 'profilegrid_group_discussion', array( $this, 'profile_magic_shortcode_group_discussion' ) );
        }

        public function profile_magic_shortcode_group_discussion($content)
        {
            ob_start();
            $default_attributes = array( 'gid' => 0  );
            $current_user = wp_get_current_user();
            $uid = $current_user->ID;
            $attributes = shortcode_atts( $default_attributes, $content );
            echo '<div class="pmagic"><div class="pm-group-view pg-shortcode-content">';
            $this->pm_show_group_wall_content($uid,$attributes['gid']);
            echo '</div></div>';
            $html = ob_get_contents();
            ob_end_clean();
            return $html;
        }
        
}
