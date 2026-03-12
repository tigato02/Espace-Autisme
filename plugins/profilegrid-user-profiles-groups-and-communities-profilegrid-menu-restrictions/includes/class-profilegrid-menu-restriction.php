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
 * @package    Profilegrid_Menu_Restriction
 * @subpackage Profilegrid_Menu_Restriction/includes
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
 * @package    Profilegrid_Menu_Restriction
 * @subpackage Profilegrid_Menu_Restriction/includes
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Menu_Restriction {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Profilegrid_Menu_Restriction_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $profilegrid_menu_restriction    The string used to uniquely identify this plugin.
	 */
	protected $profilegrid_menu_restriction;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the profilegrid menu restriction and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'PROFILEGRID_MENU_RESTRICTION_VERSION' ) ) {
			$this->version = PROFILEGRID_MENU_RESTRICTION_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->profilegrid_menu_restriction = 'profilegrid-menu-restriction';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Profilegrid_Menu_Restriction_Loader. Orchestrates the hooks of the plugin.
	 * - Profilegrid_Menu_Restriction_i18n. Defines internationalization functionality.
	 * - Profilegrid_Menu_Restriction_Admin. Defines all hooks for the admin area.
	 * - Profilegrid_Menu_Restriction_Public. Defines all hooks for the public side of the site.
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
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-profilegrid-menu-restriction-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-profilegrid-menu-restriction-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-profilegrid-menu-restriction-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-profilegrid-menu-restriction-public.php';
                
                require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-profilegrid-menu-restriction-edit-roles.php';
		
                $this->loader = new Profilegrid_Menu_Restriction_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Profilegrid_Menu_Restriction_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {

		$plugin_i18n = new Profilegrid_Menu_Restriction_i18n();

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

		$plugin_admin = new Profilegrid_Menu_Restriction_Admin( $this->get_profilegrid_menu_restriction(), $this->get_version() );
                
                
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		$this->loader->add_action( 'enqueue_block_editor_assets', $plugin_admin, 'enqueue_block_editor_assets' );
                $this->loader->add_action( 'wp_nav_menu_item_custom_fields', $plugin_admin, 'pg_nav_menu_custom_fields' , 10,2 );
                $this->loader->add_action( 'wp_update_nav_menu_item',$plugin_admin, 'pg_update_nav_menu_custom_fields', 10, 2 );
                $this->loader->add_action( 'admin_notices', $plugin_admin, 'profile_magic_Menu_Restriction_notice_fun' );                
                $this->loader->add_action( 'network_admin_notices', $plugin_admin, 'profile_magic_Menu_Restriction_notice_fun' );
	}       

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		$plugin_public = new Profilegrid_Menu_Restriction_Public( $this->get_profilegrid_menu_restriction(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
                if ( ! is_admin() ) {
			$this->loader->add_filter( 'wp_get_nav_menu_items', $plugin_public, 'pg_restrict_menu_items', 20 );
                        $this->loader->add_filter( 'render_block', $plugin_public, 'pg_restrict_block_navigation', 10, 2 );
		}       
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
	public function get_profilegrid_menu_restriction() {
		return $this->profilegrid_menu_restriction;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Profilegrid_Menu_Restriction_Loader    Orchestrates the hooks of the plugin.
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
