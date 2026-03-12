<?php
class PM_Helper_MENUINTEGRATION{

public function pm_menus_integration()
    {
        $dbhandler = new PM_DBhandler;
        $custom_menus = array();
        
        $login_menu_status = $dbhandler->get_global_option_value('pm_enable_login_menu_integration','1');
        $forgotpassword_menu_status = $dbhandler->get_global_option_value('pm_enable_forgot_password_menu_integration','1');
        $myprofile_menu_status = $dbhandler->get_global_option_value('pm_enable_myprofile_menu_integration','1');
        $allgroups_menu_status = $dbhandler->get_global_option_value('pm_enable_all_groups_menu_integration','1');
	
        $custom_menus['pg-login-menu'] = array('id'=>'pg-login-menu','title'=>'Login','status'=>$login_menu_status,'class'=>'pg-login-menu');
        $custom_menus['pg-forgotpassword-menu'] = array('id'=>'pg-forgotpassword-menu','title'=>'Reset Password','status'=>$forgotpassword_menu_status,'class'=>'pg-forgotpassword-menu');
        $custom_menus['pg-myprofile-menu'] = array('id'=>'pg-myprofile-menu','title'=>'User Profile','status'=>$myprofile_menu_status,'class'=>'pg-myprofile-menu');
        $custom_menus['pg-allgroups-menu'] = array('id'=>'pg-allgroups-menu','title'=>'User Groups','status'=>$allgroups_menu_status,'class'=>'pg-usergroups-menu');
        
        $pm_menus_order_status = $dbhandler->get_global_option_value('pm_menus_order_status',$custom_menus);
        return apply_filters('pm_menus_integration',$pm_menus_order_status);
 // return $custom_menus;
    }
    
    public function generate_menu_links($id,$menu,$last_item,$parent,$order)
    {
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
        $menu_html='';
        $menuclass = '';
        $item = $last_item;
        if(isset($last_item->classes))
        {
            $menuclass = $last_item->classes;
        }
        
        $logout_label = $menu['title'];
        
     if(isset($menu) && $menu['status']=='1')
       {
           switch($id)
           {
                case 'pg-login-menu':
                  if (is_user_logged_in())
                  {
                     $login_page_url = wp_logout_url();
                     $logout_label =  $dbhandler->get_global_option_value('pm_logout_menu_label','Logout');
                     $menu_html = $this->generate_menu_object_links($logout_label,$login_page_url,$item,$parent,$menuclass,$order);
                     
                  }
                  else
                  {
                      $login_page_url = $pmrequests->profile_magic_get_frontend_url('pm_user_login_page',site_url('/wp-login.php'));
                      $menu_html = $this->generate_menu_object_links($logout_label,$login_page_url,$item,$parent,$menuclass,$order);
                      
                  }
                break;
              
                case 'pg-forgotpassword-menu':
                  $login_page_url=  $pmrequests->profile_magic_get_frontend_url('pm_forget_password_page',site_url('/wp-login.php?action=lostpassword'));  
                  if (!is_user_logged_in())
                  {
                   $login_page_url=  $pmrequests->profile_magic_get_frontend_url('pm_forget_password_page',site_url('/wp-login.php?action=lostpassword'));              
                   $menu_html = $this->generate_menu_object_links($logout_label,$login_page_url,$item,$parent,$menuclass,$order);
                  }
                  
                break;
                  
                case 'pg-myprofile-menu':
                  $login_page_url = $pmrequests->profile_magic_get_frontend_url('pm_user_profile_page','');
                  $menu_html = $this->generate_menu_object_links($logout_label,$login_page_url,$item,$parent,$menuclass,$order);
                
                break;
               
               case 'pg-allgroups-menu':
                 $login_page_url = $pmrequests->profile_magic_get_frontend_url('pm_groups_page','');
                 $menu_html = $this->generate_menu_object_links($logout_label,$login_page_url,$item,$parent,$menuclass,$order);
                 
                 break;
               
            }
            
            return $menu_html;
   }
    }
    
    public function get_admin()
    {
        $admin_id = 0;
        $super_admins = get_super_admins();
        if(!empty($super_admins))
        {
            $admin_id = get_user_by('login',$super_admins[0] );
        }
       return $admin_id;
    }
    
    public function generate_menu_object_links($title,$url,$item1,$parent=0,$classess=array(),$order=0)
    {
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
        $item = new stdClass();
        $user_id = get_current_user_id();
      
        if (!empty($item1)):
            $menu_order = $item1->menu_order + $order;
        else:
              $menu_order = $order;
        endif;
      
        $enable_menu_integration = $dbhandler->get_global_option_value('pm_enable_menu_integration','0');
        $show_profile_image = $dbhandler->get_global_option_value('pg_show_menu_profile_img','0');
                   
        $theme_locations = get_registered_nav_menus();
        foreach($theme_locations as $key=>$location)
        {
            $pg_option_name = 'pm_show_in_submenu_'.$key;
            if($enable_menu_integration == 1 && $dbhandler->get_global_option_value($pg_option_name) == 1)
            { 
                if(is_array($classess))
                { 
                    if($parent == 0 )
                    { 
                       array_push($classess,"menu-item-has-children pg-login-menu-item");
                    }
                    
                    

                }
            }
            
            
            
        }
        //echo $dbhandler->get_global_option_value('pm_show_in_submenu'); 
      
        if(!empty($item))
        {           
                $item->ID                           =       1000000 + $order;
                $item->post_author                  =       isset($this->get_admin()->ID)?$this->get_admin()->ID:0;
                $item->post_date                    =       '2021-05-07 09:44:26';
                $item->post_date_gmt                =       '2020-09-05 10:09:58';
                $item->post_content                 =       '';
                $item->post_title                   =       $title;
                $item->post_excerpt                 =       '';
                $item->post_status                  =       'publish';
                $item->comment_status               =       'closed';
                $item->ping_status                  =       'closed';
                $item->post_password                =       '';
                $item->post_name                    =       $item->ID;
                $item->to_ping                      =       '';
                $item->pinged                       =       '';
                $item->post_modified                =       '2021-05-07 09:44:26';
                $item->post_modified_gmt            =       '2021-05-07 09:44:26';
                $item->post_content_filtered        =       '';
                $item->post_parent                  =       $parent;
                $item->guid                         =       $url;
                $item->menu_order                   =       $menu_order;
                $item->post_type                    =       'nav_menu_item';
                $item->post_mime_type               =       '';
                $item->comment_count                =       '0';
                $item->filter                       =       'raw';
                $item->db_id                        =       $item->ID;
                $item->menu_item_parent             =       $parent;
                $item->object_id                    =       $item->ID;
                $item->object                       =       'custom';
                $item->type                         =       'custom';
                $item->type_label                   =       'Custom Links';
                $item->url                          =       $url;
                $item->title                        =       $title;
                $item->target                       =       '';
                $item->attr_title                   =       '';  
                $item->description                  =       '';
                if($order==1 && $show_profile_image==1)
                {
                    //array_push($classess,"pm_menu_show_profile_image");
                     $item->classes                      =       'pg_menu_login_logout pm_menu_show_profile_image';
                }
                else
                {
                    $item->classes                      =       'pg_menu_login_logout';
                }
                $item->xfn                          =       '';
                $item->current                      =       '';
                $item->current_item_ancestor        =       '';
                $item->current_item_parent          =       '';
                $item->category_post                =       '';
                
                
        }
         
        if(!empty($item1))
        {
            foreach($item1 as $key=>$value)
            { 
                if(!isset($item->$key))
                {
                    $item->$key = $value;
                }
            }
        }
        
      

        
            return $item;
    }

        
}

?>