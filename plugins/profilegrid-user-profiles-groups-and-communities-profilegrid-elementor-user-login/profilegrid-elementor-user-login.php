<?php

/**
 * @link              http://profilegrid.co
 * @since             1.0.0
 * @package           Profilegrid_elementor_login_logout_widget
 *
 * @wordpress-plugin
 * Plugin Name:       ProfileGrid Elementor User Login
 * Plugin URI:        http://profilegrid.co
 * Description:       ProfileGrid login box as native Elementor login widget for building beautiful custom login pages.
 * Version:           2.1
 * Author:            profilegrid
 * Author URI:        http://profilegrid.co
 * License:           Commercial/ Proprietary
 * Text Domain:       profilegrid-elementor-login-logout-widget
 * Domain Path:       /languages
 * Elementor tested up to: 3.13.4
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-profilegrid-elementor-login-logout-widget-activator.php
 */
function activate_Profilegrid_elementor_login_logout_widget() {
	$pm_user_slider_activator = new Profilegrid_elementor_login_logout_widget_Activator;
	$pm_user_slider_activator->activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-profilegrid-elementor-login-logout-widget-deactivator.php
 */
function deactivate_Profilegrid_elementor_login_logout_widget() {
        $pm_user_slider_deactivator = new Profilegrid_elementor_login_logout_widget_Deactivator();
	$pm_user_slider_deactivator->deactivate();
}

register_activation_hook( __FILE__, 'activate_Profilegrid_elementor_login_logout_widget' );
register_deactivation_hook( __FILE__, 'deactivate_Profilegrid_elementor_login_logout_widget' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-elementor-login-logout-widget.php';


if(!class_exists('Profilegrid_Plugin_Updater'))
{
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-plugin-updater.php';
}

$key = 'Profilegrid_elementor_login_logout_widget';

$license_status = get_option($key.'_license_status','');
if( ! empty( $license_status ) && $license_status == 'valid' ){
    add_action( 'init','Profilegrid_elementor_login_logout_widget_plugin_updater' );
}

function Profilegrid_elementor_login_logout_widget_plugin_updater()
{
    $key = 'Profilegrid_elementor_login_logout_widget';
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
            'version' => '2.1',  // current version number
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
function run_Profilegrid_elementor_login_logout_widget() {

	$plugin = new Profilegrid_elementor_login_logout_widget();
	$plugin->run();

}
run_Profilegrid_elementor_login_logout_widget();
