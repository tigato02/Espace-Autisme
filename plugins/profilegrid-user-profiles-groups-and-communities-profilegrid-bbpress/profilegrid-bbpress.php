<?php

/**
 * @link              http://profilegrid.co
 * @since             1.0.0
 * @package           ProfileGrid_Bbpress
 *
 * @wordpress-plugin
 * Plugin Name:       ProfileGrid bbPress Integration
 * Plugin URI:        http://profilegrid.co
 * Description:       Integrate ProfileGrid user profile properties and sign up system with the ever popular bbPress community forums plugin.
 * Version:           2.7
 * Author:            profilegrid
 * Author URI:        http://profilegrid.co
 * License:           Commercial/ Proprietary
 * Text Domain:       profilegrid-bbpress
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-profilegrid-bbpress-activator.php
 */
function activate_profilegrid_bbpress() {
	$pm_bbpress_activator = new Profilegrid_Bbpress_Activator;
	$pm_bbpress_activator->activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-profilegrid-bbpress-deactivator.php
 */
function deactivate_profilegrid_bbpress() {
        $pm_bbpress_deactivator = new Profilegrid_Bbpress_Deactivator();
	$pm_bbpress_deactivator->deactivate();
}

register_activation_hook( __FILE__, 'activate_profilegrid_bbpress' );
register_deactivation_hook( __FILE__, 'deactivate_profilegrid_bbpress' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-bbpress.php';


if(!class_exists('Profilegrid_Plugin_Updater'))
{
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-plugin-updater.php';
}

$key = 'Profilegrid_Bbpress';

$license_status = get_option($key.'_license_status','');
if( ! empty( $license_status ) && $license_status == 'valid' ){
    add_action( 'init','Profilegrid_Bbpress_plugin_updater' );
}

function Profilegrid_Bbpress_plugin_updater()
{
    $key = 'Profilegrid_Bbpress';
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
            'version' => '2.7',  // current version number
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
function run_profilegrid_bbpress() {

	$plugin = new Profilegrid_Bbpress();
	$plugin->run();

}
run_profilegrid_bbpress();
