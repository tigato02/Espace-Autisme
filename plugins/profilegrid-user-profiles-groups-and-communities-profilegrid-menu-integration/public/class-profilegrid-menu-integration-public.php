<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Menu_Integration
 * @subpackage Profilegrid_Menu_Integration/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Menu_Integration
 * @subpackage Profilegrid_Menu_Integration/public
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Menu_Integration_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_menu_integration    The ID of this plugin.
	 */
	private $profilegrid_menu_integration;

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
	 * @param      string    $profilegrid_menu_integration       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_menu_integration, $version ) {

		$this->profilegrid_menu_integration = $profilegrid_menu_integration;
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
		 * defined in Profilegrid_Menu_Integration_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Menu_Integration_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->profilegrid_menu_integration, plugin_dir_url( __FILE__ ) . 'css/profilegrid-menu-integration-public.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() 
        {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Profilegrid_Menu_Integration_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Menu_Integration_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
                wp_enqueue_script( $this->profilegrid_menu_integration, plugin_dir_url( __FILE__ ) . 'js/profilegrid-menu-integration-public.js', array( 'jquery' ), $this->version, false );
             
	}

        public function pm_add_profile_image($output, $item, $depth, $args )
        {
            //Only add class to 'top level' items on the 'primary' menu.
           
            if (class_exists('Profile_Magic') ) 
            {
                 
                $dbhandler = new PM_DBhandler;
                $enable_menu_integration = $dbhandler->get_global_option_value('pm_enable_menu_integration','0');
                $user_id = get_current_user_id();
                if($enable_menu_integration== 1 && $dbhandler->get_global_option_value('pg_show_menu_profile_img') == 1)
                {  
                    
                    if($user_id)
                    {
                            $user_image = get_avatar($user_id, 40, '', false, array('class' =>'pg-menu-profile-img pm-difl', 'id'=>'pg_img_menu_id','force_display'=>true));
                    }
                    else
                    {
                        $user_image = '';
                    }
                    if($depth === 0 )
                    {
                        //print_r($item->classes);
                        if (in_array("pg_menu_login_logout pm_menu_show_profile_image", $item->classes)) {
                            $output .= $user_image;
                        }
                    }
                    
                }
            }
            
            
            return $output;
        }


        
        public function pm_menu_integration_links( $items, $args ) 
        {
  
          //  print_r($items);die;
            if (class_exists('Profile_Magic') ) 
            {
                $dbhandler = new PM_DBhandler;
                $enable_menu_integration = $dbhandler->get_global_option_value('pm_enable_menu_integration','0');
                $user_id = get_current_user_id();
                if($enable_menu_integration== 1 && $dbhandler->get_global_option_value('pg_show_menu_profile_img') == 1)
                {  
                    if(is_user_logged_in($user_id))
                    {
                            $user_image = get_avatar($user_id, 40, '', false, array('class' =>'pg-menu-profile-img pm-difl', 'id'=>'pg_img_menu_id','force_display'=>true));
                    }
                    else
                    {
                        $user_image = '';
                    }
                   
                    $find = "pg_menu_login_logout";
                    
                }
                     
            }
          
            return $items;
        }
        
        
        public function pm_menu_integration_links_new( $items, $args ) 
        {
           $menu_items = $items;
            $last_item = end($items);
            //print_r($last_item);die;
            if (class_exists('Profile_Magic') && !is_admin() ) 
            {
                $dbhandler = new PM_DBhandler;
                $pm_menu_function = new PM_Helper_MENUINTEGRATION;
                $custom_menus = $pm_menu_function->pm_menus_integration();
              // print_r($custom_menus);die;
                $menu_html = "";
                $enable_menu_integration = $dbhandler->get_global_option_value('pm_enable_menu_integration','0');
                $pg_theme_location = $dbhandler->get_global_option_value('pm_menu_theme_location','');
                //print_r($pg_theme_location);die;
                $user_id = (int)get_current_user_id();
                $theme_location = str_replace(' ', '',$args->theme_location);
              if(!empty($pg_theme_location) && in_array($theme_location,$pg_theme_location))
                {
                    $key_option = 'pm_show_in_submenu_'.$theme_location;
                   $submenu =  $dbhandler->get_global_option_value($key_option,'0');
                   $show_profile_image = $dbhandler->get_global_option_value('pg_show_menu_profile_img','0');
                    $i=1;
                    foreach($menu_items as $key=>$menu_item)
                    {
                        if(!empty($menu_item->classes) && in_array('pg_menu_login_logout', $menu_item->classes))
                        {
                            
                            if($show_profile_image=="1" && $i==1)
                            {
                                array_push($menu_items[$key]->classes,'pm_menu_show_profile_image');
                            }
                            
                            if($submenu!="1")
                            {
                                $classes = array_diff($menu_items[$key]->classes, array('menu-item-has-children'));
                                $menu_items[$key]->classes = $classes;
                                $menu_items[$key]->menu_item_parent=0;
                            }
                           
                            $i++;
                        }
                        
                    }
                    return $menu_items;
                    
                   
                }
                else
                {
                    foreach($menu_items as $key=>$menu_item)
                    {
                        if(!empty($menu_item->classes) && in_array('pg_menu_login_logout', $menu_item->classes))
                        {
                            unset($menu_items[$key]);
                        }
                    }
                    
                    return $menu_items;
                }
               

            }
            return $items; 
        }
        
        public function pm_menu_integration_links_new_2( $items, $menu, $args  ) 
        {  
          $menu_locations = get_nav_menu_locations();
           $location =  array_search( $menu->term_id, $menu_locations );
          //echo $location;
            
          //print_r($items);die;
            if (class_exists('Profile_Magic') && !is_admin() && is_array($items) ) 
            {
                $last_item = end($items);
                $dbhandler = new PM_DBhandler;
                $pm_menu_function = new PM_Helper_MENUINTEGRATION;
                $custom_menus = $pm_menu_function->pm_menus_integration();
                
                $menu_html = "";
                $enable_menu_integration = $dbhandler->get_global_option_value('pm_enable_menu_integration','0');
                $pg_theme_location = $dbhandler->get_global_option_value('pm_menu_theme_location','');
      
                $user_id = (int)get_current_user_id();
                //$submenu =  $dbhandler->get_global_option_value('pm_show_in_submenu','0');

                if($enable_menu_integration == 1 && !empty($pg_theme_location) && is_array($pg_theme_location) && in_array($location, $pg_theme_location))
                {
                    $forgoterr = 0;
                   // foreach($pg_theme_location as $location)
                  //  {  
                    //    echo $location;
                      
                        $key_option = 'pm_show_in_submenu_'.$location;
                        $submenu =  $dbhandler->get_global_option_value($key_option,'0');
                       
                            if (!empty($custom_menus)):          
                                $i = 1;
                                $parent = 0;
                                foreach($custom_menus as $key=>$menu):
                              // condition for parent
                                  if ($menu['status']=="1")
                                {
                                    $pg_menu = $pm_menu_function->generate_menu_links($menu['id'],$menu,$last_item,$parent,$i); 
                                    if($i==1 && $submenu==1)
                                    {
                                        if(!isset($pg_menu->ID))
                                        {
                                            
                                            if ( $forgoterr == 0):
                                            echo "<div class='pg-alert-warning pg-alert-info'>";
                                            echo  __("Sorry, You need to select top menu item other then 'Reset Password' menu.",'profilegrid-menu-integration');
                                            echo "</div>";
                                            endif;
                                            $forgoterr =1;
                                        }
                                        else
                                        { 
                                            $parent = $pg_menu->ID;
                                       }
                                        
                                    }
                                
                                    if(is_object($pg_menu))
                                    {
                                        $items[] = $pg_menu;
                                    }
                         
                                    $i++;
                                }
                                endforeach;


                            endif;

                      
                  //  }

                }

            }
          
            return $items; 
        }
        
        
        
        
}