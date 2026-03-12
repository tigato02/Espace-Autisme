<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Front_End_Groups
 * @subpackage Profilegrid_Front_End_Groups/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Front_End_Groups
 * @subpackage Profilegrid_Front_End_Groups/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Front_End_Groups_Admin {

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
	 * @param      string    $profilegrid_front_end_groups       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_front_end_groups, $version ) {

		$this->profilegrid_front_end_groups = $profilegrid_front_end_groups;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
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
            if (class_exists('Profile_Magic') ) {
                wp_enqueue_style( $this->profilegrid_front_end_groups, plugin_dir_url( __FILE__ ) . 'css/profilegrid-front-end-groups-admin.css', array(), $this->version, 'all' );
            
            }
	}

	/**
	 * Register the JavaScript for the admin area.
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
            if (class_exists('Profile_Magic') ) {
                wp_enqueue_script( $this->profilegrid_front_end_groups, plugin_dir_url( __FILE__ ) . 'js/profilegrid-front-end-groups-admin.js', array( 'jquery' ), $this->version, false );
            
            }
	}
        
        public function Profilegrid_Front_End_Groups_admin_menu()
	{
                add_submenu_page("Profilegrid_Front_End_Groups_admin_menu_hide",__("Front End Groups Settings","profilegrid-front-end-group-creator"),__("Front End Groups Settings","profilegrid-front-end-group-creator"),"manage_options","pm_front_end_groups_settings",array( $this, 'pm_front_end_groups_settings' ));
        }
	
        public function pm_front_end_groups_settings()
        {
            include 'partials/profilegrid-front-end-groups-admin-display.php';
        }
        
        public function Profilegrid_Front_End_Groups_add_option_setting_page()
        {
            include 'partials/profilegrid-front-end-groups-setting-option.php';
        }
        
        public function profile_magic_Front_End_Groups_notice_fun()
        {
            if (!class_exists('Profile_Magic') ) {
                    
                $this->Front_end_Groups_installation();
                    //wp_die( "ProfileGrid Stripe won't work as unable to locate ProfileGrid plugin files." );
            }
        }
        
        public function Front_end_Groups_installation()
        {
            $plugin_slug= 'profilegrid-user-profiles-groups-and-communities';
            $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
            $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo sprintf(__( "ProfileGrid Frontend Groups work with ProfileGrid Plugin. You can install it  from <a href='%s'>Here</a>.", 'profilegrid-front-end-group-creator'),$installUrl ); ?></p>
            </div>
            <?php
            $plugin = trim(basename(plugin_dir_path(dirname( __FILE__))).'/profilegrid-front-end-groups.php');
            deactivate_plugins($plugin);
        }
        
      
        
        public function activate_sitewide_plugins($blog_id)
        {
            // Switch to new website
            $dbhandler = new PM_DBhandler;
            $activator = new Profile_Magic_Activator;
            switch_to_blog( $blog_id );
            // Activate
            foreach( array_keys( get_site_option( 'active_sitewide_plugins' ) ) as $plugin ) {
                do_action( 'activate_'  . $plugin, false );
                do_action( 'activate'   . '_plugin', $plugin, false );
                $activator->activate();
                
            }
            // Restore current website 
            restore_current_blog();
        }
        
        public function profile_magic_front_end_groups_group_option($id,$group_options)
        {
            $dbhandler = new PM_DBhandler;
            if($dbhandler->get_global_option_value('pm_enable_front_end_groups','0')==1):
             //include 'partials/profilegrid-front-end-groups-group-option.php';
            endif;
        }
        
        public function pg_frontend_group_shortcode($html)
        {
           $path =  plugin_dir_url(__FILE__);
            $pmrequest = new PM_request;
            $search_page = get_edit_post_link($pmrequest->pg_get_shortcode_page_id('PM_CUSTOM_GROUP'));
            $html = '<div class="pg-scsubblock">
            <div class="pg-scblock pg-sctitle">'.__("Group Creation Form","profilegrid-front-end-group-creator").'</div>
            <div class="pg-scblock"><a href="'.$search_page.'" target="_blank"><span class="pg-code">[PM_CUSTOM_GROUP]</span></a></div>
            <div class="pg-scblock"><img class="pg-scimg" src="'.$path.'partials/images/sc-12.png"></div>
            <div class="pg-scblock pg-scdesc">'.__("Allow registered users to create new Groups on front end. These Groups behave and work just like regular ProfileGrid groups.","profilegrid-front-end-group-creator").'</div>
            </div>';
            return $html;
        }
         
}
