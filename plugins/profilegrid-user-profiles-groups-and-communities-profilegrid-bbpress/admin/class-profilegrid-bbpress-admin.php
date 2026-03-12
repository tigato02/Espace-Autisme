<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Bbpress
 * @subpackage Profilegrid_Bbpress/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Bbpress
 * @subpackage Profilegrid_Bbpress/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Bbpress_Admin {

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
	 * @param      string    $profilegrid_bbpress       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_bbpress, $version ) {

		$this->profilegrid_bbpress = $profilegrid_bbpress;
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
		 * defined in Profilegrid_Bbpress_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Bbpress_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) {
                $pmrequests = new PM_request;
                $is_pg_dashboard_page = $pmrequests->is_pg_dashboard_page();
                if($is_pg_dashboard_page):
		wp_enqueue_style( $this->profilegrid_bbpress, plugin_dir_url( __FILE__ ) . 'css/profilegrid-bbpress-admin.css', array(), $this->version, 'all' );
                endif;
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
		 * defined in Profilegrid_Bbpress_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Bbpress_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) {
                $pmrequests = new PM_request;
                $is_pg_dashboard_page = $pmrequests->is_pg_dashboard_page();
                if($is_pg_dashboard_page):
		wp_enqueue_script( $this->profilegrid_bbpress, plugin_dir_url( __FILE__ ) . 'js/profilegrid-bbpress-admin.js', array( 'jquery' ), $this->version, false );
                endif;
            }
	}
        
        public function profilegrid_bbpress_admin_menu()
	{
                add_submenu_page("pm_manage_groups_hide",__("bbPress SETTING","profilegrid-bbpress"),__("bbPress Settings","profilegrid-bbpress"),"manage_options","pm_bbpress_settings",array( $this, 'pm_bbpress_settings' ));
        }
	
        public function pm_bbpress_settings()
        {
            include 'partials/profilegrid-bbpress-admin-display.php';
        }
        
        public function profilegrid_bbpress_add_option_setting_page()
        {
            include 'partials/profilegrid-bbpress-setting-option.php';
        }
        
        public function profile_magic_bbpress_notice_fun()
        {
            if (!class_exists('Profile_Magic') ) {
                    
                $this->Bbpress_installation();
                    //wp_die( "ProfileGrid Stripe won't work as unable to locate ProfileGrid plugin files." );
            }
            
            if ( !class_exists( 'bbPress' ) ) 
            {
                $this->Bbpress_installation2();
            }
        }
        
        public function Bbpress_installation2()
        {
            $plugin_slug= 'bbpress';
            $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
            $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php _e( "Since you have deactivated bbPress, the ProfileGrid bbPress Extension has been automatically deactivated. You will have to manually turn it on when you activate bbPress.", 'profilegrid-bbpress' ); ?></p>
            </div>
            <?php
            $plugin = trim(basename(plugin_dir_path(dirname(__FILE__))) . '/profilegrid-bbpress.php');
            deactivate_plugins($plugin);
        }
        
        public function Bbpress_installation()
        {
            $plugin_slug= 'profilegrid-user-profiles-groups-and-communities';
            $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
            $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo sprintf(__( "ProfileGrid bbPress Extension works with ProfileGrid Plugin. <a href='%s'>Click here to install it.</a>", 'profilegrid-bbpress'),$installUrl ); ?></p>
            </div>
            <?php
            $plugin = trim(basename(plugin_dir_path(dirname(__FILE__))) . '/profilegrid-bbpress.php');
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
        
        public function profile_magic_bbpress_group_option($id,$group_options)
        {
            $dbhandler = new PM_DBhandler;
            if($dbhandler->get_global_option_value('pm_enable_bbpress','0')==1):
             include 'partials/profilegrid-bbpress-group-option.php';
            endif;
        }
        
        public function pm_bbpress_tabs_filters($pm_profile_tabs_status)
        {
            $dbhandler = new PM_DBhandler;
            $status = $dbhandler->get_global_option_value('pm_enable_bbpress','0');
            $check_ids = array();
            foreach($pm_profile_tabs_status as $oldtab)
            {
                $check_ids[] =$oldtab['id'];
            }
            if(!in_array('bbpress_forum',$check_ids))
            {
                $pm_profile_tabs_status['bbpress_forum'] = array('id'=>'bbpress_forum','title'=>__('Forum','profilegrid-bbpress'),'status'=>$status,'class'=>'');
            }
           
            
            return $pm_profile_tabs_status;
           
        }

}
