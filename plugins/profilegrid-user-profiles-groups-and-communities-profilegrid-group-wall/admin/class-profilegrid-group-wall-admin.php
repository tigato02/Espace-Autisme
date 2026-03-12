<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Group_Wall
 * @subpackage Profilegrid_Group_Wall/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Group_Wall
 * @subpackage Profilegrid_Group_Wall/admin
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Group_Wall_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_group_wall    The ID of this plugin.
	 */
	private $profilegrid_group_wall;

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
	 * @param      string    $profilegrid_group_wall       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_group_wall, $version ) {

		$this->profilegrid_group_wall = $profilegrid_group_wall;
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
		 * defined in Profilegrid_Group_Wall_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Group_Wall_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) {
                wp_enqueue_style( $this->profilegrid_group_wall, plugin_dir_url( __FILE__ ) . 'css/profilegrid-group-wall-admin.css', array(), $this->version, 'all' );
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
		 * defined in Profilegrid_Group_Wall_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Group_Wall_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
            if (class_exists('Profile_Magic') ) {
                wp_enqueue_script( $this->profilegrid_group_wall, plugin_dir_url( __FILE__ ) . 'js/profilegrid-group-wall-admin.js', array( 'jquery' ), $this->version, false );
            }
	}
        
        public function activate_sitewide_plugins($blog_id)
        {
            // Switch to new website
            $dbhandler = new PM_DBhandler;
            $pg_groupwall_activator = new Profilegrid_Group_Wall_Activator();
            switch_to_blog( $blog_id );
            // Activate
            foreach( array_keys( get_site_option( 'active_sitewide_plugins' ) ) as $plugin ) {
                do_action( 'activate_'  . $plugin, false );
                do_action( 'activate'   . '_plugin', $plugin, false );
                $pg_groupwall_activator->create_page();
            }
            // Restore current website 
            restore_current_blog();
        }
        
        public function profilegrid_group_wall_admin_menu()
	{
                add_submenu_page("profilegrid_group_wall_admin_menu_hide",__("Group Wall Settings","profilegrid-group-wall"),__("Group Wall Settings","profilegrid-group-wall"),"manage_options","pm_group_wall_settings",array( $this, 'pm_group_wall_settings' ));
        }
	
        public function pm_group_wall_settings()
        {
            include 'partials/profilegrid-group-wall-admin-display.php';
        }
        
        public function profilegrid_group_wall_add_option_setting_page()
        {
            include 'partials/profilegrid-group-wall-setting-option.php';
        }
        
        public function profile_magic_wall_notice_fun()
        {
            if (!class_exists('Profile_Magic') ) {
                    
                $this->wall_installation();
                    //wp_die( "ProfileGrid Stripe won't work as unable to locate ProfileGrid plugin files." );
            }
        }
        
        public function wall_installation()
        {
            $plugin_slug= 'profilegrid-user-profiles-groups-and-communities';
            $installUrl = admin_url('update.php?action=install-plugin&plugin=' . $plugin_slug);
            $installUrl = wp_nonce_url($installUrl, 'install-plugin_' . $plugin_slug);
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo sprintf(__( "ProfileGrid Group Wall work with ProfileGrid Plugin. You can install it  from <a href='%s'>Here</a>.", 'profilegrid-group-wall'),$installUrl ); ?></p>
            </div>
            <?php
            $plugin = trim(basename(plugin_dir_path(dirname(__FILE__))) . '/profilegrid-group-wall.php');
            deactivate_plugins($plugin);
        }

        public function pg_groupwall_shortcode($html)
        {
           $path =  plugin_dir_url(__FILE__);
           $dbhandler = new PM_DBhandler;
           $group_wall_page =  get_edit_post_link($dbhandler->get_global_option_value('pm_group_wall_page'));
            $html = '<div class="pg-scsubblock">
            <div class="pg-scblock pg-sctitle">'.__("Wall Post Submission Form","profilegrid-group-wall").'</div>
            <div class="pg-scblock"><a href="'.$group_wall_page.'" target="_blank"><span class="pg-code">[PM_Add_WallPost]</span></a></div>
            <div class="pg-scblock"><img class="pg-scimg" src="'.$path.'partials/images/sc-13.jpg"></div>
            <div class="pg-scblock pg-scdesc">'.__('Allows group members to write and submit posts to their group wall. Users can also upload and attach images to their wall posts.','profilegrid-group-wall').'</div>
            </div>';
            return $html;
            
        }
        
        public function profilegrid_group_wall_access_meta_box()
        {
            $this->enqueue_scripts();
            $this->enqueue_styles();
            add_meta_box( 'profile-magic-wall-access-metabox', __( 'User Group(s)','profilegrid-group-wall'),array( $this, 'pm_display_meta_box' ), 'pg_groupwalls','side');
        }
        
        public function pm_display_meta_box($post)
        {
            $dbhandler = new PM_DBhandler;
            $pmrequests = new PM_request;
            $selected_group = get_post_meta($post->ID,'pm_accessible_groups',true);
            ?>
                 <select name="pm_accessible_groups[]" id="pm_accessible_groups" multiple required>
                    <?php
                     $groups = $dbhandler->get_all_result('GROUPS');
                    foreach($groups as $group)
                    {
                       ?>
                     <option value="<?php echo $group->id;?>" <?php if(is_array($selected_group) && in_array($group->id,$selected_group))echo 'selected';?>><?php echo $group->group_name;?></option>
                    <?php
                     }
                    ?>
                </select>

            <?php
        }
        
        public function profile_magic_save_wall_access_meta($post_id)
        {
            if(isset($post_id) && isset($_POST['pm_accessible_groups']))
            {
               update_post_meta($post_id,'pm_accessible_groups',$_POST['pm_accessible_groups']);	
            }
        }
        
            
}
