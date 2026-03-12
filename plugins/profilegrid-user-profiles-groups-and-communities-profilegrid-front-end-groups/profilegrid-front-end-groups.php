<?php

/**
 * @link              http://profilegrid.co
 * @since             1.0.0
 * @package           ProfileGrid_Front_End_Groups
 *
 * @wordpress-plugin
 * Plugin Name:       ProfileGrid Frontend Group Creator
 * Plugin URI:        http://profilegrid.co
 * Description:       Allow registered users to create new Groups on front end. These Groups behave and work just like regular ProfileGrid groups.
 * Version:           2.2
 * Author:            profilegrid
 * Author URI:        http://profilegrid.co
 * License:           Commercial/ Proprietary
 * Text Domain:       profilegrid-front-end-group-creator
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-profilegrid-group-fields-activator.php
 */
function activate_profilegrid_front_end_groups() {
	$pm_front_end_groups_activator = new Profilegrid_Front_End_Groups_Activator;
	$pm_front_end_groups_activator->activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-profilegrid-group-fields-deactivator.php
 */
function deactivate_profilegrid_front_end_groups() {
        $pm_front_end_groups_deactivator = new Profilegrid_Front_End_Groups_Deactivator();
	$pm_front_end_groups_deactivator->deactivate();
}

register_activation_hook( __FILE__, 'activate_profilegrid_front_end_groups' );
register_deactivation_hook( __FILE__, 'deactivate_profilegrid_front_end_groups' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-front-end-groups.php';


if(!class_exists('Profilegrid_Plugin_Updater'))
{
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-plugin-updater.php';
}

$key = 'Profilegrid_Front_End_Groups';

$license_status = get_option($key.'_license_status','');
if( ! empty( $license_status ) && $license_status == 'valid' ){
    add_action( 'init','Profilegrid_Front_End_Groups_plugin_updater' );
}

function Profilegrid_Front_End_Groups_plugin_updater()
{
    $key = 'Profilegrid_Front_End_Groups';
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
function run_profilegrid_front_end_groups() {

	$plugin = new profilegrid_front_end_groups();
	$plugin->run();

}
run_profilegrid_front_end_groups();
