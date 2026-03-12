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
 * @package    Profilegrid_Group_Multi_Admins
 * @subpackage Profilegrid_Group_Multi_Admins/includes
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
 * @package    Profilegrid_Group_Multi_Admins
 * @subpackage Profilegrid_Group_Multi_Admins/includes
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Group_Multi_Admins {

    /**
     * The loader that's responsible for maintaining and registering all hooks that power
     * the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      Profilegrid_User_Content_Loader    $loader    Maintains and registers all hooks for the plugin.
     */
    protected $loader;

    /**
     * The unique identifier of this plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $profilegrid_user_content    The string used to uniquely identify this plugin.
     */
    protected $profilegrid_group_multi_admins;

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

        $this->profilegrid_group_multi_admins = '$profilegrid-group-multi-admins';
        $this->version = '2.2';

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
     * - Profilegrid_Group_Multi_Admins_Loader. Orchestrates the hooks of the plugin.
     * - Profilegrid_Group_Multi_Admins_i18n. Defines internationalization functionality.
     * - Profilegrid_Group_Multi_Admins_Admin. Defines all hooks for the admin area.
     * - Profilegrid_Group_Multi_Admins_Public. Defines all hooks for the public side of the site.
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
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-profilegrid-group-multi-admins-loader.php';

        /**
         * The class responsible for defining internationalization functionality
         * of the plugin.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-profilegrid-group-multi-admins-i18n.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-profilegrid-group-multi-admins-activator.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-profilegrid-group-multi-admins-deactivator.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-profilegrid-group-multi-admins-helper.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-profilegrid-group-multi-admins-request.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-profilegrid-group-multi-admins-html-generator.php';

        /**
         * The class responsible for defining all actions that occur in the admin area.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'admin/class-profilegrid-group-multi-admins-admin.php';

        /**
         * The class responsible for defining all actions that occur in the public-facing
         * side of the site.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'public/class-profilegrid-group-multi-admins-public.php';


        $this->loader = new Profilegrid_Group_Multi_Admins_Loader();
    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * Uses the Profilegrid_User_Content_i18n class in order to set the domain and to register the hook
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     */
    private function set_locale() {
        $plugin_i18n = new Profilegrid_Group_Multi_Admins_i18n();
        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
    }

    /**
     * Register all of the hooks related to the admin area functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_admin_hooks() {

        $plugin_admin = new Profilegrid_Group_Multi_Admins_Admin($this->get_profilegrid_group_multi_admins(), $this->get_version());

        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');
        $this->loader->add_action('profile_magic_multi_admin_option', $plugin_admin, 'pm_multi_admin_option', 10, 1);
        $this->loader->add_action('profile_magic_group_option', $plugin_admin, 'pm_admin_manager_option', 9, 2);
        $this->loader->add_action('profile_magic_group_management_option', $plugin_admin, 'pm_admin_manager_option', 9, 2);
        $this->loader->add_action('admin_notices', $plugin_admin, 'pm_multi_admin_notice_fun');
        $this->loader->add_action('network_admin_notices', $plugin_admin, 'pm_multi_admin_notice_fun');
    }

    /**
     * Register all of the hooks related to the public-facing functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_public_hooks() {
        $plugin_public = new Profilegrid_Group_Multi_Admins_Public($this->get_profilegrid_group_multi_admins(), $this->get_version());
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');
        $this->loader->add_action('profile_magic_group_setting_tab', $plugin_public, 'profile_magic_multi_admin_tab', 10, 2);
        $this->loader->add_action('profile_magic_group_setting_tab_content', $plugin_public, 'profile_magic_multi_admin_tab_content', 10, 2);
        $this->loader->add_action('wp_ajax_pm_get_all_admins_from_group', $plugin_public, 'pm_get_all_admins_from_group');
        $this->loader->add_action('wp_ajax_pm_add_admin', $plugin_public, 'pm_add_admin');
        $this->loader->add_action('wp_ajax_pm_remove_admin', $plugin_public, 'pm_remove_admin');
        $this->loader->add_action('wp_ajax_pm_send_message_to_admin', $plugin_public, 'pm_send_message_to_admin');
        $this->loader->add_action('pm_show_multi_admins', $plugin_public, 'show_total_multi_admins');
        $this->loader->add_action('pm_cog_option', $plugin_public, 'pm_make_admin_option', 10, 2);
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
    public function get_profilegrid_group_multi_admins() {
        return $this->profilegrid_group_multi_admins;
    }

    /**
     * The reference to the class that orchestrates the hooks with the plugin.
     *
     * @since     1.0.0
     * @return    Profilegrid_User_Content_Loader    Orchestrates the hooks of the plugin.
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
