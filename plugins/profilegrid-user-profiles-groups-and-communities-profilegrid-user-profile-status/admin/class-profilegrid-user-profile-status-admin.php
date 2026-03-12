<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_User_Profile_Status
 * @subpackage Profilegrid_User_Profile_Status/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_User_Profile_Status
 * @subpackage Profilegrid_User_Profile_Status/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_User_Profile_Status_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_user_profile_status    The ID of this plugin.
	 */
	private $profilegrid_user_profile_status;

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
	 * @param      string    $profilegrid_user_profile_status       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_user_profile_status, $version ) {

		$this->profilegrid_user_profile_status = $profilegrid_user_profile_status;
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
		 * defined in Profilegrid_User_Profile_Status_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_User_Profile_Status_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
             if (class_exists('Profile_Magic') ) {
                    wp_enqueue_style( $this->profilegrid_user_profile_status, plugin_dir_url( __FILE__ ) . 'css/profilegrid-user-profile-status-admin.css', array(), $this->version, 'all' );
                    wp_enqueue_style( 'select2', plugin_dir_url( __FILE__ ) . 'css/select2.css', array(), $this->version, 'all' );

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
		 * defined in Profilegrid_User_Profile_Status_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_User_Profile_Status_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
             wp_enqueue_script('jquery');
             wp_enqueue_style( 'wp-color-picker' ); 
             wp_enqueue_script('jquery-ui-autocomplete');
             if (class_exists('Profile_Magic') ) {
                wp_enqueue_script( $this->profilegrid_user_profile_status, plugin_dir_url( __FILE__ ) . 'js/profilegrid-user-profile-status-admin.js', array( 'jquery' ), $this->version, true );
                wp_enqueue_script( 'select2', plugin_dir_url( __FILE__ ) . 'js/select2.js', array( 'jquery' ), $this->version, false );
            }
	}
        
        public function profilegrid_user_profile_status_admin_menu()
	{
            add_submenu_page("profilegrid_user_profile_status_admin_menu_hide",__("Profile Status Settings","profilegrid-user-profile-status"),__("Profile Status Settings","profilegrid-user-profile-status"),"manage_options","pm_profile_user_status_settings",array( $this, 'pm_profile_user_status_settings' ));

        }
        
       public function profilegrid_user_profile_status_add_option_setting_page()
       {
           include 'partials/profilegrid-user-profile-status-setting-option.php';
       }
        
       public function pm_profile_user_status_settings()
       {
           include 'partials/profilegrid-user-profile-status-admin-display.php';
       }
        
        public function profile_magic_profile_labels_notice_fun()
        {
            if (!class_exists('Profile_Magic') ) {
                    
                $this->Profile_labels_installation();
                    //wp_die( "ProfileGrid Stripe won't work as unable to locate ProfileGrid plugin files." );
            }
        }
        
        public function Profile_labels_installation()
        {
            $plugin_slug= 'profilegrid-user-profiles-groups-and-communities';
            $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
            $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo sprintf(__( "ProfileGrid User Profile Status work with ProfileGrid Plugin. You can install it  from <a href='%s'>Here</a>.", 'profilegrid-user-profile-status' ),$installUrl); ?></p>
            </div>
            <?php
            $plugin = trim(basename(plugin_dir_path(dirname(__FILE__))) . '/profilegrid-user-profile-status.php');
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

	public function profilegrid_user_profile_status_maybe_create_tables() {
	if ( ! class_exists( 'Profile_Magic' )
		|| ! class_exists( 'Profilegrid_User_Profile_Status_Activator' )
		|| ! class_exists( 'PM_Helper_USER_STATUS' )
		|| ! class_exists( 'PM_Helper_STATUS_VIEWS' ) ) {
		return;
	}

	global $wpdb;
	$tables = array(
		(new PM_Helper_USER_STATUS())->get_db_table_name( 'USER_STATUS' ),
		(new PM_Helper_STATUS_VIEWS())->get_db_table_name( 'STATUS_VIEWS' ),
	);

	foreach ( $tables as $table_name ) {
		$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table_name ) ) );
		if ( $exists !== $table_name ) {
			$activator = new Profilegrid_User_Profile_Status_Activator();
			$activator->create_table();
			break;
		}
	}
}
        
        
}
