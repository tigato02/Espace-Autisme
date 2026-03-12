<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Group_Multi_Admins
 * @subpackage Profilegrid_Group_Multi_Admins/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Group_Multi_Admins
 * @subpackage Profilegrid_Group_Multi_Admins/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Group_Multi_Admins_Admin {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $profilegrid_user_content    The ID of this plugin.
     */
    private $profilegrid_group_multi_admins;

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
     * @param      string    $profilegrid_user_content       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($profilegrid_group_multi_admins, $version) {

        $this->profilegrid_group_multi_admins = $profilegrid_group_multi_admins;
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
         * defined in Profilegrid_Group_Multi_Admins_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_Group_Multi_Admins_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        if (class_exists('Profile_Magic')) {
            wp_enqueue_style($this->profilegrid_group_multi_admins, plugin_dir_url(__FILE__) . 'css/profilegrid-group-multi-admins-admin.css', array(), $this->version, 'all');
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
         * defined in Profilegrid_User_Content_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_User_Content_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        $error = array();
        $error['no_user'] = __('Sorry, no user with this username in this group.','profilegrid-multi-group-managers');
        $error['select_multiple_secondary_admin'] = __('Select a Multiple Secondary Admins','profilegrid-multi-group-managers');
        $error['select_primary_admin'] = __('Select a Primary Admin','profilegrid-multi-group-managers');
        
        if (class_exists('Profile_Magic')) {
            wp_enqueue_script($this->profilegrid_group_multi_admins, plugin_dir_url(__FILE__) . 'js/profilegrid-group-multi-admins-admin.js', array('jquery'), $this->version, false);
            wp_register_script('profilegrid_select2_js', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js', null, null, true);
            wp_enqueue_script('profilegrid_select2_js');
            wp_localize_script( $this->profilegrid_group_multi_admins, 'pm_group_multi_admins_admin',$error);
        }
    }

    public function pm_multi_admin_option($gid) {
        include 'partials/profile-magic-multi-admin-option.php';
    }

    public function pm_admin_manager_option($gid, $group_options) {
        include 'partials/profile-magic-multi-admin_manager_option.php';
    }

    public function pm_multi_admin_notice_fun() {
        if (!class_exists('Profile_Magic')) {
            $this->Profile_Magic_installation();
        }
        if (!defined('PROGRID_MULTI_GROUP_VERSION')) {
            $this->Profile_Magic_update();
        }
    }

    public function Profile_Magic_installation() {
        $plugin_slug = 'profilegrid-user-profiles-groups-and-communities';
        $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
        $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php printf(__("Profilegrid Multi Group Managers work with ProfileGrid Plugin. You can install it  from <a href='%s'>Here</a>.","profilegrid-multi-group-managers"),$installUrl); ?></p>
        </div>
        <?php
        deactivate_plugins(plugin_basename( plugin_dir_path( __DIR__ ) ) . '/profilegrid-multi-group-managers.php');
    }

    public function Profile_Magic_update() {
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e("Please Update ProfileGrid to latest version for Multi Group Managers to work.",'profilegrid-multi-group-managers'); ?></p>
        </div>
        <?php
        deactivate_plugins('profilegrid-group-multi-admins/profilegrid-group-multi-admin.php');
    }

}
