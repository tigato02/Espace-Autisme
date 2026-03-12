<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_widgets_privacy
 * @subpackage Profilegrid_widgets_privacy/public
 */
/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_widgets_privacy
 * @subpackage Profilegrid_widgets_privacy/public
 * @author     Your Name <email@example.com>
 */


class Profilegrid_widgets_privacy_Public {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $Profilegrid_widgets_privacy    The ID of this plugin.
     */
    private $Profilegrid_widgets_privacy;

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
     * @param      string    $Profilegrid_widgets_privacy       The name of the plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($Profilegrid_widgets_privacy, $version) {

        $this->Profilegrid_widgets_privacy = $Profilegrid_widgets_privacy;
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
         * defined in Profilegrid_widgets_privacy_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_widgets_privacy_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_style($this->Profilegrid_widgets_privacy, plugin_dir_url(__FILE__) . 'css/profilegrid-widgets-privacy-public.css', array(), $this->version, 'all');
       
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
         * defined in Profilegrid_widgets_privacy_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_widgets_privacy_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_script('jquery');
        wp_enqueue_script($this->Profilegrid_widgets_privacy, plugin_dir_url(__FILE__) . 'js/profilegrid-widgets-privacy-public.js', array(), $this->version, true);
        
        
    }
    
   
   
    public function pm_get_group_widget_leaders($group_ids)
        {
            $dbhandler = new PM_DBhandler;  
            $group_leader_ids = array();
            if(is_array($group_ids))
            {
                foreach ($group_ids as $gid) {
                    $profile_user_groupinfo = $dbhandler->get_row('GROUPS',$gid);
                    if(isset($profile_user_groupinfo) && $profile_user_groupinfo->is_group_leader!=0)
                    {
                        $group_leaders = maybe_unserialize($dbhandler->get_value('GROUPS','group_leaders',$gid,'id'));
                        if(is_array($group_leaders))
                        {
                            foreach($group_leaders as $leader)   
                            {
                                $group_leader_ids[] = $leader;
                            }
                        }
                        else
                        {
                            $group_leader_ids[] = $group_leaders;
                        }
                    }
                    
                }
            }
            else
            {
                $gids = array($group_ids);
                foreach ($gids as $gid) {
                    $profile_user_groupinfo = $dbhandler->get_row('GROUPS',$gid);
                    if(!empty($profile_user_groupinfo) && $profile_user_groupinfo->is_group_leader!=0){
                        $group_leaders = maybe_unserialize($dbhandler->get_value('GROUPS','group_leaders',$gid,'id'));
                        if(is_array($group_leaders))
                        {
                            foreach($group_leaders as $leader)   
                            {
                                $group_leader_ids[] = $leader;
                            }
                        }
                        else
                        {
                            $group_leader_ids[] = $group_leaders;
                        }
                    }
                }
            }
            
            return $group_leader_ids;
        }
        
   
    public function pm_check_widget_access_permission($profile_id,$access_level=7, $options=array())
	{
                $pmrequests = new PM_request;
                $dbhandler = new PM_DBhandler;
		$current_user_id = get_current_user_id(); 
                $uid = filter_input(INPUT_GET, 'uid');
		if(isset($uid))
		{
		 $uid = $pmrequests->pm_get_uid_from_profile_slug($uid);
		}
		if(!isset($uid) && is_user_logged_in()){$uid = $current_user_id;}
                $profile_user_group = $pmrequests->profile_magic_get_user_field_value($uid,'pm_group');
                $current_user_group = $pmrequests->profile_magic_get_user_field_value($current_user_id,'pm_group');
		$profile_group_leader = $this->pm_get_group_widget_leaders($profile_user_group);
                $gids = get_user_meta($current_user_id,'pm_group',true);
                $gid = $pmrequests->pg_filter_users_group_ids($gids);  
                $access = false;
                //print_r( $access_level); 
                switch($access_level)
                {                    
                    case '1':
                        if($current_user_id == $profile_id)
                        {
                            $access = true;
                        }
                        break;
                    case '2':
                        if((is_user_logged_in() && in_array($current_user_id, $profile_group_leader)) || ( $current_user_id == $profile_id))
                        {
                            $access = true;
                        }
                        break;
                    case '3':
                        //if((is_user_logged_in() && (in_array($current_user_id, $profile_group_leader)) || current_user_can('manage_options')))
                        if(is_user_logged_in() &&  current_user_can('manage_options'))
                        {
                            $access = true;
                        }
                        break;
                    case '6':
                        if(is_user_logged_in())
                        {
                            $access = true;
                        }
                        break;
                    case '7':
                        $access = true;
                        break;
                    case '8':  
                        if (($options['pg_privacy_selected_users'])<>null):
                            $users_to_show = array();
                          $users_to_show= explode(",",$options['pg_privacy_selected_users']);
                        if( is_user_logged_in() && in_array(get_current_user_id(), $users_to_show  ))
                        {
                            $access = true;
                        }
                        endif;
                        break;
                    case '9': 
                        if ($options['pg_privacy_selected_groups']<>null):
                        if(is_user_logged_in() && array_intersect($gid, $options['pg_privacy_selected_groups']) )
                        {  
                            $access = true;
                        }
                        endif;
                        break;
                        
                     case '10': 
                        $user = new WP_User( get_current_user_id() );
		        //print_r($tab_meta['selected_user_roles']);
                        if(is_user_logged_in() && in_array(($user->roles[0]),$options['pg_privacy_selected_roles']) )
                        {  
                            $access = true;
                        }
                        break;    
                        
                    default:
                            $access = false;
                        break;
                }

                
                return $access;
        }
    
    public function pg_show_widget_dynamic_privacy($settings, $widget, $args)
    {
        
        //global $wp_registered_widgets;
        $current_loggedin_user = wp_get_current_user();
        $cuid = $current_loggedin_user->ID;
        //$pmrequests = new PM_request;
        $dbhandler = new PM_DBhandler;
        if (class_exists('Profile_Magic') ) {
            if($dbhandler->get_global_option_value('pm_enable_widgets-privacy') == 1)
            {
                $access_widget = false;
                if(isset($settings['pg-user-privacy']))
                 {
                    $access_widget = $this->pm_check_widget_access_permission($cuid,$settings['pg-user-privacy'],$settings); 
                    //echo "Access:".$access_widget;
                     if($access_widget == true)
                     {  
                         $access_widget = $settings;
                     }
//                     else
//                     {
//                         $access_widget = false;
//                     }        
                 }
                 else
                 {
                     $access_widget = $settings;
                 }
            }
            else
            {
                $access_widget = $settings;
            }
        }
       return $access_widget; 
    }

}
