<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Menu_Integration
 * @subpackage Profilegrid_Menu_Integration/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Menu_Integration
 * @subpackage Profilegrid_Menu_Integration/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Menu_Integration_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_menu_integration    The ID of this plugin.
	 */
	private $profilegrid_menu_integration;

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
	 * @param      string    $profilegrid_menu_integration       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_menu_integration, $version ) {

		$this->profilegrid_menu_integration = $profilegrid_menu_integration;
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
		 * defined in Profilegrid_Menu_Integration_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Menu_Integration_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) {
                wp_enqueue_style( $this->profilegrid_menu_integration, plugin_dir_url( __FILE__ ) . 'css/profilegrid-menu-integration-admin.css', array(), $this->version, 'all' );           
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
		 * defined in Profilegrid_Menu_Integration_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Menu_Integration_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) {
            $pmrequests = new PM_request;
            $is_pg_dashboard_page = $pmrequests->is_pg_dashboard_page();
            if($is_pg_dashboard_page):
		wp_enqueue_script( $this->profilegrid_menu_integration, plugin_dir_url( __FILE__ ) . 'js/profilegrid-menu-integration-admin.js', array( 'jquery' ), $this->version, false );
            endif;
            }
	}
        
        public function profilegrid_menu_integration_admin_menu()
	{
                add_submenu_page("pm_manage_groups_hide",__("ProfileGrid Menu Integration","profilegrid-menu-integration"),__("ProfileGrid Menu Integration","profilegrid-menu-integration"),"manage_options","pm_menu_integration_settings",array( $this, 'pm_menu_integration_settings' ));
        }
	
        public function pm_menu_integration_settings()
        {
            include 'partials/profilegrid-menu-integration-admin-display.php';
        }
        
        public function profilegrid_menu_integration_add_option_setting_page()
        {
            include 'partials/profilegrid-menu-integration-setting-option.php';
        }
        
        public function profile_magic_display_name_notice_fun()
        {
            if (!class_exists('Profile_Magic') ) {
                    
                $this->Display_name_installation();
                    //wp_die( "ProfileGrid Stripe won't work as unable to locate ProfileGrid plugin files." );
            }
        }
        
        public function Display_name_installation()
        {
            $plugin_slug= 'profilegrid-user-profiles-groups-and-communities';
            $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
            $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo sprintf(__( "ProfileGrid Login Logout Menu work with ProfileGrid Plugin. You can install it  from <a href='%s'>Here</a>.", 'profilegrid-menu-integration'),$installUrl ); ?></p>
            </div>
            <?php
            $plugin = trim(basename(plugin_dir_path(dirname( __FILE__))).'/profilegrid-menu-integration.php');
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

}
