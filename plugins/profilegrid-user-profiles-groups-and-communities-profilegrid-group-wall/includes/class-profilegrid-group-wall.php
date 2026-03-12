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
 * @package    Profilegrid_Group_Wall
 * @subpackage Profilegrid_Group_Wall/includes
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
 * @package    Profilegrid_Group_Wall
 * @subpackage Profilegrid_Group_Wall/includes
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Group_Wall {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Profilegrid_Group_Wall_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $profilegrid_group_wall    The string used to uniquely identify this plugin.
	 */
	protected $profilegrid_group_wall;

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
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {

		$this->profilegrid_group_wall = 'profilegrid-group-wall';
		$this->version = '1.0.0';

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
	 * - Profilegrid_Group_Wall_Loader. Orchestrates the hooks of the plugin.
	 * - Profilegrid_Group_Wall_i18n. Defines internationalization functionality.
	 * - Profilegrid_Group_Wall_Admin. Defines all hooks for the admin area.
	 * - Profilegrid_Group_Wall_Public. Defines all hooks for the public side of the site.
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
                require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-profilegrid-group-wall-activator.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-profilegrid-group-wall-deactivator.php';
                require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-profilegrid-group-wall-loader.php';
                require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-profilegrid-group-wall-functions.php';
                require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-pm-helper-wall.php';
		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-profilegrid-group-wall-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-profilegrid-group-wall-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-profilegrid-group-wall-public.php';

		$this->loader = new Profilegrid_Group_Wall_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Profilegrid_Group_Wall_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {
		$plugin_i18n = new Profilegrid_Group_Wall_i18n();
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

		$plugin_admin = new Profilegrid_Group_Wall_Admin( $this->get_profilegrid_group_wall(), $this->get_version() );
                $this->loader->add_action( 'add_meta_boxes', $plugin_admin, 'profilegrid_group_wall_access_meta_box' );
                $this->loader->add_action( 'save_post', $plugin_admin, 'profile_magic_save_wall_access_meta' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
                $this->loader->add_action( 'admin_menu', $plugin_admin, 'profilegrid_group_wall_admin_menu' );
                $this->loader->add_action( 'profile_magic_setting_option', $plugin_admin, 'profilegrid_group_wall_add_option_setting_page' );
                $this->loader->add_action('wpmu_new_blog', $plugin_admin, 'activate_sitewide_plugins');
                $this->loader->add_action( 'admin_notices', $plugin_admin, 'profile_magic_wall_notice_fun' );
                $this->loader->add_action( 'network_admin_notices', $plugin_admin, 'profile_magic_wall_notice_fun' );
                $this->loader->add_filter('pg_filter_groupwall_shortcode', $plugin_admin, 'pg_groupwall_shortcode',10,1);
        }

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {
            $plugin_public = new Profilegrid_Group_Wall_Public( $this->get_profilegrid_group_wall(), $this->get_version() );
            //$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
            //$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
            $this->loader->add_action( 'init', $plugin_public, 'pg_createg_group_wall_post_type' );
            $this->loader->add_action('profile_magic_group_photos_tab',$plugin_public, 'pg_show_group_wall_tab',3,2);
            $this->loader->add_action('profile_magic_group_photos_tab_content',$plugin_public, 'pm_show_group_wall_content',3,2);
            $this->loader->add_action( 'init', $plugin_public, 'register_shortcodes' );
            $this->loader->add_action('wp_ajax_pm_load_pg_walls',$plugin_public,'pm_load_pg_walls');
            $this->loader->add_filter( 'comment_post_redirect', $plugin_public,'pg_filter_wall_post_comment', 10, 2 );
            //$this->loader->add_filter( 'comment_form_defaults', $plugin_public,'pg_filter_comment_form_defaults' );
            $this->loader->add_action('wp_ajax_pm_load_pg_walls_comments',$plugin_public,'pm_load_pg_walls_comments');
            $this->loader->add_action( 'init', $plugin_public, 'pg_group_wall_register_shortcode' );    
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
	public function get_profilegrid_group_wall() {
		return $this->profilegrid_group_wall;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Profilegrid_Group_Wall_Loader    Orchestrates the hooks of the plugin.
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
