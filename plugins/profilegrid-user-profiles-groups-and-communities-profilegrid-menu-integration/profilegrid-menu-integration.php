<?php

/**
 * @link              http://profilegrid.co
 * @since             1.0.0
 * @package           ProfileGrid_Group_photos
 *
 * @wordpress-plugin
 * Plugin Name:       ProfileGrid Login Logout Menu
 * Plugin URI:        http://profilegrid.co
 * Description:       Now you can add contextual login menu item to your website menu(s) with few simple clicks. The menu item changes based on user login state. Additionally, you have option to add User Profile, User Groups and Password Recovery items too.
 * Version:           1.9
 * Author:            profilegrid
 * Author URI:        http://profilegrid.co
 * License:           Commercial/ Proprietary 
 * Text Domain:       profilegrid-menu-integration
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-profilegrid-menu-integration-activator.php
 */
function activate_profilegrid_menu_integration() {
	$pm_display_name_activator = new Profilegrid_Menu_Integration_Activator;
	$pm_display_name_activator->activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-profilegrid-menu-integration-deactivator.php
 */
function deactivate_profilegrid_menu_integration() {
        $pm_display_name_deactivator = new Profilegrid_Menu_Integration_Deactivator();
	$pm_display_name_deactivator->deactivate();
}

register_activation_hook( __FILE__, 'activate_profilegrid_menu_integration' );
register_deactivation_hook( __FILE__, 'deactivate_profilegrid_menu_integration' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-menu-integration.php';


if(!class_exists('Profilegrid_Plugin_Updater'))
{
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-plugin-updater.php';
}

$key = 'Profilegrid_Menu_Integration';

$license_status = get_option($key.'_license_status','');
if( ! empty( $license_status ) && $license_status == 'valid' ){
    add_action( 'init','Profilegrid_Menu_Integration_plugin_updater' );
}

function Profilegrid_Menu_Integration_plugin_updater()
{
    $key = 'Profilegrid_Menu_Integration';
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
            'version' => '1.9',  // current version number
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
function run_profilegrid_menu_integration() {

	$plugin = new Profilegrid_Menu_Integration();
	$plugin->run();

}
run_profilegrid_menu_integration();
