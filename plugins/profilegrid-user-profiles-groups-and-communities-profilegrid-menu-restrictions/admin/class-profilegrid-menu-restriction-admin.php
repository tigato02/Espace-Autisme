<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Menu_Restriction
 * @subpackage Profilegrid_Menu_Restriction/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the profilegrid menu restriction, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Menu_Restriction
 * @subpackage Profilegrid_Menu_Restriction/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Menu_Restriction_Admin {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $profilegrid_menu_restriction    The ID of this plugin.
     */
    private $profilegrid_menu_restriction;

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
     * @param      string    $profilegrid_menu_restriction       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($profilegrid_menu_restriction, $version) {

        $this->profilegrid_menu_restriction = $profilegrid_menu_restriction;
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
         * defined in Profilegrid_Menu_Restriction_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_Menu_Restriction_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_style($this->profilegrid_menu_restriction, plugin_dir_url(__FILE__) . 'css/profilegrid-menu-restriction-admin.css', array(), $this->version, 'all');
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
         * defined in Profilegrid_Menu_Restriction_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_Menu_Restriction_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_script('jquery');
        wp_enqueue_script($this->profilegrid_menu_restriction, plugin_dir_url(__FILE__) . 'js/profilegrid-menu-restriction-admin.js', array('jquery'), $this->version, false);
    }

    public function enqueue_block_editor_assets() {
        if ( ! function_exists( 'wp_is_block_theme' ) || ! wp_is_block_theme() ) {
            return;
        }

        $groups = array();
        if ( class_exists( 'PM_DBhandler' ) ) {
            $dbhandler = new PM_DBhandler;
            $group_results = $dbhandler->get_all_result( 'GROUPS' );
            if ( ! empty( $group_results ) && is_array( $group_results ) ) {
                foreach ( $group_results as $group ) {
                    if ( ! isset( $group->id ) ) {
                        continue;
                    }
                    $groups[] = array(
                        'id' => absint( $group->id ),
                        'name' => isset( $group->group_name ) ? (string) $group->group_name : '',
                    );
                }
            }
        }

        wp_enqueue_script(
            $this->profilegrid_menu_restriction . '-block-editor',
            plugin_dir_url( __FILE__ ) . 'js/profilegrid-menu-restriction-block-editor.js',
            array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-edit-post', 'wp-block-editor', 'wp-compose', 'wp-hooks', 'wp-i18n' ),
            $this->version,
            true
        );

        wp_localize_script(
            $this->profilegrid_menu_restriction . '-block-editor',
            'PGMenuRestriction',
            array(
                'groups' => $groups,
                'visibilityOptions' => array(
                    array( 'label' => __( 'No Restriction', 'profilegrid-menu-restrictions' ), 'value' => '6' ),
                    array( 'label' => __( 'Logged In Users only', 'profilegrid-menu-restrictions' ), 'value' => '4' ),
                    array( 'label' => __( 'Guest Users only', 'profilegrid-menu-restrictions' ), 'value' => '5' ),
                    array( 'label' => __( 'Members of', 'profilegrid-menu-restrictions' ), 'value' => '1' ),
                    array( 'label' => __( 'Excluding Members of', 'profilegrid-menu-restrictions' ), 'value' => '2' ),
                    array( 'label' => __( 'Group Managers of', 'profilegrid-menu-restrictions' ), 'value' => '3' ),
                ),
            )
        );
    }

    public function profile_magic_Menu_Restriction_notice_fun() {
        global $wp_version;
        if ($wp_version < '5.4') {
            $this->Menu_Restriction_installation1();
        } else {
            if (!class_exists('Profile_Magic')) {
                $this->Menu_Restriction_installation();
            }
        }
    }

    public function Menu_Restriction_installation() {

        $plugin_slug = 'profilegrid-user-profiles-groups-and-communities';
        $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
        $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php printf(__("ProfileGrid Menu Restriction work with ProfileGrid Plugin. You can install it  from <a href='%s'>Here</a>.", "profilegrid-menu-restrictions"), $installUrl); ?></p>

        </div>
        <?php
        $plugin = trim(basename(plugin_dir_path(dirname(__FILE__))) . '/profilegrid-menu-restriction.php');
        deactivate_plugins($plugin);
    }

    public function Menu_Restriction_installation1() {
        ?>
        <div class="notice notice-success is-dismissible">

            <p><?php printf(__("ProfileGrid Menu Restriction Required WP version 5.4 or above.", 'profilegrid-menu-restrictions'), ''); ?></p>
        </div>
        <?php
        $plugin = trim(basename(plugin_dir_path(dirname(__FILE__))) . '/profilegrid-menu-restriction.php');
        //echo $plugin;
        deactivate_plugins($plugin);
    }

    public function Profile_Magic_update() {
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e("Please Update ProfileGrid to latest version for ProfileGrid Menu Restriction to work.", 'profilegrid-menu-restrictions'); ?></p>
        </div>
        <?php
        deactivate_plugins('profilegrid-menu-restriction/profilegrid-menu-restriction.php');
    }

    public function pg_nav_menu_custom_fields($item_id, $item) {
        $dbhandler = new PM_DBhandler;
        $groups = $dbhandler->get_all_result('GROUPS');

        $pg_nav_menu_visibility_option = get_post_meta($item_id, 'pg_nav_menu_visibility_option', true);
        $pg_nav_menu_selected_groups = maybe_unserialize(get_post_meta($item_id, 'pg_nav_menu_selected_groups', true));
        ?>

        <?php wp_nonce_field('save_pg_nav_menu_post_meta'); ?>

        <div class="field-custom_menu_meta description-wide pg-menu-restriction" style="margin: 5px 0;">
            <span class="description"><?php _e("Restrict access to: ", 'profilegrid-menu-restrictions'); ?></span>
            <br />
            <br />    
            <input type="hidden" name="pg-nav-menu-id" class="pg-nav-menu-id" value="<?php echo $item_id; ?>" />
            <div class="pm_checkbox_required">
                <div class="pg_li_class"> 
                    <input onchange="get_menu_val(this);" type="radio" class="pm_toggle"  name="pg_nav_menu_visibility_option[<?php echo $item_id; ?>]" id="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_1" value="1" style="display:none;" onClick="pm_show_hide(this, 'pg_groups_list_<?php echo $item_id; ?>')"  <?php checked($pg_nav_menu_visibility_option, '1'); ?>>
                    <label for="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_1"></label>
                    <?php _e('Members of ', 'profilegrid-menu-restrictions'); ?>
                </div>
                <div class="pg_li_class">
                    <input onchange="get_menu_val(this);"  type="radio" class="pm_toggle" name="pg_nav_menu_visibility_option[<?php echo $item_id; ?>]" id="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_2" value="2" style="display:none;" onClick="pm_show_hide(this, 'pg_groups_list_<?php echo $item_id; ?>')" <?php checked($pg_nav_menu_visibility_option, '2'); ?>>
                    <label for="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_2"></label>
                    <?php _e('Excluding Members of ', 'profilegrid-menu-restrictions'); ?>
                </div>
                <div class="pg_li_class">
                    <input onchange="get_menu_val(this);"  type="radio" class="pm_toggle" name="pg_nav_menu_visibility_option[<?php echo $item_id; ?>]" id="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_3" value="3" style="display:none;" onClick="pm_show_hide(this, 'pg_groups_list_<?php echo $item_id; ?>')" <?php checked($pg_nav_menu_visibility_option, '3'); ?>>
                    <label for="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_3"></label>
                    <?php _e('Group Managers of ', 'profilegrid-menu-restrictions'); ?>
                </div>
                    <div class="pg_li_class">
                    <input onchange="get_menu_val(this);"  type="radio" class="pm_toggle" name="pg_nav_menu_visibility_option[<?php echo $item_id; ?>]" id="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_4" value="4" style="display:none;" onClick="pm_show_hide(this, 'pg_groups_list_<?php echo $item_id; ?>')" <?php checked($pg_nav_menu_visibility_option, '4'); ?>>
                    <label for="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_4"></label>
                    <?php _e('Logged In Users only ', 'profilegrid-menu-restrictions'); ?>
                </div>
                    <div class="pg_li_class">
                    <input onchange="get_menu_val(this);"  type="radio" class="pm_toggle" name="pg_nav_menu_visibility_option[<?php echo $item_id; ?>]" id="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_5" value="5" style="display:none;" onClick="pm_show_hide(this, 'pg_groups_list_<?php echo $item_id; ?>')" <?php checked($pg_nav_menu_visibility_option, '5'); ?>>
                    <label for="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_5"></label>
                    <?php _e('Guest Users only ', 'profilegrid-menu-restrictions'); ?>
                </div>
                <div class="pg_li_class">
                    <input onchange="get_menu_val(this);"  type="radio" class="pm_toggle" name="pg_nav_menu_visibility_option[<?php echo $item_id; ?>]" id="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_6" value="6" style="display:none;" onClick="pm_show_hide(this, 'pg_groups_list_<?php echo $item_id; ?>')" <?php checked($pg_nav_menu_visibility_option, '6'); ?>>
                    <label for="pg_nav_menu_visibility_option_<?php echo $item_id; ?>_6"></label>
                    <?php _e('No Restriction', 'profilegrid-menu-restrictions'); ?>
                </div>
            </div>
        </div>

                        <?php 
                        if (isset($groups)): //echo $pg_nav_menu_visibility_option.'-'; 
                            ?><div class="childfieldsrow pg-childfieldsrow " id="pg_groups_list_<?php echo $item_id; ?>" style="<?php if ($pg_nav_menu_visibility_option != 0 && $pg_nav_menu_visibility_option == 4 && $pg_nav_menu_visibility_option == 5) {
                                echo 'display:block;';
                            } elseif($pg_nav_menu_visibility_option == 1 || $pg_nav_menu_visibility_option == 2 || $pg_nav_menu_visibility_option == 3){
                                echo 'display:block;';
                            }else{
                                echo 'display:none;';
                            } ?> " > 
                <div class="pg_group_select_mr"><?php _e('ProfileGrid Groups: ', 'profilegrid-menu-restrictions'); ?></div> <br />
                <div class="pg-role-input-holder-wrap" style="<?php if ($pg_nav_menu_visibility_option == 4 && $pg_nav_menu_visibility_option == 5  ){echo 'visibility: hidden;';} ?>">
            <?php
            foreach ($groups as $group) {
                ?>
                        <div class="pg-role-input-holder" >
                            <input type="checkbox"  name="pg_nav_menu_selected_groups[<?php echo $item_id; ?>][<?php echo $group->id; ?>]" id=" <?php echo $group->group_name . '_' . $group->id; ?>" value="<?php echo $group->id; ?>" <?php if (!empty($pg_nav_menu_selected_groups) && in_array($group->id, $pg_nav_menu_selected_groups)) {
                    echo 'checked=checked';
                } ?> />
                            <label for="ristriction-<?php echo $group->group_name; ?>-for-<?php echo $group->id; ?>"><?php echo $group->group_name; ?></label>
                        </div>
                        <?php
                    }
                    ?></div>
            </div>
            <?php
        endif;
    }

    public function pg_update_nav_menu_custom_fields($menu_id, $menu_item_db_id) {
        $retrieved_nonce = filter_input(INPUT_POST, '_wpnonce');
        if (!wp_verify_nonce($retrieved_nonce, 'save_pg_nav_menu_post_meta')) {
            return $menu_id;
        }

        //print_r($_POST['pg_nav_menu_selected_groups']);die;
        if (isset($_POST['pg_nav_menu_visibility_option'][$menu_item_db_id])) {
            $sanitized_data = sanitize_text_field($_POST['pg_nav_menu_visibility_option'][$menu_item_db_id]);
            update_post_meta($menu_item_db_id, 'pg_nav_menu_visibility_option', $sanitized_data);
        } else {
            delete_post_meta($menu_item_db_id, 'pg_nav_menu_visibility_option');
        }

        if (isset($_POST['pg_nav_menu_selected_groups'][$menu_item_db_id])) {
            $sanitized_data = sanitize_text_field(maybe_serialize($_POST['pg_nav_menu_selected_groups'][$menu_item_db_id]));
            update_post_meta($menu_item_db_id, 'pg_nav_menu_selected_groups', $sanitized_data);
        } else {
            delete_post_meta($menu_item_db_id, 'pg_nav_menu_selected_groups');
        }
    }

}
