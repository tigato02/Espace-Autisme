<?php

/**
 * Fired during plugin activation
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Group_Wall
 * @subpackage Profilegrid_Group_Wall/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Profilegrid_Group_Wall
 * @subpackage Profilegrid_Group_Wall/includes
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Group_Wall_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public function activate() {
            // Check PHP Version and deactivate & die if it doesn't meet minimum requirements.
            if ( class_exists('Profile_Magic') ) {
                    $this->create_page();
                }
	}
        
        public function create_page()
	{
            $dbhandler = new PM_DBhandler;
            $page = array('post_type' => 'page','post_title' => 'Group Wall','post_status' => 'publish','post_name' => 'pm_add_wall','post_content' => '[PM_Add_WallPost]');
            $string = '[PM_Add_WallPost';
            $my_query = new WP_Query( array('post_type' => 'any','post_status' => 'publish','s' => $string,'fields'=>'ids'));
            if(empty($my_query->posts))
            {
                $page_id = wp_insert_post($page);
            }
            else
            {
                $page_id = $my_query->posts[0];	
            }
            $dbhandler->update_global_option_value('pm_group_wall_page',$page_id);
            add_option('pm_enable_wall','1');
            add_option('pm_wall_feature_image','1');
            add_option('pm_wall_editor','1');
            
	}
}