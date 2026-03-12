<?php
/*
 * To display lowest rated users rating in widget. 
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

if (!class_exists('Profilegrid_User_Slider_Widget')) :

    class Profilegrid_User_Slider_Widget extends WP_Widget {
        /*
         *  registers basic widget information.
         */

        public function __construct() {
            $widget_options = array(
                'classname' => 'pg_users_slider_widget',
                'description' => __('The widget will display users in slider.', 'profilegrid-user-slider'),
            );
            parent::__construct('pg_users_slider_widget', __('ProfileGrid User Profile Slider', 'profilegrid-user-slider'), $widget_options);
        }

        public function form($instance) { 
            $pmrequests = new PM_request;
            $title = !empty($instance['title']) ? $instance['title'] : '';
            $show_name = !empty($instance['show_name']) ? $instance['show_name'] : '5';
            $show_email_id = !empty($instance['show_email_id']) ? $instance['show_email_id'] : '5';
            $show_user_name = !empty($instance['show_user_name']) ? $instance['show_user_name'] : '5';
            $show_profile_link = !empty($instance['show_profile_link']) ? $instance['show_profile_link'] : '5';
            $show_auto_play = !empty($instance['show_auto_play']) ? $instance['show_auto_play'] : '5';
            $slide = !empty($instance['slide']) ? $instance['slide'] : '5';
            $dots = !empty($instance['dots']) ? $instance['dots'] : '5';
            $gid = !empty($instance['uid']) ? $instance['uid'] : '';
            $dbhandler = new PM_DBhandler;
            $users = $dbhandler->pm_get_all_users();
            ?>

            <p>
                <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:', 'profilegrid-user-slider'); ?>
                    <input type="text" class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" value="<?php echo esc_attr($title); ?>" />
                </label>
            </p>

            <p>
                <label for="<?php echo $this->get_field_id('uid'); ?>"><?php _e('Select Users', 'profilegrid-user-slider'); ?></label>
                <select multiple class="widefat" id="<?php echo $this->get_field_id('uid'); ?>" name="<?php echo $this->get_field_name('uid') . '[]'; ?>">
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user->ID; ?>" <?php if ($gid<>""){if(is_array($instance['uid'])){if (in_array($user->ID, $instance['uid'])) {
                    echo 'selected';
                        }}} ?>><?php echo $pmrequests->pm_get_display_name($user->ID); ?></option> 
            <?php endforeach; ?>
                </select>
            </p>
            
            <p>
                <label for="<?php echo $this->get_field_id('show_name'); ?>"><?php _e('Display:<br>Full Name', 'profilegrid-user-slider'); ?></label> 
                <input name="<?php echo $this->get_field_name('show_name'); ?>" id="<?php echo $this->get_field_id('show_name'); ?>" type="checkbox" <?php checked($show_name, '1'); ?>  value="1"  />
            </p>
            
            <p>
                <label for="<?php echo $this->get_field_id('show_email_id'); ?>"><?php _e('Email', 'profilegrid-user-slider'); ?></label> 
                <input name="<?php echo $this->get_field_name('show_email_id'); ?>" id="<?php echo $this->get_field_id('show_email_id'); ?>" type="checkbox" <?php checked($show_email_id, '1'); ?>  value="1"  />
            </p>
            <p>
                <label for="<?php echo $this->get_field_id('show_user_name'); ?>"><?php _e('Username', 'profilegrid-user-slider'); ?></label> 
                <input name="<?php echo $this->get_field_name('show_user_name'); ?>" id="<?php echo $this->get_field_id('show_user_name'); ?>" type="checkbox" <?php checked($show_user_name, '1'); ?>  value="1"  />
            </p>
            
            <p>
                <label for="<?php echo $this->get_field_id('show_profile_link'); ?>"><?php _e('Link User Profile', 'profilegrid-user-slider'); ?></label> 
                <input name="<?php echo $this->get_field_name('show_profile_link'); ?>" id="<?php echo $this->get_field_id('show_profile_link'); ?>" type="checkbox" <?php checked($show_profile_link, '1'); ?>  value="1"  /> 
            </p>
            
            <p>
                <label for="<?php echo $this->get_field_id('show_auto_play'); ?>"><?php _e('Autoplay', 'profilegrid-user-slider'); ?></label> 
                <input name="<?php echo $this->get_field_name('show_auto_play'); ?>" id="<?php echo $this->get_field_id('show_auto_play'); ?>" type="checkbox" <?php checked($show_auto_play, '1'); ?>  value="1"  /> 
            </p>
            <p>
                <label for="<?php echo $this->get_field_id('slide'); ?>"><?php _e('No. of Slides to Display', 'profilegrid-user-slider'); ?></label>
                <select class="widefat" id="<?php echo $this->get_field_id('slide'); ?>" name="<?php echo $this->get_field_name('slide'); ?>">
                    <?php for ($slide = 1; $slide <= 5; $slide++) { ?>
                        <option value="<?php echo $slide; ?>" <?php if(isset($instance['slide'])){if ($slide == $instance['slide']) {
                    echo 'selected';
                        }} ?>><?php echo $slide; ?></option> 
            <?php } ?>
                </select>
            </p>
            <p>
                <label for="<?php echo $this->get_field_id('slide_to_scroll'); ?>"><?php _e('No. of Slides to Scroll', 'profilegrid-user-slider'); ?></label>
                <select class="widefat" id="<?php echo $this->get_field_id('slide_to_scroll'); ?>" name="<?php echo $this->get_field_name('slide_to_scroll'); ?>">
            <?php for ($slide_to_scroll = 1; $slide_to_scroll <= 5; $slide_to_scroll++) { ?>
                        <option value="<?php echo $slide_to_scroll; ?>" <?php if(isset($instance['slide_to_scroll'])){ if ($slide_to_scroll == $instance['slide_to_scroll']) {
                    echo 'selected';
                        }} ?>><?php echo $slide_to_scroll; ?></option> 
            <?php } ?>
                </select>
            </p>
           
            <?php
        }

        public function widget($args, $instance) {

            $title = apply_filters('widget_title', $instance['title']);
            //$selected_users = $instance['uid'];
            
            $show_name = $instance['show_name'];
            $show_profile_link = $instance['show_profile_link'];
            $show_user_name = $instance['show_user_name'];
            $show_email_id = $instance['show_email_id'];
            $slides_to_show = $instance['slide'];
            $slide_to_scroll = $instance['slide_to_scroll'];
            $show_auto_play = $instance['show_auto_play'];
            //$dots = $instance['dots'];
            

            // before and after widget arguments are defined by themes
            echo $args['before_widget'];
            if (!empty($title))
                echo $args['before_title'] . $title . $args['after_title'];
                $dbhandler = new PM_DBhandler;
            //globel saved groups. 
                
           
            $dots = 'false';
            if($instance['uid'] == 0)
            {
                $selected_users = maybe_unserialize($dbhandler->get_global_option_value('pm_selected_users', array()));
            }
            else
            {
                $selected_users = $instance['uid'];
                
            }
            if (class_exists('Profile_Magic')) {
                if ($dbhandler->get_global_option_value('pm_enable_user_slider') == 1) {
                    
                    $profilegrid_user_slider = '';
                    $version = '';   
                    $public_class = new Profilegrid_user_slider_Public($profilegrid_user_slider, $version);
                    $public_class->show_users_slider($selected_users, $show_user_name, $show_name, $show_email_id, $show_profile_link,  $show_auto_play, $slide_to_scroll, $slides_to_show, $dots, $args['widget_id']);
                }
            }

            echo $args['after_widget'];
        }

        public function update($new_instance, $old_instance) {
            
            $instance['title'] = (!empty($new_instance['title']) ) ? strip_tags($new_instance['title']) : '';
            $instance['uid'] = (!empty($new_instance['uid']) ) ? esc_sql($new_instance['uid']) : '';
            $instance['show_image_link'] = (!empty($new_instance['show_image_link']) ) ? strip_tags($new_instance['show_image_link']) : 0;
            $instance['show_name'] = (!empty($new_instance['show_name']) ) ? strip_tags($new_instance['show_name']) : 0;
            $instance['show_profile_link'] = (!empty($new_instance['show_profile_link']) ) ? strip_tags($new_instance['show_profile_link']) : 0;
            $instance['show_user_name'] = (!empty($new_instance['show_user_name']) ) ? strip_tags($new_instance['show_user_name']) : 0;
            $instance['show_email_id'] = (!empty($new_instance['show_email_id']) ) ? strip_tags($new_instance['show_email_id']) : 0;
            $instance['show_auto_play'] = (!empty($new_instance['show_auto_play']) ) ? strip_tags($new_instance['show_auto_play']) : 0;
            $instance['slide_to_scroll'] = (!empty($new_instance['slide_to_scroll']) ) ? strip_tags($new_instance['slide_to_scroll']) : '';
            $instance['slide'] = (!empty($new_instance['slide']) ) ? strip_tags($new_instance['slide']) : '';
            //$instance['dots'] = (!empty($new_instance['dots']) ) ? strip_tags($new_instance['dots']) : 0;
            return $instance;
        }

    }

    
endif;