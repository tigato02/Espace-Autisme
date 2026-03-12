<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_elementor_login_logout_widget
 * @subpackage Profilegrid_elementor_login_logout_widget/public
 */
/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_elementor_login_logout_widget
 * @subpackage Profilegrid_elementor_login_logout_widget/public
 * @author     Your Name <email@example.com>
 */


class Profilegrid_elementor_login_logout_widget_Public {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $Profilegrid_elementor_login_logout_widget    The ID of this plugin.
     */
    private $Profilegrid_elementor_login_logout_widget;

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
     * @param      string    $Profilegrid_elementor_login_logout_widget       The name of the plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($Profilegrid_elementor_login_logout_widget, $version) {

        $this->Profilegrid_elementor_login_logout_widget = $Profilegrid_elementor_login_logout_widget;
        $this->version = $version;
    }

    /**
     * Register the stylesheets for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_styles() {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Profilegrid_elementor_login_logout_widget_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_elementor_login_logout_widget_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_style($this->Profilegrid_elementor_login_logout_widget, plugin_dir_url(__FILE__) . 'css/profilegrid-elementor-login-logout-widget-public.css', array(), $this->version, 'all');
      
    }

    /**
     * Register the JavaScript for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts() {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Profilegrid_elementor_login_logout_widget_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_elementor_login_logout_widget_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
         $path =  plugin_dir_url(__FILE__);
	wp_enqueue_script('jquery');
	wp_enqueue_script('jquery-ui-tabs');
        wp_enqueue_script('jquery-form');
        wp_enqueue_script($this->Profilegrid_elementor_login_logout_widget, plugin_dir_url(__FILE__) . 'js/profilegrid-elementor-login-logout-widget-public.js', array(), $this->version, true);
       // wp_localize_script( $this->Profilegrid_elementor_login_logout_widget, 'pm_ajax_elementor_login_object',array( 'ajax_url' => admin_url( 'admin-ajax.php')) );
        }
    
public function pg_elementor_login()
{
   // $this->enqueue_scripts();
  //  $this->enqueue_styles(); 
	$post = isset($_POST) ? $_POST: array();
    $dbhandler = new PM_DBhandler;
    $pmrequests = new PM_request;
	 $username = $post['elementor-login-email'];
        $password = $post['elementor-login-password'];
	if (filter_var($username, FILTER_VALIDATE_EMAIL))
	{ //Invalid Email
   $user = get_user_by('email', $username);
	}
	else
	{
	$user = get_user_by('login', $username);
	}
   
if ($user)
{
if(wp_check_password( $password, $user->data->user_pass, $user->ID))
{
$creds = array('user_login' => $user->data->user_login, 'user_password' => $password);
$user = wp_signon( $creds, $secure_cookie );
$login_success = "1";
}
else
{
$login_success = "incorrect_password";
}
}
else
{
$login_success = "invalid_username";
}
    echo $login_success;
    die;
}
   
}
            