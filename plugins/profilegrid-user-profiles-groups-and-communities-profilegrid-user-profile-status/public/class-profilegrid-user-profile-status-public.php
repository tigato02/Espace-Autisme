<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_User_Profile_Status
 * @subpackage Profilegrid_User_Profile_Status/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_User_Profile_Status
 * @subpackage Profilegrid_User_Profile_Status/public
 * @author     Your Name <email@example.com>
 */
class Profilegrid_User_Profile_Status_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_user_profile_status    The ID of this plugin.
	 */
	private $profilegrid_user_profile_status;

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
	 * @param      string    $profilegrid_user_profile_status       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_user_profile_status, $version ) {

		$this->profilegrid_user_profile_status = $profilegrid_user_profile_status;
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
		 * defined in Profilegrid_User_Profile_Status_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_User_Profile_Status_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
                wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( $this->profilegrid_user_profile_status, plugin_dir_url( __FILE__ ) . 'css/profilegrid-user-profile-status-public.css', array(), $this->version, 'all' );
                //wp_enqueue_style( 'select2', plugin_dir_url( __FILE__ ) . 'css/select2.css', array(), $this->version, 'all' );

                
        }

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
                $dbhandler = new PM_DBhandler;
		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Profilegrid_User_Profile_Status_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_User_Profile_Status_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
                wp_enqueue_script('jquery');
                wp_enqueue_script('wp-color-picker');
                //wp_enqueue_script( 'select2full', plugin_dir_url( __FILE__ ) . 'js/select2.js', array( 'jquery' ), $this->version, false );
                
                wp_enqueue_script('slider', plugin_dir_url( __FILE__ ) . 'js/slider.js', array('jquery'), $this->version, false );
               
                wp_enqueue_script( $this->profilegrid_user_profile_status, plugin_dir_url( __FILE__ ) . 'js/profilegrid-user-profile-status-public.js', array(), $this->version, true );
                    $slider = array();
                    $slider['pm_profile_status_appearance_time'] = $dbhandler->get_global_option_value('pm_profile_status_appearance_time','0')*1000;
                    wp_localize_script($this->profilegrid_user_profile_status, 'pm_slider_obj',$slider);
	}
        
        public function pm_show_profile_image_html($html,$uid,$cuid,$user_info)
        {
            $dbhandler = new PM_DBhandler;
            $enable = $dbhandler->get_global_option_value('pm_enable_profile_status','0');
            if($enable==1)
            {
            
                $id = ($uid != $cuid)?'id="pm-show-profile-image"':'';
                 $is_unseen_status = $this->pg_is_unseen_status($uid,$cuid);
                  $class = ($is_unseen_status!=false && $uid != $cuid)?'pm-has-unseen-status':'';
                $html ='<div '.$id.' class="pm-profile-image pm-difl pm-pad10 '.$class.'">'. get_avatar($user_info->user_email,150,'',false,array('class'=>'pm-user','force_display'=>true));
                if($uid == $cuid):
                    $html .='<div class="pm-bg-dk pg-profile-change-img">
                        <div id="pm-change-image" class="pg-item-image-change">
                            <i class="fa fa-camera-retro" aria-hidden="true"></i>';
                        $html .=   __('Update Image','profilegrid-user-profile-status');
                        $html .='</div>

                        <div id="pm-change-status" class="pg-item-status-change">
                            <i class="fa fa-plus" aria-hidden="true"></i>';
                      $html .=   __('Add Status','profilegrid-user-profile-status');
                    $html .='</div>

                    </div>';
                else:

                     $html .='<div class="pm-bg-dk pg-profile-change-img">
                        <div id="pm-change-image" class="pg-item-image-change">
                            <i class="fa fa-camera-retro" aria-hidden="true"></i>';
                        $html .=   __('View Profile Image','profilegrid-user-profile-status');
                        $html .='</div>';
                    if(!empty($this->pg_get_user_status($uid))):        
                       $html .= '<div class="pg-view-user-status" id="pm-view-status">
                            <i class="fa fa-eye" aria-hidden="true"></i>';
                      $html .=   __('View Status','profilegrid-user-profile-status');
                    $html .='</div>';
                        endif;
                   $html .='</div>';

                endif;
                $html .= '</div>';

                if($this->pg_is_active_my_status($uid,$cuid))
                {
                    $html .= '<a></a><div class="pg-view-my-status" id="pm-view-status"><a >View My Status</a></div>';
                }
            }
            
            return $html;
        }
        
        public function pg_is_active_my_status($uid,$cuid)
        {
            $dbhandler = new PM_DBhandler;
            $pm_activator = new Profile_Magic_Activator;
            $pmrequests = new PM_request;
            $path =  plugin_dir_url(__FILE__);
            $current_user = wp_get_current_user();
            $mystatus = $this->pg_get_user_status($uid);
            
            if($uid==$cuid && !empty($mystatus))
            {
                return true;
            }
            else
            {
                return false;
            }
            
        }
        
        public function pg_is_unseen_status($uid,$cuid)
        {
             
             $statuses = $this->pg_get_user_status($uid);
             $unseen = 0;
             $seen = 0;
             if(!empty($statuses))
             {
                 foreach($statuses as $status)
                 {
                     $is_viewed = $this->pm_is_status_viewed($status->id,$cuid);
                     if($is_viewed)
                     {
                         $seen = $seen+1;
                     }
                     else
                     {
                         $unseen = $unseen+1;
                     }
                 }
                 
                 if($unseen>0)
                 {
                     return $unseen;
                 }
                 else
                 {
                     return false;
                 }
             }
             else
             {
                 return false;
             }
        }
        
        public function pg_get_user_status($uid)
        {
            $dbhandler = new PM_DBhandler;
            $pm_activator = new Profile_Magic_Activator;
            $identifier = 'USER_STATUS';
            $where = array('status_uid'=>$uid);
            $duration_type = $dbhandler->get_global_option_value('pm_profile_status_duration_type','hours');
            $duration = $dbhandler->get_global_option_value('pm_profile_status_duration','24');
            switch($duration_type)
            {
                case 'seconds':
                    $time = $duration;
                    break;
                case 'minutes':
                    $time = $duration * 60;
                    break;
                case 'hours':
                    $time = $duration * 60 * 60;
                    break;
                case 'days':
                    $time = $duration * 60 * 60 * 24;
                    break;   
            }
            
            $current_time = current_time( 'mysql' );
            $old_additional = "and DATE_SUB('".$current_time."',INTERVAL ".$time." SECOND) > status_date";
            $old_user_status  = $dbhandler->get_all_result($identifier,'*',$where,'results',0,false,'status_date','DESC',$old_additional);
            if(isset($old_user_status) && !empty($old_user_status)):
                foreach($old_user_status as $status)
                {
                    $dbhandler->remove_row($identifier,'id', $status->id);
                }
            endif;
            
            $additional = "and DATE_SUB('".$current_time."',INTERVAL ".$time." SECOND) <= status_date";
            $user_status  = $dbhandler->get_all_result($identifier,'*',$where,'results',0,false,'id',false,$additional);
            
            
            return $user_status;
        }
        
        public function profile_page_popup_html($uid)
        {
            $dbhandler = new PM_DBhandler;
            $enable = $dbhandler->get_global_option_value('pm_enable_profile_status','0');
            if($enable==1)
            {
                include 'partials/add-user-status-form.php';
            }
        }
        
        public function profile_page_mystatus_popup_html($uid)
        {
            $dbhandler = new PM_DBhandler;
            $enable = $dbhandler->get_global_option_value('pm_enable_profile_status','0');
            if($enable==1)
            {
                include 'partials/view-status-popup.php';
            }
        }
        
        public function pg_add_user_status()
        {
            $dbhandler = new PM_DBhandler;
            $pm_activator = new Profile_Magic_Activator;
            $pmrequests = new PM_request;
            $notification = new Profile_Magic_Notification; 
            $path =  plugin_dir_url(__FILE__);
            $current_user = wp_get_current_user();
            $identifier = 'USER_STATUS';
            if(isset($_POST['status_uid']) && $_POST['status_uid']==$current_user->ID)
            {
                    $filefield = $_FILES['status_image'];
                    $allowed_ext ='jpg|jpeg|png|gif';
                    $attachment_id ='';
                    if(!empty($filefield))
                    {
                        $attachment_id = $pmrequests->make_upload_and_get_attached_id($filefield,$allowed_ext);
                    }
                  
                    $exclude = array("add_status","status_image");
                    $post = $pmrequests->sanitize_request($_POST,$identifier,$exclude);
                    $post['status_image'] = $attachment_id;
                    $post['status_date'] = current_time( 'mysql' );
                    if($post!=false)
                    {
                            foreach($post as $key=>$value)
                            {
                              $data[$key] = $value;
                              $arg[] = $pm_activator->get_db_table_field_type($identifier,$key);
                            }
                            $status_id = $dbhandler->insert_row($identifier, $data,$arg);
                            do_action('pg_user_update_profile_status',$_POST['status_uid'],$attachment_id,$status_id);
                            $notification->pg_new_user_status_notification($status_id,$data);
                    }

                    $redirect_url = $pmrequests->profile_magic_get_frontend_url('pm_user_profile_page',site_url('/wp-login.php'));
                    wp_redirect( esc_url_raw($redirect_url ) );
                    exit;
            }
        }
        
        public function pm_delete_user_status()
        {
            $dbhandler = new PM_DBhandler;
            $pm_activator = new Profile_Magic_Activator;
            $status_id = filter_input(INPUT_POST, 'status_id');
            $identifier = 'USER_STATUS';
            $dbhandler->remove_row($identifier,'id', $status_id);
            die;
        }
        
        public function pm_update_user_status_views()
        {
            $dbhandler = new PM_DBhandler;
            $pm_activator = new Profile_Magic_Activator;
            $viewer_id = filter_input(INPUT_POST, 'viewer_id');
            $status_id = filter_input(INPUT_POST, 'status_id');
            $identifier = 'STATUS_VIEWS';
            $post = array();
            $post['viewer_uid'] = $viewer_id;
            $post['status_id'] = $status_id;       
            $post['viewer_time'] = current_time( 'mysql' );
            $is_viewed = $this->pm_is_status_viewed($status_id, $viewer_id);
            print_r($is_viewed);
            if($post!=false && empty($is_viewed))
            {
                    foreach($post as $key=>$value)
                    {
                      $data[$key] = $value;
                      $arg[] = $pm_activator->get_db_table_field_type($identifier,$key);
                    }
                    echo $dbhandler->insert_row($identifier,$data,$arg);
            }
            die;
        }
        
        public function pm_is_status_viewed($status_id,$viewer_id)
        {
            $dbhandler = new PM_DBhandler;
            $identifier = 'STATUS_VIEWS';
            //$pm_activator = new Profile_Magic_Activator;
            $is_viewed = $dbhandler->get_all_result($identifier,'*',array('viewer_uid'=>$viewer_id,'status_id'=>$status_id));
            return $is_viewed;
        }
        
        public function pm_status_seen_by_id($id)
        {
            $dbhandler = new PM_DBhandler;
            $identifier = 'STATUS_VIEWS';
            //$pm_activator = new Profile_Magic_Activator;
            $seen = $dbhandler->get_all_result($identifier,'*',array('status_id'=>$id));
            return $seen;
            
        }
        
        
}
