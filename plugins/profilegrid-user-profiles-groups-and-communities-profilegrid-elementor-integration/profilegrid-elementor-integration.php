<?php

/**
 * @link              http://profilegrid.co
 * @since             1.0.0
 * @package           Profilegrid_elementor_groups_widget
 *
 * @wordpress-plugin
 * Plugin Name:       ProfileGrid Elementor Integration
 * Plugin URI:        http://profilegrid.co
 * Description:       Use ProfileGrid elements as native Elementor widgets and build custom layouts you always wanted with your favorite composer.
 * Version:           2.2
 * Author:            profilegrid
 * Author URI:        http://profilegrid.co
 * License:           Commercial/ Proprietary
 * Text Domain:       profilegrid-elementor-integration
 * Domain Path:       /languages
 * Elementor tested up to: 3.26
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}
/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-profilegrid-elementor-groups-widget-activator.php
 */
function activate_Profilegrid_elementor_groups_widget() {
	$pm_elementor_activator = new Profilegrid_elementor_groups_widget_Activator;
	$pm_elementor_activator->activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-profilegrid-elementor-groups-widget-deactivator.php
 */
function deactivate_Profilegrid_elementor_groups_widget() {
    $pm_elementor_deactivator = new Profilegrid_elementor_groups_widget_Deactivator();
	$pm_elementor_deactivator->deactivate();
}

register_activation_hook( __FILE__, 'activate_Profilegrid_elementor_groups_widget' );
register_deactivation_hook( __FILE__, 'deactivate_Profilegrid_elementor_groups_widget' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-elementor-groups-widget.php';


if(!class_exists('Profilegrid_Plugin_Updater'))
{
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-plugin-updater.php';
}

$key = 'Profilegrid_elementor_groups_widget';

$license_status = get_option($key.'_license_status','');
if( ! empty( $license_status ) && $license_status == 'valid' ){
    add_action( 'init','Profilegrid_elementor_groups_widget_plugin_updater' );
}

function Profilegrid_elementor_groups_widget_plugin_updater()
{
    $key = 'Profilegrid_elementor_groups_widget';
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
function run_Profilegrid_elementor_groups_widget() {

	$plugin = new Profilegrid_elementor_groups_widget();
	$plugin->run();

}
run_Profilegrid_elementor_groups_widget();
