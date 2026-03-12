<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_user_slider
 * @subpackage Profilegrid_user_slider/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_user_slider
 * @subpackage Profilegrid_user_slider/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_user_slider_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $Profilegrid_user_slider    The ID of this plugin.
	 */
	private $Profilegrid_user_slider;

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
	 * @param      string    $Profilegrid_user_slider       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $Profilegrid_user_slider, $version ) {

		$this->Profilegrid_user_slider = $Profilegrid_user_slider;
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
		 * defined in Profilegrid_user_slider_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_user_slider_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) {
                wp_enqueue_style( $this->Profilegrid_user_slider, plugin_dir_url( __FILE__ ) . 'css/profilegrid-user-slider-admin.css', array(), $this->version, 'all' );
                
                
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
		 * defined in Profilegrid_user_slider_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_user_slider_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) {
                $dbhandler = new PM_DBhandler;
                wp_enqueue_script( $this->Profilegrid_user_slider, plugin_dir_url( __FILE__ ) . 'js/profilegrid-user-slider-admin.js', array( 'jquery','wp-color-picker' ), $this->version, true );
              
                
            }
	}
        
        public function Profilegrid_user_slider_admin_menu()
	{
                add_submenu_page("profilegrid_user_slider_admin_menu_hide",__("Groups Slider Settings","profilegrid_groups_slider"),__("Groups Slider Settings","profilegrid_groups_slider"),"manage_options","pm_users_slider_settings",array( $this, 'pm_users_slider_settings' ));
        }
	
        public function pm_users_slider_settings()
        {
            include 'partials/profilegrid-user-slider-admin-display.php';
        }
        
        public function Profilegrid_user_slider_add_option_setting_page()
        {
            include 'partials/profilegrid-user-slider-setting-option.php';
        }
        
        public function profile_magic_custom_notifications()
        {
            if (!class_exists('Profile_Magic') ) {
                    
                $this->profilegrid_custom_notification_installation();
                    //wp_die( "ProfileGrid Stripe won't work as unable to locate ProfileGrid plugin files." );
            }
            
           
        }
        
        public function profilegrid_custom_notification_installation()
        {
            $plugin_slug= 'profilegrid-user-profiles-groups-and-communities';
            $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
            $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo sprintf(__( "Profilegrid Groups Slider work with ProfileGrid Plugin. You can install it  from <a href='%s'>Here</a>.", 'profilegrid-user-slider'),$installUrl ); ?></p>
            </div>
            <?php
             $plugin = trim(basename(plugin_dir_path(dirname( __FILE__))).'/profilegrid-users-carousel-widget.php');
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
