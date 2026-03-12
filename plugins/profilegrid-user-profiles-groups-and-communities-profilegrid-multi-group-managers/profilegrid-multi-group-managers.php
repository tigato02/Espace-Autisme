<?php

/**
 * @link              http://profilegrid.co
 * @since             1.0.0
 * @package           Profilegrid_Group_Multi_Admins
 * 
 *
 * @wordpress-plugin
 * Plugin Name:       ProfileGrid Multiple Group Managers
 * Plugin URI:        http://profilegrid.co
 * Description:       Don't stay limited to just one Manager per Group. Unlock the ability to have more than one Managers for your ProfileGrid User Groups now. With all of them sharing the same level of control.
 * Version:           2.2
 * Author:            profilegrid
 * Author URI:        http://profilegrid.co
 * License:           Commercial/ Proprietary
 * Text Domain:       profilegrid-multi-group-managers
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-profilegrid-user-content-activator.php
 */
function activate_profilegrid_group_multi_admins() {
	$pm_user_content_activator = new Profilegrid_Group_Multi_Admins_Activator;
	$pm_user_content_activator->activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-profilegrid-user-content-deactivator.php
 */
function deactivate_profilegrid_group_multi_admins() {
        $pm_user_content_deactivator = new Profilegrid_Group_Multi_Admins_Deactivator();
	$pm_user_content_deactivator->deactivate();
}

register_activation_hook( __FILE__, 'activate_profilegrid_group_multi_admins' );
register_deactivation_hook( __FILE__, 'deactivate_profilegrid_group_multi_admins' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-group-multi-admins.php';


if(!class_exists('Profilegrid_Plugin_Updater'))
{
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-plugin-updater.php';
}

$key = 'Profilegrid_Group_Multi_Admins';

$license_status = get_option($key.'_license_status','');
if( ! empty( $license_status ) && $license_status == 'valid' ){
    add_action( 'init','Profilegrid_Group_Multi_Admins_plugin_updater' );
}

function Profilegrid_Group_Multi_Admins_plugin_updater()
{
    $key = 'Profilegrid_Group_Multi_Admins';
    $doing_cron = defined( 'DOING_CRON' ) && DOING_CRON;
    if ( ! current_user_can( 'manage_options' ) && ! $doing_cron ) {
        return;
    }

    // retrieve our license key from the global settings
    $license_key = get_option($key.'_license_key');
    $item_id = get_option($key.'_item_id');
    $site_url = 'https://profilegrid.co/';
    // setup the updater
    $profilegrid_updater = new Profilegrid_Plugin_Updater(
        $site_url,
        __FILE__,
        array(
            'version' => '2.2',  // current version number
            'license' => $license_key,  // license key
            'item_id' => $item_id,       // ID of the product
            'author'  => 'profilegrid', // author of this plugin
            'beta'    => false,
        ),
        $key
    );
}

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_profilegrid_group_multi_admins() {

	$plugin = new Profilegrid_Group_Multi_Admins();
	$plugin->run();

}
run_profilegrid_group_multi_admins();
