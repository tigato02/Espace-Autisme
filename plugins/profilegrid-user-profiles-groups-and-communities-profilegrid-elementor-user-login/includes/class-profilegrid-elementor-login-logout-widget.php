<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_elementor_login_logout_widget
 * @subpackage Profilegrid_elementor_login_logout_widget/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Profilegrid_elementor_login_logout_widget
 * @subpackage Profilegrid_elementor_login_logout_widget/includes
 * @author     Your Name <email@example.com>
 */
class Profilegrid_elementor_login_logout_widget {

        
	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Profilegrid_elementor_login_logout_widget_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $Profilegrid_elementor_login_logout_widget    The string used to uniquely identify this plugin.
	 */
	protected $Profilegrid_elementor_login_logout_widget;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;
      
	protected $minimum_elementor_version;
	protected $minimum_php_version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
          
	
		$this->Profilegrid_elementor_login_logout_widget = 'profilegrid-elementor-login-logout-widget';
		$this->version = '1.0.0';
                $this->minimum_elementor_version = '2.0.0';
                $this->minimum_php_version = '7.0';
		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
                ob_start();
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Profilegrid_elementor_login_logout_widget_Loader. Orchestrates the hooks of the plugin.
	 * - Profilegrid_elementor_login_logout_widget_i18n. Defines internationalization functionality.
	 * - Profilegrid_elementor_login_logout_widget_Admin. Defines all hooks for the admin area.
	 * - Profilegrid_elementor_login_logout_widget_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-profilegrid-elementor-login-logout-widget-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-profilegrid-elementor-login-logout-widget-i18n.php';
                require_once plugin_dir_path(  dirname( __FILE__ )) . 'includes/class-profilegrid-elementor-login-logout-widget-activator.php';
                require_once plugin_dir_path( dirname( __FILE__ )   ) . 'includes/class-profilegrid-elementor-login-logout-widget-deactivator.php';
                
		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-profilegrid-elementor-login-logout-widget-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-profilegrid-elementor-login-logout-widget-public.php'; 
               
               
                $this->loader = new Profilegrid_elementor_login_logout_widget_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Profilegrid_elementor_login_logout_widget_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {
		$plugin_i18n = new Profilegrid_elementor_login_logout_widget_i18n();
		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private

	 */
	private function define_admin_hooks() {

		$plugin_admin = new Profilegrid_elementor_login_logout_widget_Admin( $this->get_Profilegrid_elementor_login_logout_widget(), $this->get_version(),$this->minimum_elementor_version,$this->minimum_php_version );

		$this->loader->add_action( 'admin_notices', $plugin_admin, 'profile_magic_custom_notifications' );
		$this->loader->add_action( 'network_admin_notices', $plugin_admin, 'profile_magic_custom_notifications' );
		$this->loader->add_action( 'admin_notices', $plugin_admin, 'admin_notice_missing_main_plugin' );
		$this->loader->add_action( 'network_admin_notices', $plugin_admin, 'admin_notice_missing_main_plugin' );
		$this->loader->add_action( 'admin_init', $plugin_admin, 'deactivate_plugin' );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
                $this->loader->add_action( 'admin_menu', $plugin_admin, 'profilegrid_custom_sidebar_menu_option' );
                // Register widgets
                $this->loader->add_action( 'elementor/widgets/widgets_registered',$plugin_admin, 'register_widgets');

		// Once we get here, We have passed all validation checks so we can safely include our widgets.
		//require_once 'class-widgets.php';
               
                
                
        }

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {
            $plugin_public = new Profilegrid_elementor_login_logout_widget_Public( $this->get_Profilegrid_elementor_login_logout_widget(), $this->get_version() );
            $this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
            $this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
           // $this->loader->add_action('wp_ajax_nopriv_pg_elementor_login',$plugin_public, 'pg_elementor_login',10,1);
       //      $this->loader->add_action('wp_ajax_pg_elementor_login',$plugin_public, 'pg_elementor_login',10,1);
            }

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_Profilegrid_elementor_login_logout_widget() {
		return $this->Profilegrid_elementor_login_logout_widget;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Profilegrid_elementor_login_logout_widget_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

        
	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}

}
