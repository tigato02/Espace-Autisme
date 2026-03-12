<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_widgets_privacy
 * @subpackage Profilegrid_widgets_privacy/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_widgets_privacy
 * @subpackage Profilegrid_widgets_privacy/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_widgets_privacy_Admin {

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
	 * @param      string    $Profilegrid_widgets_privacy       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $Profilegrid_widgets_privacy, $version ) {

		$this->Profilegrid_widgets_privacy = $Profilegrid_widgets_privacy;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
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
            if (class_exists('Profile_Magic') ) {
                wp_enqueue_style( $this->Profilegrid_widgets_privacy, plugin_dir_url( __FILE__ ) . 'css/profilegrid-widgets-privacy-admin.css', array(), $this->version, 'all' );
                
                
            }
	}

	/**
	 * Register the JavaScript for the admin area.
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
            if (class_exists('Profile_Magic') ) {
                $dbhandler = new PM_DBhandler;
                wp_enqueue_script( $this->Profilegrid_widgets_privacy, plugin_dir_url( __FILE__ ) . 'js/profilegrid-widgets-privacy-admin.js', array( 'jquery','wp-color-picker' ), $this->version, true );
              
                
            }
	}
        
        function pg_widgets_privacy_fields( $widget, $return, $instance ) {
            if (class_exists('Profile_Magic') ) {
                
                $dbhandler = new PM_DBhandler;
                $pmrequests = new PM_request;
                
                if($dbhandler->get_global_option_value('pm_enable_widgets-privacy') == 1)
                {
                    $widgets = array_keys( $GLOBALS['wp_widget_factory']->widgets );
                    $widget_name = $widget->name;
                   if (isset($instance['pg-user-privacy']) && $instance['pg-user-privacy']<>null)
                    {
                        $selected_option = $instance['pg-user-privacy'];
                    }
                    else
                    {
                        $selected_option = 7;
                    } 
                    ?>
                    <div class="pg-widgets-privacy" id="pg-widgets-privacy_controls">
                    <div class="pg_widget_privacy_title"><strong><?php _e($widget_name.' Privacy Options', 'profilegrid-widgets-privacy'); ?></strong></div>
                                <ul class="uimradio">
                                   <li>
                                        <input type="radio" onchange="get_privacy_option_id(this);" name="<?php echo $widget->get_field_name('pg-user-privacy'); ?>" id="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[1]" value="7" <?php if(isset($instance['pg-user-privacy'])){ checked($selected_option, '7'); }else{checked($selected_option, '7');} ?>>
                                        <label for="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[1]"><?php _e('Public', 'profilegrid-widgets-privacy'); ?></label>
                                    </li>
                                    <li>
                                        <input type="radio" onchange="get_privacy_option_id(this);" name="<?php echo $widget->get_field_name('pg-user-privacy'); ?>" id="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[2]" value="1" <?php if(isset($instance['pg-user-privacy'])){ checked($selected_option, '1'); } ?>>
                                        <label for="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[2]"><?php _e('User', 'profilegrid-widgets-privacy'); ?></label>
                                    </li>

                                    <li>
                                        <input type="radio" onchange="get_privacy_option_id(this);" name="<?php echo $widget->get_field_name('pg-user-privacy'); ?>" id="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[3]" value="2"  <?php if(isset($instance['pg-user-privacy'])){ checked($selected_option, '2'); } ?>>
                                        <label for="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[3]"><?php _e('User and Group Admins', 'profilegrid-widgets-privacy'); ?></label>
                                    </li>
                                    <li>
                                        <input type="radio" onchange="get_privacy_option_id(this);" name="<?php echo $widget->get_field_name('pg-user-privacy'); ?>" id="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[4]" value="3"  <?php if(isset($instance['pg-user-privacy'])){ checked($selected_option, '3'); } ?>>
                                        <label for="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[4]"><?php _e('Only Admins', 'profilegrid-widgets-privacy'); ?></label>
                                    </li>
                                  <li>
                                        <input type="radio" onchange="get_privacy_option_id(this);" name="<?php echo $widget->get_field_name('pg-user-privacy'); ?>" id="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[5]" value="6" <?php if(isset($instance['pg-user-privacy'])){ checked($selected_option, '6'); } ?>>
                                        <label for="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[5]"><?php _e('Logged In Users', 'profilegrid-widgets-privacy'); ?></label>
                                    </li>
                                    <li>
                                        <input type="radio" onchange="get_privacy_option_id(this);" name="<?php echo $widget->get_field_name('pg-user-privacy'); ?>" id="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[6]" value="8" <?php if(isset($instance['pg-user-privacy'])){ checked($selected_option, '8'); } ?> onClick="pm_show_hide(this, 'pg_widgets_privacy_users_html')">
                                        <label for="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[6]"><?php _e('Selected Users', 'profilegrid-widgets-privacy'); ?></label>
                                    </li>
                                    <div class="childfieldsrow" id="pg_widgets_privacy_users_html" style="<?php if(isset($instance['pg-user-privacy']) && $instance['pg-user-privacy']==8){ echo 'display:block;';}else{echo 'display:none;';}  ?>">  
                                        <div class="uimrow">

                                           
                                            <!-- multiselect dropdown to select groups--> 
                                            <div class="uiminput">
                                                <?php  $selected_users = "" ;
                                                if (isset($instance['pg_privacy_selected_users']))
                                                {
                                                    $selected_users = $instance['pg_privacy_selected_users'];
                                                }
                                                ?>
                                               <textarea  name="<?php echo $widget->get_field_name('pg_privacy_selected_users'); ?>"  id="<?php echo $widget->get_field_name('pg_privacy_selected_users'); ?>"><?php echo $selected_users; ?></textarea><br />
                                                <label for="<?php echo $widget->get_field_id('users'); ?>"> <?php _e('Enter comma seperated user IDs. ', 'profilegrid-widgets-privacy'); ?></label> 
                                                </div>
                                        </div>
                                    </div>   
                                    <!-- end multiselect dropdown
                                    . -->
                                    <li>
                                        <input type="radio" onchange="get_privacy_option_id(this);" name="<?php echo $widget->get_field_name('pg-user-privacy'); ?>" id="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[7]" value="9"  <?php if(isset($instance['pg-user-privacy'])){ checked($selected_option, '9'); } ?> onClick="pm_show_hide(this, 'pg_widgets_privacy_groups_html')">
                                        <label for="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[7]"><?php _e('Specific Groups', 'profilegrid-widgets-privacy'); ?></label>
                                    </li>
                                    <div class="childfieldsrow" id="pg_widgets_privacy_groups_html" style="<?php if(isset($instance['pg-user-privacy']) && $instance['pg-user-privacy']==9){ echo 'display:block;';}else{echo 'display:none;';}  ?>">  
                                        <div class="uimrow">                
                                            <label class="uimfield" for="<?php echo $widget->get_field_name('pg_privacy_selected_groups'); ?>"><?php _e('Groups to show widget', 'profilegrid-widgets-privacy'); ?></label>
                                            <!-- multiselect dropdown to select groups--> 
                                            <div class="uiminput">
                                                <select multiple name="<?php echo $widget->get_field_name('pg_privacy_selected_groups'). '[]'; ?>" id="<?php echo $widget->get_field_name('pg_privacy_selected_groups'); ?>">
                                                    <?php
                                                    $dbhandler = new PM_DBhandler;
                                                    $groups = $dbhandler->get_all_result('GROUPS');
                                                    foreach ($groups as $group) 
                                                    {
                                                        ?>
                                                        <option value="<?php echo $group->id; ?>" <?php if(isset($instance['pg_privacy_selected_groups'])){if(is_array($instance['pg_privacy_selected_groups'])){if(in_array($group->id, $instance['pg_privacy_selected_groups'])){echo 'selected';}}} ?> ><?php echo $group->group_name; ?></option>
                                                        <?php    
                                                    } ?>

                                                </select>
                                                <p class="description"><?php _e('Press ctrl or ⌘ (in Mac) while clicking to assign multiple ProfileGrid Groups','profilegrid-widgets-privacy') ?></p>
                                            </div>
                                        </div>
                                    </div>   
                                    <!-- end multiselect dropdown. -->

                                    <!-- end multiselect dropdown. -->
                                    <li>
                                        <input type="radio" onchange="get_privacy_option_id(this);" name="<?php echo $widget->get_field_name('pg-user-privacy'); ?>" id="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[8]" value="10"  <?php if(isset($instance['pg-user-privacy'])){ checked($selected_option, '10'); } ?> onClick="pm_show_hide(this, 'pg_widgets_privacy_roles_html')">
                                        <label for="<?php echo $widget->get_field_name('pg-user-privacy'); ?>[8]"><?php _e('User Roles', 'profilegrid-widgets-privacy'); ?></label>
                                    </li>
                                    <div class="childfieldsrow" id="pg_widgets_privacy_roles_html" style="<?php if(isset($instance['pg-user-privacy']) && $instance['pg-user-privacy']==10){ echo 'display:block;';}else{echo 'display:none;';}  ?>">  
                                        <div class="uimrow">
                                            <label class="uimfield" for="<?php echo $widget->get_field_name('pg_privacy_selected_roles'); ?>">
                                                 <?php _e('User roles to show widget', 'profilegrid-widgets-privacy'); ?>
                                            </label>
                                            <!-- multiselect dropdown to select groups--> 
                                            <div class="uiminput">
                                                <select multiple name="<?php echo $widget->get_field_name('pg_privacy_selected_roles').'[]'; ?>" id="<?php echo $widget->get_field_name('pg_privacy_selected_roles'); ?>">
                                                    <?php
                                                    $args = array(
                                                        'orderby' => 'first_name',
                                                        'order'   => 'ASC'
                                                    );
                                                    $users = get_users( $args );
                                                    global $wp_roles;
                                                     $wp_roles = new WP_Roles();
                                                 //   $all_roles = $wp_roles->get_names();
                                                  //  $rol = implode(',',$all_roles);
                                                //    $user_roles = explode(',',$rol);
                                                    //print_r($tab_meta['selected_user_roles']);
                                                //    foreach ($user_roles as $index => $role) 
                                                     foreach ( $wp_roles->roles as $key=>$value )
                                                    {
												     ?>
                                                        <option value="<?php echo $key; ?>" <?php if(isset($instance['pg_privacy_selected_roles']) ){if(is_array($instance['pg_privacy_selected_roles'])){if(in_array($key, $instance['pg_privacy_selected_roles'])){echo 'selected';}}} ?> ><?php echo $value['name']; ?></option>
                                                        <?php    
                                                    } ?>

                                                </select>
                                                <p class="description"><?php _e('Press ctrl or ⌘ (in Mac) while clicking to assign multiple User roles','profilegrid-widgets-privacy') ?></p>
                                            </div>
                                        </div>
                                    </div>    
                                    <!-- end multiselect dropdown. -->

                                </ul>
                                <div class="errortext"></div>
                            </div>
        <?php
                }
             // else
              //  {
                    ?><!--<div class='pg-alert-warning pg-alert-info'> <?php
                      //  _e('Please enable extension in global setting of widgets privacy.', 'profilegrid-widgets-privacy');
                    ?> </div>--><?php
              //  }
            }
        return $instance;
    }
    
    public function pg_widgets_privacy_save_fields($instance, $new_instance, $old_instance)
    { 
        $instance['pg-user-privacy'] = (!empty($new_instance['pg-user-privacy']) ) ? strip_tags($new_instance['pg-user-privacy']) : ''; 
	$instance['pg_privacy_selected_users'] = (!empty($new_instance['pg_privacy_selected_users']) ) ? esc_sql($new_instance['pg_privacy_selected_users']) : ''; 
        $instance['pg_privacy_selected_groups'] = (!empty($new_instance['pg_privacy_selected_groups']) ) ? esc_sql($new_instance['pg_privacy_selected_groups']) : ''; 
        $instance['pg_privacy_selected_roles'] = (!empty($new_instance['pg_privacy_selected_roles']) ) ? esc_sql($new_instance['pg_privacy_selected_roles']) : ''; 
        return $instance;
    }
        
        
        public function Profilegrid_widgets_privacy_admin_menu()
	{
                add_submenu_page("profilegrid_widgets_privacy_admin_menu_hide",__("Widget Privacy Settings","profilegrid_widgets_privacy"),__("Widget Privacy Settings","profilegrid_groups_slider"),"manage_options","pm_widgets_privacy_settings",array( $this, 'pm_widgets_privacy_settings' ));
        }
	
        public function pm_widgets_privacy_settings()
        {
            include 'partials/profilegrid-widgets-privacy-admin-display.php';
        }
        
        public function Profilegrid_widgets_privacy_add_option_setting_page()
        {
            include 'partials/profilegrid-widgets-privacy-setting-option.php';
        }
        
        public function profile_magic_custom_notifications()
        {
            if (!class_exists('Profile_Magic') ) {
                    
                $this->profilegrid_custom_notification_installation();
                    //wp_die( "ProfileGrid Stripe won't work as unable to locate ProfileGrid plugin files." );
            }
            
           
        }
        
        public function profilegrid_custom_notification_installation()
        {
            $plugin_slug= 'profilegrid-user-profiles-groups-and-communities';
            $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
            $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo sprintf(__( "Profilegrid Widget Privacy work with ProfileGrid Plugin. You can install it  from <a href='%s'>Here</a>.", 'profilegrid-widgets-privacy'),$installUrl ); ?></p>
            </div>
            <?php
             $plugin = trim(basename(plugin_dir_path(dirname( __FILE__))).'/profilegrid-widgets-privacy.php');
               deactivate_plugins($plugin);

        }
        
        
        
        public function activate_sitewide_plugins($blog_id)
        {
            // Switch to new website
            $dbhandler = new PM_DBhandler;
            $activator = new Profile_Magic_Activator;
            switch_to_blog( $blog_id );
            // Activate
            foreach( array_keys( get_site_option( 'active_sitewide_plugins' ) ) as $plugin ) {
                do_action( 'activate_'  . $plugin, false );
                do_action( 'activate'   . '_plugin', $plugin, false );
                $activator->activate();
                
            }
            // Restore current website 
            restore_current_blog();
        }
       
       
        
     

}
