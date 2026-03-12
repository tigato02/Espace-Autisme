<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              http://profilegrid.co
 * @since             1.0.0
 * @package           Profilegrid_Menu_Restriction
 *
 * @wordpress-plugin
 * Plugin name:       ProfileGrid Menu Restrictions
 * Plugin URI:        http://profilegrid.co
 * Description:       Use in-built ProfileGrid hierarchy to hide or show menu items on your site! You can mark specific menu items to be visible or hidden only to certain group(s). Create specific menu items for Group Managers of selected or all groups. Combine it with ProfileGrid's core content restriction system to build extremely powerful membership sites.
 * Version:           2.0
 * Author:            profilegrid
 * Author URI:        http://profilegrid.co
 * License:           Commercial/ Proprietary
 * Text Domain:       profilegrid-menu-restrictions
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'PROFILEGRID_MENU_RESTRICTION_VERSION', '1.9' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-profilegrid-menu-restriction-activator.php
 */
function activate_profilegrid_menu_restriction() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-menu-restriction-activator.php';
	Profilegrid_Menu_Restriction_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-profilegrid-menu-restriction-deactivator.php
 */
function deactivate_profilegrid_menu_restriction() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-menu-restriction-deactivator.php';
	Profilegrid_Menu_Restriction_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_profilegrid_menu_restriction' );
register_deactivation_hook( __FILE__, 'deactivate_profilegrid_menu_restriction' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-menu-restriction.php';


if(!class_exists('Profilegrid_Plugin_Updater'))
{
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-plugin-updater.php';
}

$key = 'Profilegrid_Menu_Restriction';

$license_status = get_option($key.'_license_status','');
if( ! empty( $license_status ) && $license_status == 'valid' ){
    add_action( 'init','Profilegrid_Menu_Restriction_plugin_updater' );
}

function Profilegrid_Menu_Restriction_plugin_updater()
{
    $key = 'Profilegrid_Menu_Restriction';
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
            'version' => '2.0',  // current version number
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
function run_profilegrid_menu_restriction() {

	$plugin = new Profilegrid_Menu_Restriction();
	$plugin->run();

}
run_profilegrid_menu_restriction();
