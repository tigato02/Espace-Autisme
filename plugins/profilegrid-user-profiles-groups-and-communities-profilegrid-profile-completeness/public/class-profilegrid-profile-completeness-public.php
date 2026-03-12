<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Profile_Completeness
 * @subpackage Profilegrid_Profile_Completeness/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Profile_Completeness
 * @subpackage Profilegrid_Profile_Completeness/public
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Profile_Completeness_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_profile_completeness    The ID of this plugin.
	 */
	private $profilegrid_profile_completeness;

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
	 * @param      string    $profilegrid_profile_completeness       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_profile_completeness, $version ) {

		$this->profilegrid_profile_completeness = $profilegrid_profile_completeness;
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
		 * defined in Profilegrid_Profile_Completeness_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Profile_Completeness_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->profilegrid_profile_completeness, plugin_dir_url( __FILE__ ) . 'css/profilegrid-profile-completeness-public.css', array(), $this->version, 'all' );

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
		 * defined in Profilegrid_Profile_Completeness_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Profile_Completeness_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
                wp_enqueue_script( $this->profilegrid_profile_completeness, plugin_dir_url( __FILE__ ) . 'js/profilegrid-profile-completeness-public.js', array( 'jquery' ), $this->version, false );
             
	}
        
        public function show_profile_progressbar($uid)
        {
            $dbhandler = new PM_DBhandler;
            $cuid = get_current_user_id();
            if($dbhandler->get_global_option_value('pm_enable_profile_completeness','0')==1 && $cuid==$uid):
                $pmrequests = new PM_request;
                $path =  plugin_dir_url(__FILE__);
                $identifier = 'FIELDS';
                $selected_fields= implode(',',maybe_unserialize($dbhandler->get_global_option_value('pg_profile_completeness_fields',array())));
                if(!empty($selected_fields))
                {
                    $additional = "field_id in($selected_fields)";
                    $fields = $dbhandler->get_all_result($identifier,'*',1,'results',0, false, null, false, $additional);
                }
                else
                {
                    $fields = array();
                }

                $filled = array();
                if(!empty($fields))
                {
                    foreach($fields as $field)
                    {
                        $value = $pmrequests->profile_magic_get_user_field_value($uid,$field->field_key);
                        if(!empty($value))
                        {
                            $filled[]=$value;
                        }
                    }

                    $total_fields = count($fields);
                    $filled_count = count($filled);

                    $percent = $filled_count/$total_fields*100;
                    ?>
                    <div class="pg-profile-progress-wrap">
                        <div class="pg-profile-progress"> 
                            <span style="width:<?php echo round($percent);?>%;" class="pm-bg"></span>
                        </div>
                        <div class="pg-profile-meter"> <?php _e('Profile is ','profilegrid-user-profile-completeness');?><span class="pm-color"><?php echo round($percent);?>%</span><?php _e(' Complete','profilegrid-user-profile-completeness');?> </div>
                        </div>
                    <?php
                }
            
            endif;   
        }
}
