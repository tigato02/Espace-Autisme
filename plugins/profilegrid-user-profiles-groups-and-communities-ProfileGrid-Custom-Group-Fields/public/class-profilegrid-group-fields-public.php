<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Profilegrid_Group_Fields
 * @subpackage Profilegrid_Group_Fields/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Profilegrid_Group_Fields
 * @subpackage Profilegrid_Group_Fields/public
 * @author     Your Name <email@example.com>
 */
class Profilegrid_Group_Fields_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $profilegrid_group_fields    The ID of this plugin.
	 */
	private $profilegrid_group_fields;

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
	 * @param      string    $profilegrid_group_fields       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $profilegrid_group_fields, $version ) {

		$this->profilegrid_group_fields = $profilegrid_group_fields;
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
		 * defined in Profilegrid_Group_Fields_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Group_Fields_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->profilegrid_group_fields, plugin_dir_url( __FILE__ ) . 'css/profilegrid-group-fields-public.css', array(), $this->version, 'all' );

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
		 * defined in Profilegrid_Group_Fields_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Profilegrid_Group_Fields_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
                wp_enqueue_script( $this->profilegrid_group_fields, plugin_dir_url( __FILE__ ) . 'js/profilegrid-group-fields-public.js', array( 'jquery' ), $this->version, false );
             
	}
        
        public function profile_magic_show_group_fields_option($group_options)
        {
            $this->enqueue_scripts();
            $this->enqueue_styles();
            $dbhandler = new PM_DBhandler;
            if($dbhandler->get_global_option_value('pm_enable_group_fields','0')==1):
                if(isset($group_options['group_fields_option']) && $group_options['group_fields_option']==1){
             if(!empty($group_options) && !empty($group_options['group_option_label']) && !empty($group_options['group_option_value']))
		{
                // print_r($group_options['group_option_label']); print_r($group_options['group_option_value']);
                  foreach($group_options['group_option_label'] as $label_key=>$label_value)
                       {
                      foreach($group_options['group_option_value'] as $value_key=>$value)
                              {
                                if($label_value=='chl_field' && $value=='chl_group') continue;
                                
                               
                                if($value_key==$label_key && $label_value!='' && $value!='' )
                                    {
                     
                                 ?>
                
                <div id="pm-add-group-fields">
                    <div class="pm-card-row pm-dbfl">
                        <div class="pm-card-label pm-difl"> <?php if(!empty($label_value)) echo esc_attr($label_value); ?> </div>
                        <div class="pm-card-value pm-difl">
                            
                                             <?php //if(!empty($optionvalue)) echo '<li>'.esc_attr($optionvalue).'</li>'; ?>
                                            <?php if(!empty($value)) echo wp_kses_post($value);?>
                                     
                        </div>
                    </div>
                </div>
                <?php
                    }
                              
                  }//end foreach 'group_option_value'
		}//end foreach 'group_option_label'
               }
               
           
        }
         endif;
       }
        
        
}
?>
