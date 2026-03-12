<?php

/**
 * @link              http://profilegrid.co
 * @since             1.0.0
 * @package           Profilegrid_widgets_privacy
 *
 * @wordpress-plugin
 * Plugin Name:       ProfileGrid Widgets Privacy
 * Plugin URI:        http://profilegrid.co
 * Description:       Adds additional multi-level privacy options to all ProfileGrid widgets. Now you can restrict relevant information only to intended audience. You can also create multiple instances of a widget to deliver different information to different types of audiences.  
 * Version:           1.6
 * Author:            profilegrid
 * Author URI:        http://profilegrid.co
 * License:           Commercial/ Proprietary
 * Text Domain:       profilegrid-widgets-privacy
 * Domain Path:       /languages
  */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-profilegrid-notifications-activator.php
 */
function activate_Profilegrid_widgets_privacy() {
	$pm_woocommerce_activator = new Profilegrid_widgets_privacy_Activator;
	$pm_woocommerce_activator->activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-profilegrid-notifications-deactivator.php
 */
function deactivate_Profilegrid_widgets_privacy() {
        $pm_woocommerce_deactivator = new Profilegrid_widgets_privacy_Deactivator();
	$pm_woocommerce_deactivator->deactivate();
}

register_activation_hook( __FILE__, 'activate_Profilegrid_widgets_privacy' );
register_deactivation_hook( __FILE__, 'deactivate_Profilegrid_widgets_privacy' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-widgets-privacy.php';


if(!class_exists('Profilegrid_Plugin_Updater'))
{
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-profilegrid-plugin-updater.php';
}

$key = 'Profilegrid_widgets_privacy';

$license_status = get_option($key.'_license_status','');
if( ! empty( $license_status ) && $license_status == 'valid' ){
    add_action( 'init','Profilegrid_widgets_privacy_plugin_updater' );
}

function Profilegrid_widgets_privacy_plugin_updater()
{
    $key = 'Profilegrid_widgets_privacy';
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
            'version' => '1.6',  // current version number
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
function run_Profilegrid_widgets_privacy() {

	$plugin = new Profilegrid_widgets_privacy();
	$plugin->run();

}
run_Profilegrid_widgets_privacy();
