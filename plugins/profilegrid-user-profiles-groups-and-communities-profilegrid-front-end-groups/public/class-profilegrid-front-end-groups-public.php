<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Front_End_Groups
 * @subpackage Profilegrid_Front_End_Groups/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Front_End_Groups
 * @subpackage Profilegrid_Front_End_Groups/public
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Front_End_Groups_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_front_end_groups    The ID of this plugin.
	 */
	private $profilegrid_front_end_groups;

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
	 * @param      string    $profilegrid_front_end_groups       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_front_end_groups, $version ) {

		$this->profilegrid_front_end_groups = $profilegrid_front_end_groups;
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
		 * defined in Profilegrid_Front_End_Groups_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Front_End_Groups_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->profilegrid_front_end_groups, plugin_dir_url( __FILE__ ) . 'css/profilegrid-front-end-groups-public.css', array(), $this->version, 'all' );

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
		 * defined in Profilegrid_Front_End_Groups_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Front_End_Groups_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
                wp_enqueue_script( $this->profilegrid_front_end_groups, plugin_dir_url( __FILE__ ) . 'js/profilegrid-front-end-groups-public.js', array( 'jquery' ), $this->version, false );
             
	}
        
        public function profile_magic_show_front_end_groups_option($group_options)
        {
            
            
            
            //  Enter your code here...
       }
        public function register_shortcodes()
        {
            add_shortcode( 'PM_CUSTOM_GROUP', array( $this, 'profilegrid_front_End_group' ) );
            add_shortcode( 'profilegrid_new_group', array( $this, 'profilegrid_front_End_group' ) );
        }
        

        public function profilegrid_front_End_group($content)
        {
            ob_start();
            $this->enqueue_scripts();
            $this->enqueue_styles();
            $dbhandler = new PM_DBhandler;
            $pmrequests = new PM_request;
            $current_user = wp_get_current_user();
            $uid=$current_user->ID;
            if($dbhandler->get_global_option_value('pm_enable_front_end_groups','0')==1)
            {
                if($uid !=0)
                {
                    require( 'profile_magic_custom_group.php');
                }
                else
                {
                    $redirect_url = $pmrequests->profile_magic_get_frontend_url('pm_user_login_page',site_url('/wp-login.php'));
                    $redirect_url = add_query_arg( 'errors','loginrequired', $redirect_url );
                    wp_redirect( $redirect_url );
                    exit;	
                }
            }
            else
            {
                echo __('To allow creation of Groups, “Frontend Group Creator” needs to be enabled in global settings.'.'profilegrid-front-end-group-creator');
            }
            $html = ob_get_contents();
            ob_end_clean();
            return $html;
        }
        
}
?>