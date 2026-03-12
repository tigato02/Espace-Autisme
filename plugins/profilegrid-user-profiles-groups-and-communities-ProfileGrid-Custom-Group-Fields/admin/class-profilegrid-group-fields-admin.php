<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Group_Fields
 * @subpackage Profilegrid_Group_Fields/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Group_Fields
 * @subpackage Profilegrid_Group_Fields/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Group_Fields_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_group_fields    The ID of this plugin.
	 */
	private $profilegrid_group_fields;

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
	 * @param      string    $profilegrid_group_fields       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_group_fields, $version ) {

		$this->profilegrid_group_fields = $profilegrid_group_fields;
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
		 * defined in Profilegrid_Group_Fields_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Group_Fields_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) {
                $pmrequests = new PM_request;
                wp_enqueue_style( $this->profilegrid_group_fields, plugin_dir_url( __FILE__ ) . 'css/profilegrid-group-fields-admin.css', array(), $this->version, 'all' );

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
		 * defined in Profilegrid_Group_Fields_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Group_Fields_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) {
            $pmrequests = new PM_request;
                $error = array();
                wp_enqueue_script( $this->profilegrid_group_fields, plugin_dir_url( __FILE__ ) . 'js/profilegrid-group-fields-admin.js', array( 'jquery' ), $this->version, false );
                $error['thier_answer'] = __('Their answer','profilegrid-custom-group-fields');	
                $error['field_label'] = __('Field Label','profilegrid-custom-group-fields');	
                $error['delete'] = __('Delete','profilegrid-custom-group-fields');
                $error['field_value'] = __('Field Value','profilegrid-custom-group-fields');
 		wp_localize_script( $this->profilegrid_group_fields, 'pm_custom_group_fields_error_object',$error);
            }
            
	}
        
        public function Profilegrid_Group_Fields_admin_menu()
	{
                add_submenu_page("",__('Group Fields Settings','profilegrid-custom-group-fields'),__('Group Fields Settings','profilegrid-custom-group-fields'),"manage_options","pm_group_fields_settings",array( $this, 'pm_group_fields_settings' ));
        }
	
        public function pm_group_fields_settings()
        {
            include 'partials/profilegrid-group-fields-admin-display.php';
        }
        
        public function Profilegrid_Group_Fields_add_option_setting_page()
        {
            include 'partials/profilegrid-group-fields-setting-option.php';
        }
        
        public function profile_magic_group_fields_notice_fun()
        {
            if (!class_exists('Profile_Magic') ) {
                    
                $this->Group_fields_installation();
                    //wp_die( "ProfileGrid Stripe won't work as unable to locate ProfileGrid plugin files." );
            }
        }
        
        public function Group_fields_installation()
        {
            $plugin_slug= 'profilegrid-user-profiles-groups-and-communities';
            $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
            $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo sprintf(__( "ProfileGrid Custom Group Fields work with ProfileGrid Plugin. You can install it  from <a href='%s'>Here</a>.", 'profilegrid-custom-group-fields'),$installUrl ); ?></p>
            </div>
            <?php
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
        
        public function profile_magic_group_fields_group_option($id,$group_options)
        {
            $dbhandler = new PM_DBhandler;
            if($dbhandler->get_global_option_value('pm_enable_group_fields','0')==1):
             include 'partials/profilegrid-group-fields-group-option.php';
            endif;
        }
        
         
}
