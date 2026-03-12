<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_elementor_login_logout_widget
 * @subpackage Profilegrid_elementor_login_logout_widget/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_elementor_login_logout_widget
 * @subpackage Profilegrid_elementor_login_logout_widget/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_elementor_login_logout_widget_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $Profilegrid_elementor_login_logout_widget    The ID of this plugin.
	 */
	private $Profilegrid_elementor_login_logout_widget;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.1
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	private $minimum_elementor_version;

	private $minimum_php_version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $Profilegrid_elementor_login_logout_widget       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $Profilegrid_elementor_login_logout_widget, $version,$minimum_elementor_version,$minimum_php_version ) {

		$this->Profilegrid_elementor_login_logout_widget = $Profilegrid_elementor_login_logout_widget;
		$this->version = $version;
                $this->minimum_elementor_version = $minimum_elementor_version;
                $this->minimum_php_version = $minimum_php_version;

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
		 * defined in Profilegrid_elementor_login_logout_widget_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_elementor_login_logout_widget_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) {
                wp_enqueue_style( $this->Profilegrid_elementor_login_logout_widget, plugin_dir_url( __FILE__ ) . 'css/profilegrid-elementor-login-logout-widget-admin.css', array(), $this->version, 'all' );
                
                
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
		 * defined in Profilegrid_elementor_login_logout_widget_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_elementor_login_logout_widget_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) 
                {
                $dbhandler = new PM_DBhandler;
                wp_enqueue_script( $this->Profilegrid_elementor_login_logout_widget, plugin_dir_url( __FILE__ ) . 'js/profilegrid-elementor-login-logout-widget-admin.js', array( 'jquery','wp-color-picker' ), $this->version, true );
              
                
            }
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
                <p><?php echo sprintf(__( "Profilegrid Elementor Login Widget with ProfileGrid Plugin. You can install it  from <a href='%s'>Here</a>.", 'profilegrid-elementor-login-logout-widget'),$installUrl ); ?></p>
            </div>
            <?php
             $plugin = trim(basename(plugin_dir_path(dirname( __FILE__))).'/profilegrid-elementor-user-login.php');
               deactivate_plugins($plugin);

        }
        
        public function admin_notice_missing_main_plugin() 
        {
          //  $plugin = trim(basename(plugin_dir_path(dirname( __FILE__))).'/profilegrid-elementor-login-logout-widget.php');
          //  deactivate_plugins($plugin);
            if ( ! did_action( 'elementor/loaded' ) ) 
            {
            $plugin = trim(basename(plugin_dir_path(dirname( __FILE__))).'/profilegrid-elementor-user-login.php');
            deactivate_plugins($plugin);
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo sprintf(__( "Profilegrid Elementor Login Logout work with Elementor Plugin, you need to activate the Elementor plugin .", 'profilegrid-elementor-content-restrictions') ); ?></p>
            </div>
            <?php
            }
	}
        
        public function admin_notice_minimum_elementor_version() 
        {
		$plugin = trim(basename(plugin_dir_path(dirname( __FILE__))).'/profilegrid-elementor-user-login.php');
                deactivate_plugins($plugin);
		return sprintf(
			wp_kses(
				'<div class="notice notice-warning is-dismissible"><p><strong>"%1$s"</strong> requires <strong>"%2$s"</strong> version %3$s or greater.</p></div>',
				array(
					'div' => array(
						'class'  => array(),
						'p'      => array(),
						'strong' => array(),
					),
				)
			),
			'ProfileGrid Elementor Content Restrictions',
                        'Elementor',
			$this->minimum_elementor_version
		);
	}
        
        public function admin_notice_minimum_php_version() {
		deactivate_plugins( plugin_basename( ELEMENTOR_AWESOMESAUCE ) );

		return sprintf(
			wp_kses(
				'<div class="notice notice-warning is-dismissible"><p><strong>"%1$s"</strong> requires <strong>"%2$s"</strong> version %3$s or greater.</p></div>',
				array(
					'div' => array(
						'class'  => array(),
						'p'      => array(),
						'strong' => array(),
					),
				)
			),
			'ProfileGrid Elementor Content Restrictions',
			'Elementor',
			$this->minimum_php_version
		);
	}

	/**
	 * (Optional) Register a sidebar menu item under ProfileGrid.
	 * Kept minimal to avoid fatal errors when the expected callback is missing.
	 */
	public function profilegrid_custom_sidebar_menu_option() {
		// If the main ProfileGrid admin helper exposes a menu hook, call it; otherwise bail quietly.
		if ( class_exists( 'Profile_Magic_Admin' ) && method_exists( 'Profile_Magic_Admin', 'profilegrid_custom_sidebar_menu_option' ) ) {
			// Safely instantiate with default values.
			$admin = new Profile_Magic_Admin( 'profile-magic', $this->version );
			$admin->profilegrid_custom_sidebar_menu_option();
		}
		// If dependency not present, we simply do nothing to keep activation safe.
	}
        
        public function register_widgets()
        {
             if ( ! class_exists( 'Profile_Magic' ) || ! class_exists( '\\Elementor\\Plugin' ) ) {
                return;
             }
             require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/widget/class-pg-elementor-login-widget.php'; 
              \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_PG_Widget() );
        }

        public function deactivate_plugin() {
            $has_profilegrid = class_exists( 'Profile_Magic' );
            $has_elementor = did_action( 'elementor/loaded' ) || class_exists( '\\Elementor\\Plugin' );
            if ( $has_profilegrid && $has_elementor ) {
                return;
            }
            if ( ! function_exists( 'deactivate_plugins' ) ) {
                require_once ABSPATH . 'wp-admin/includes/plugin.php';
            }
            $plugin = trim( basename( plugin_dir_path( dirname( __FILE__ ) ) ) . '/profilegrid-elementor-user-login.php' );
            deactivate_plugins( $plugin );
        }

        
}
