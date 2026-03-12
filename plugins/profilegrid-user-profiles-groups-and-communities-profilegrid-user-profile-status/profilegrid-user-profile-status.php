<?php

/**
 * @link              http://profilegrid.co
 * @since             1.0.0
 * @package           ProfileGrid_Profile_User_Status
 *
 * @wordpress-plugin
 * Plugin Name:       ProfileGrid User Profile Status    
 * Plugin URI:        http://profilegrid.co
 * Description:       Allow users to upload statuses to their user profiles. Users can view statuses on their own profiles and other users' profiles.
 * Version:           1.8
 * Author:            profilegrid
 * Author URI:        http://profilegrid.co
 * License:           Commercial/ Proprietary
 * Text Domain:       profilegrid-user-profile-status
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-profilegrid-user-profile-status-activator.php
 */
function activate_profilegrid_user_profile_status() {
	$pm_profile_labels_activator = new Profilegrid_User_Profile_Status_Activator;
	$pm_profile_labels_activator->activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-profilegrid-user-profile-status-deactivator.php
 */
function deactivate_profilegrid_user_profile_status() {
        $pm_profile_labels_deactivator = new Profilegrid_User_Profile_Status_Deactivator();
	$pm_profile_labels_deactivator->deactivate();
}

register_activation_hook( __FILE__, 'activate_profilegrid_user_profile_status' );
register_deactivation_hook( __FILE__, 'deactivate_profilegrid_user_profile_status' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-user-profile-status.php';


if(!class_exists('Profilegrid_Plugin_Updater'))
{
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-plugin-updater.php';
}

$key = 'Profilegrid_User_Profile_Status';

$license_status = get_option($key.'_license_status','');
if( ! empty( $license_status ) && $license_status == 'valid' ){
    add_action( 'init','Profilegrid_User_Profile_Status_plugin_updater' );
}

/**
 * Ensure required database tables exist even if activation hook didn't run.
 */


function Profilegrid_User_Profile_Status_plugin_updater()
{
    $key = 'Profilegrid_User_Profile_Status';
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
            'version' => '1.8',  // current version number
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
function run_profilegrid_user_profile_status() {

	$plugin = new Profilegrid_User_Profile_Status();
	$plugin->run();

}
run_profilegrid_user_profile_status();
