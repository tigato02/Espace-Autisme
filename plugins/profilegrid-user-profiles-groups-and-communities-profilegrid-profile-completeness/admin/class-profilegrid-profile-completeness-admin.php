<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Profile_Completeness
 * @subpackage Profilegrid_Profile_Completeness/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Profile_Completeness
 * @subpackage Profilegrid_Profile_Completeness/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Profile_Completeness_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_profile_completeness    The ID of this plugin.
	 */
	private $profilegrid_profile_completeness;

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
	 * @param      string    $profilegrid_profile_completeness       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_profile_completeness, $version ) {

		$this->profilegrid_profile_completeness = $profilegrid_profile_completeness;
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
		 * defined in Profilegrid_Profile_Completeness_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Profile_Completeness_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
             if (class_exists('Profile_Magic') ) {
                    wp_enqueue_style( $this->profilegrid_profile_completeness, plugin_dir_url( __FILE__ ) . 'css/profilegrid-profile-completeness-admin.css', array(), $this->version, 'all' );
                    wp_register_style('profilegrid_select2_css', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css');
                    wp_enqueue_style('profilegrid_select2_css');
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
		 * defined in Profilegrid_Profile_Completeness_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Profile_Completeness_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
             wp_register_script('profilegrid_select2_js', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js', null, null, true);
            wp_enqueue_script('profilegrid_select2_js');
             if (class_exists('Profile_Magic') ) {
                 $error = array();
		$error['valid_email'] = __('Please enter a valid e-mail address.','profilegrid-user-profiles-groups-and-communities');
		$error['select_field_completeness'] = __('Select a Multiple Fields.','profilegrid-user-profiles-groups-and-communities');
                $error['completeness_no_fields'] = __('Sorry, there are no fields like this here.','profilegrid-user-profiles-groups-and-communities');
                $error['required_field'] = __('This is a required field.','profilegrid-user-profiles-groups-and-communities');
		
                wp_enqueue_script( $this->profilegrid_profile_completeness, plugin_dir_url( __FILE__ ) . 'js/profilegrid-profile-completeness-admin.js', array( 'jquery' ), $this->version, true );
                wp_localize_script( $this->profilegrid_profile_completeness, 'pm_error_object',$error);
                
            }
           
	}
        
        public function profilegrid_profile_completeness_admin_menu()
	{
                add_submenu_page("",__("Profile Completeness Settings","profilegrid-user-profile-completeness"),__("Profile Completeness Settings","profilegrid-user-profile-completeness"),"manage_options","pm_profile_completeness_settings",array( $this, 'pm_profile_completeness_settings' ));
        }
	
        public function pm_profile_completeness_settings()
        {
            include 'partials/profilegrid-profile-completeness-admin-display.php';
        }
        
        public function profilegrid_profile_completeness_add_option_setting_page()
        {
            include 'partials/profilegrid-profile-completeness-setting-option.php';
        }
        
        public function profile_magic_profile_completeness_notice_fun()
        {
            if (!class_exists('Profile_Magic') ) {
                    
                $this->profile_completeness_installation();
                    //wp_die( "ProfileGrid Stripe won't work as unable to locate ProfileGrid plugin files." );
            }
        }
        
        public function profile_completeness_installation()
        {
            $plugin_slug= 'profilegrid-user-profiles-groups-and-communities';
            $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
            $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo sprintf(__( "ProfileGrid Profile Completeness work with ProfileGrid Plugin. You can install it  from <a href='%s'>Here</a>.", 'profilegrid-user-profile-completeness' ),$installUrl); ?></p>
            </div>
            <?php
            $plugin = trim(basename(plugin_dir_path(dirname( __FILE__))).'/profilegrid-profile-completeness.php');
            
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
