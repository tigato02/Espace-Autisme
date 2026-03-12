<?php
/**
 * Elementor oEmbed Widget.
 *
 * Elementor widget that inserts an embbedable content into the page, from any given URL.
 *
 * @since 1.0.0
 */
class Elementor_PG_Widget_ProfileFields extends \Elementor\Widget_Base {

	/**
	 * Get widget name.
	 *
	 * Retrieve oEmbed widget name.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'profilegridelementorprofilefields';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve oEmbed widget title.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Profilegrid Profile Fields', 'profilegrid-elementor-groups-widget' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve oEmbed widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-user-circle-o';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the oEmbed widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'profile-grid' ];
	}

	/**
	 * Register Profilegrid Elementor widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function _register_controls() {
            
                $dbhandler = new PM_DBhandler;
		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Profilegrid Profile Fields', 'profilegrid-elementor-groups-widget' ),
				'tab' 	=> \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

        $args = array('orderby' => 'display_name');
		$wp_user_query = new WP_User_Query($args);
		$users = $wp_user_query->get_results();
		$usersList = array();
        foreach ($users as $user) {
        	$usersList[$user->ID] = $user->display_name; 
        }

		$fields =  $dbhandler->get_all_result('FIELDS');
                $fieldlist = array();
                foreach($fields as $field)
                {
                    $exclude = array( 'file', 'user_avatar', 'heading', 'paragraph', 'confirm_pass', 'user_pass' );
			if (in_array( $field->field_type, $exclude ) ) {
                            continue;
                        }
                    $fieldlist[$field->field_id] = $field->field_name;
                }

		
                
                $this->add_control(
			'pg_elementor_users_widget_list',
			[
				'label' => __( 'Select the Users', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT2,
				'options' => $usersList,
				'multiple' => false,
                    		'description' => esc_html__( 'Leave it blank if you want to show current logged users data.', 'plugin-name' ),

				'default'=>'',
			]
		);
                
                $this->add_control(
			'show_field_icon',
			[
				'label' => esc_html__( 'Show Field Icon', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'profilegrid-elementor-groups-widget' ),
				'label_off' => esc_html__( 'Hide', 'profilegrid-elementor-groups-widget' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);
                
                $this->add_control(
			'show_empty_value',
			[
				'label' => esc_html__( 'Show if value Empty', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'profilegrid-elementor-groups-widget' ),
				'label_off' => esc_html__( 'Hide', 'profilegrid-elementor-groups-widget' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);
                
                 $this->add_control(
			'show_custom_label',
			[
				'label' => esc_html__( 'Show Custom Label', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'profilegrid-elementor-groups-widget' ),
				'label_off' => esc_html__( 'Hide', 'profilegrid-elementor-groups-widget' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

                
                $this->add_control(
			'pg_elementor_users_field_label',
			[
				'label' => __( 'Field Label', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Enter Field Label', 'profilegrid-elementor-groups-widget' ),
                                'condition'    => ['show_custom_label' => 'yes'],
			]
		);
                
                $this->add_control(
			'pg_elementor_user_field',
			[
				'label' => __( 'Select Field', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT2,
				'options' => $fieldlist,
				'multiple' => false,
                    		'description' => esc_html__( 'Leave it blank if you want to show current logged users data.', 'plugin-name' ),
                                'default'=>'',
			]
		);
		
		
		
		
		


		$this->end_controls_section();
                
                $this->start_controls_section(
				'style_section',
				[
					'label' => __( 'Style Card', 'profilegrid-elementor-groups-widget' ),
					'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);
		$this->add_control(
			'pg_elementor_field_alignment',
			[
				'label' => __( 'Alignment', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => __( 'Left', 'profilegrid-elementor-groups-widget' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'profilegrid-elementor-groups-widget' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => __( 'Right', 'profilegrid-elementor-groups-widget' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => 'center',
				'toggle' => true,
			]
		);
                
                $this->add_control(
			'pg_elementor_field_label_alignment',
			[
				'label' => __( 'Label Alignment', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'inline' => [
						'title' => __( 'Left', 'profilegrid-elementor-groups-widget' ),
						'icon' => 'eicon-h-align-left',
					],
					'block' => [
						'title' => __( 'Right', 'profilegrid-elementor-groups-widget' ),
						'icon' => 'eicon-v-align-top',
					]
				],
				'default' => 'left',
				'toggle' => true,
			]
		);
                
		$this->add_control(
			'pg_elementor_field_label_color',
			[
				'label' => __( 'Field Label Color', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default'	=> '#000000',
				'selectors' => [
					'{{WRAPPER}} .pg-elementor-field-label' => 'color: {{VALUE}}',
				],
			]
		);
                
                $this->add_control(
			'pg_elementor_field_value_color',
			[
				'label' => __( 'Field Value Color', 'profilegrid-elementor-groups-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default'	=> '#000000',
				'selectors' => [
					'{{WRAPPER}} .pg-elementor-field-value' => 'color: {{VALUE}}',
				],
			]
		);
		
		$this->end_controls_section();


		
	}

	/**
	 * Render oEmbed widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function render() {
                $path =  plugin_dir_url(__FILE__);
		$settings 				= $this->get_settings_for_display();
		$dbhandler 				= new PM_DBhandler;
		$pmrequests 				= new PM_request;
                $current_user = wp_get_current_user();
		//$limit					= $settings['pg_elementor_user_count'];
		$uid = $settings['pg_elementor_users_widget_list'];
                $label = $settings['pg_elementor_users_field_label'];
                $field_icon = $settings['show_field_icon'];
                $show_empty_value = $settings['show_empty_value'];
                $show_custom_label = $settings['show_custom_label'];
                $field_id = $settings['pg_elementor_user_field'];
                if(!empty($field_id)):
                $field = $dbhandler->get_row('FIELDS',$field_id);
                
                
                $style=array();
		$style['field_alignment'] = $settings['pg_elementor_field_alignment'];
		$style['label_alignment'] = $settings['pg_elementor_field_label_alignment'];
		$style['label_color'] = isset($settings['pg_elementor_field_label_color'])?$settings['pg_elementor_field_label_color']:'';
                $style['value_color'] = isset($settings['pg_elementor_field_value_color'])?$settings['pg_elementor_field_value_color']:'';

                
                if(!isset($uid) || empty($uid))
                {
                    $uid = $current_user->ID;
                }
                //$user_info = get_user_by('ID', $uid);
                echo '<style type="text/css">
		.elementor-element-'.$this->get_id().' .pg-elementor-profile-field-row{text-align:'.$style['field_alignment'].';}
		.elementor-element-'.$this->get_id().' .pg-elementor-profile-field-row .pg-elementor-field-label,.elementor-element-'.$this->get_id().' .pg-elementor-profile-field-row .pg-elementor-field-value {display:'.$style['label_alignment'].';}
                .elementor-element-'.$this->get_id().' .pg-elementor-profile-field-row .pg-elementor-field-label{color:'.$style['label_color'].';}
		.elementor-element-'.$this->get_id().' .pg-elementor-profile-field-row .pg-elementor-field-value{color:'.$style['value_color'].';}
				
                </style>';
                
                $this->profile_field_value($uid, $field,$field_icon,$show_empty_value,$show_custom_label,$label,$style);
                endif;
	}
        
        public function profile_field_value($id,$field,$field_icon,$show_empty_value,$show_custom_label,$label,$style)
        {
            $pmrequests = new PM_request;
            $field_value = $pmrequests->profile_magic_get_user_field_value( $id, $field->field_key, $field->field_type );
					$field_value = maybe_unserialize( $field_value );
					$value       = '';

					if ( is_array( $field_value ) ) :
						if ( $field->field_type == 'address' ) {
							$options = maybe_unserialize( $field->field_options );
							foreach ( $field_value as $key => $fv ) {
								if ( ! isset( $options[ $key ] ) ) {
									unset( $field_value[ $key ] );
								}
							}
						}
						if ( $field->field_type == 'checkbox' ) {
							foreach ( $field_value as $key => $fv ) {
								if ( $fv == 'chl_other' ) {
									unset( $field_value[ $key ] );
								}
							}
						}

						foreach ( $field_value as $val ) {
							if ( $val != '' ) {
								$value .= '<div class="rm-field-multiple-value">' . $val . '</div>';
							}
						}
				else :
						$value = $field_value;
				endif;
				?>

					<?php if ( $value != '' || $show_empty_value=='yes' ) : ?>
		<div class="pg-elementor-profile-field-row">
                    <div class="pg-elementor-field-label">
			<div class="pg-elementor-field-icon">
						<?php
						if ( isset( $field ) && $field->field_icon != 0 && $field_icon=='yes'  ) :
							echo wp_get_attachment_image( $field->field_icon, array( 16, 16 ), true, false );
			   endif;
						?>
			</div>
						<?php
                                                if($show_custom_label=='yes'):
                                                     echo esc_html( $label );
                                                 else:
                                                     echo esc_html( $field->field_name );
                                                endif;
                                                ?></div>
		  <div class="pg-elementor-field-value"><?php echo wp_kses_post( $value ); ?></div>
		</div>
						<?php
				endif;
        }

}