<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_user_slider
 * @subpackage Profilegrid_user_slider/public
 */
/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_user_slider
 * @subpackage Profilegrid_user_slider/public
 * @author     Your Name <email@example.com>
 */

/**
 * short code variables 
 * ------------------------
 * user_ids_show = "1,2,3"
 * show_email_id = "1"
 * show_user_name = "1"
 * show_name = "1"
 * auto_paly = "1"
 * profile_link = "1"
 * slides_to_scroll = "1"
 * slides_to_show = "10" 
 * dots = "1"
 *  */
class Profilegrid_user_slider_Public {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $Profilegrid_user_slider    The ID of this plugin.
     */
    private $Profilegrid_user_slider;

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
     * @param      string    $Profilegrid_user_slider       The name of the plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($Profilegrid_user_slider, $version) {

        $this->Profilegrid_user_slider = $Profilegrid_user_slider;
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
         * defined in Profilegrid_user_slider_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_user_slider_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_style($this->Profilegrid_user_slider, plugin_dir_url(__FILE__) . 'css/profilegrid-user-slider-public.css', array(), $this->version, 'all');
        wp_enqueue_style('pg_users_slick_css', plugin_dir_url(__FILE__) . 'slick/slick.css', array(), $this->version, 'all');
        wp_enqueue_style('pg_users_slick_theme', plugin_dir_url(__FILE__) . 'slick/slick-theme.css', array(), $this->version, 'all');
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
         * defined in Profilegrid_user_slider_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Profilegrid_user_slider_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_script('jquery');
        wp_enqueue_script('pg_users_slick', plugin_dir_url(__FILE__) . 'slick/slick.js', array('jquery'), $this->version, false);
        wp_enqueue_script($this->Profilegrid_user_slider, plugin_dir_url(__FILE__) . 'js/profilegrid-user-slider-public.js', array(), $this->version, true);
        
    }

    public function pg_users_slider_widget() {
        register_widget('Profilegrid_User_Slider_Widget');
    }

    public function register_shortcodes() {
        add_shortcode('profilegrid_users_slider', array($this, 'profilegrid_users_slider'));
    }

    public function show_users_slider($user_ids_show, $user_name_show, $show_f_and_l_name, $show_email_id, $show_profile_link, $show_auto_play, $slides_to_scrol2, $slides_to_show, $dots, $arg)
    {
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
           
            if($user_ids_show != 0)
            {
                $args =[
                        'include' => $user_ids_show, 
                        'fields'   => [ 'ID', 'user_email', 'display_name', 'user_url' ],
                   ];
                $users = get_users( $args );
            }
            else
            {
                ?><div class='pg-alert-warning pg-alert-info'> <?php
                    _e('Please select users to display here in Dashboard -> ProfileGrid -> Global Settings -> Users Slider.', 'profilegrid-user-slider');
                ?> </div><?php
            }
            
   
        if ($dbhandler->get_global_option_value('pm_enable_user_slider') == 1)
        {
            echo '<div id="pg_user_slider_id">';
            echo '<input type="hidden" id="slider_id_user" value="'.$arg.'">';
            echo '</div>';
            ?><section class="<?php echo $arg; ?> slider pg-user-slider"><?php
            if($user_ids_show != 0)
            {
                foreach ($users as $user) 
                {  
                    $profile_image  = get_avatar($user->ID, '' ,'', false, array('class' => 'alignnone size-full user-profile-img', 'force_display' => true));
                    $user_profile_link = $pmrequests->pm_get_user_profile_url($user->ID);
                    $user_name = $pmrequests->pm_get_display_name($user->ID);
                    ?>  <div class="pg-user-slider-wrap">
                        <div>
                            <?php
                            if($show_profile_link == 1)
                            { ?>
                                <a href='<?php echo esc_url($user_profile_link); ?>' title="<?php echo $user_name; ?>" >
                            <?php
                            }    
                                echo $profile_image ; 
                                if($user_name_show == 1)
                                {
                                ?>
                                    <div class="pg-slider-user-name"><?php echo $user->display_name; ?></div> 
                                <?php
                                } 

                                if($show_f_and_l_name == 1) 
                                {    
                                    $first_name = get_user_meta( $user->ID , 'first_name', true );
                                    $last_name = get_user_meta( $user->ID , 'last_name', true );
                                    ?>
                                    <div class="pg-slider-display-name"><?php  echo $first_name.' '.$last_name; ?></div>
                                <?php
                                }

                                if($show_email_id == 1)
                                { ?>
                                    <div class="pg-slider-user-user-email"><?php echo $user->user_email; ?></div>   
                                <?php
                                }
                            if($show_profile_link == 1)
                            { ?>
                             </a> 
                            <?php
                            } ?>
                        </div>
                        </div>
                    <?php
                }
                ?></section><?php
            }
        }
        else
        {
            ?><div class='pg-alert-warning pg-alert-info'> <?php
                _e('Please enable User Profile Slider from profile grid global section. ', 'profilegrid-user-slider'); 
            ?></div><?php
            
        }
        if($user_ids_show != 0){
        ?>
        <script type="text/javascript">
            jQuery(".<?php echo $arg; ?>").pg_users_slick({
                dots: <?php echo $dots; ?>,
                infinite: true,
                slidesToShow: <?php echo $slides_to_show; ?>,
                slidesToScroll: <?php echo $slides_to_scrol2; ?>,
                autoplay:<?php echo $show_auto_play; ?>,
                lazyLoad:true
            });
        </script>
        <?php 
        }
        
    }        
    
public function profilegrid_users_slider($content) 
{
    ob_start();
        $this->enqueue_scripts();
        $this->enqueue_styles();
        $dbhandler = new PM_DBhandler;
        $pmrequests = new PM_request;
        //print_r($content); 
        if (!empty($content))
            extract($content);
        if (class_exists('Profile_Magic')) 
        {
            if ($dbhandler->get_global_option_value('pm_enable_user_slider') == 1) 
            {
                // Number of users to show in slider.
                if (isset($user_ids_show)) {
                    $show_user_ids = explode(',', $user_ids_show);
                } 
                else 
                {
                    $show_user_ids = maybe_unserialize($dbhandler->get_global_option_value('pm_selected_users', array()));
                }

                // Number of slides to scroll in slider
                if (isset($content['slides_to_scroll'])) {
                    $slide_to_scrol = $content['slides_to_scroll'];
                } 
                else 
                {
                    $slide_to_scrol = maybe_unserialize($dbhandler->get_global_option_value('pm_no_of_users_slide_click', array()))[0];
                }

                // Number of slides to show in slider
                if (isset($content['slides_to_show'])) {
                    $slideto_show = $content['slides_to_show'];
                } 
                else 
                {
                    $slideto_show = maybe_unserialize($dbhandler->get_global_option_value('pm_selected_users_show', array()))[0];
                }


                //display email address
                if (isset($content['show_email_id'])) 
                {
                    if ($content['show_email_id'] == 1) 
                    {
                        $emialid_show = 1;
                    } 
                    else 
                    {
                        $emialid_show = 0;
                    }
                } 
                else 
                {
                    if ($dbhandler->get_global_option_value('pm_user_emailid') == 1) 
                    {
                        $emialid_show = 1;
                    } 
                    else 
                    {
                        $emialid_show = 0;
                    }
                }


                //display username
                if (isset($content['show_user_name'])) 
                {
                    if ($content['show_user_name'] == 1) 
                    {
                        $username_show = 1;
                    } 
                    else 
                    {
                        $username_show = 0;
                    }
                } 
                else 
                {
                    if ($dbhandler->get_global_option_value('pm_user_name') == 1) 
                    {
                        $username_show = 1;
                    } 
                    else 
                    {
                        $username_show = 0;
                    }
                }


                //add profile link
                if (isset($content['profile_link'])) 
                {
                    if ($content['profile_link'] == 1) 
                    {
                        $profile_link_show = 1;
                    } 
                    else 
                    {
                        $profile_link_show = 0;
                    }
                } 
                else 
                {
                    if ($dbhandler->get_global_option_value('pm_user_profile_link') == 1) 
                    {
                        $profile_link_show = 1;
                    } 
                    else 
                    {
                        $profile_link_show = 0;
                    }
                }


                //display first last name
                if (isset($content['show_name'])) 
                {
                    if ($content['show_name'] == 1) 
                    {
                        $display_name = 1;
                    } 
                    else 
                    {
                        $display_name = 0;
                    }
                } 
                else 
                {
                    if ($dbhandler->get_global_option_value('pm_first_last_name') == 1) 
                    {
                        $display_name = 1;
                    } 
                    else 
                    {
                        $display_name = 0;
                    }
                }


                //auto paly of slider
                if (isset($content['auto_play'])) 
                {
                    if ($content['auto_play'] == 1) 
                    {
                        $auto_play = 'true';
                    } 
                    else 
                    {
                        $auto_play = 'false';
                    }
                } 
                else 
                {
                    if ($dbhandler->get_global_option_value('pm_user_slider_auto_play') == 1) 
                    {
                        $auto_play = 'true';
                    } 
                    else 
                    {
                        $auto_play = 'false';
                    }
                }

                //bottom dots of slider
                if (isset($content['dots'])) 
                {
                    if ($content['dots'] == 1) 
                    {
                        $dots = 'true';
                    } 
                    else 
                    {
                        $dots = 'false';
                    }
                } 
                else 
                {
                    if ($dbhandler->get_global_option_value('pm_user_slider_bottom_dots') == 1)
                    {
                        $dots = 'true';
                    }
                    else 
                    {
                        $dots = 'false';
                    }
                }

                static $i = 1;
                $this->show_users_slider($show_user_ids, $username_show, $display_name, $emialid_show, $profile_link_show, $auto_play, $slide_to_scrol, $slideto_show, $dots, 'pg_user_shortcode_' . $i);
                $i++;
            }
           
        }

        $html = ob_get_contents();
        ob_end_clean();
        return $html;
    }

            }
            