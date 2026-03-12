<?php /**
 * Elementor oEmbed Widget.
 *
 * Elementor widget that inserts an embbedable content into the page, from any given URL.
 *
 * @since 1.0.0
 */
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
class Elementor_PG_Widget extends \Elementor\Widget_Base 
{
        public static $pluginname = 'profilegrid-elementor-login-logout-widget';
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
        
        public function __construct($data = [], $args = null) {
		parent::__construct($data, $args);
		wp_register_style( 'style-handle', plugin_dir_url(__FILE__) . '../../public/css/profilegrid-elementor-login-logout-widget-public.css');
              //  wp_register_script( 'style-admin-js', plugin_dir_url(__FILE__) . '../../admin/js/profilegrid-elementor-login-logout-widget-admin.js');
		//wp_enqueue_script( 'style-admin-js' );
	}

	public function get_style_depends() {
		return [ 'style-handle' ];
	}

	public function get_name() {
		return 'profilegridelementorlogin';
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
		return __( 'User Login - ProfileGrid', 'plugin-name' );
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
		return 'eicon-lock-user';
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
		return [ 'general' ];
	}
        
        
        
        public static function get_button_sizes() {
		return [
			'xs' => __( 'Extra Small', self::$pluginname ),
			'sm' => __( 'Small', self::$pluginname ),
			'md' => __( 'Medium', self::$pluginname ),
			'lg' => __( 'Large', self::$pluginname ),
			'xl' => __( 'Extra Large', self::$pluginname ),
		];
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
           
		$this->start_controls_section(
			'fields_section',
			[
				'label' => __( 'Fields', self::$pluginname  ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
                
              $this->add_control(
			'fields',
			['label' => __( 'Fields Label', self::$pluginname  ),
				'type' => \Elementor\Controls_Manager::SELECT,
                                'class' => 'pg_elementor_class',
                              'options' => [
					'default' =>__( 'Default', self::$pluginname ),
					'custom' =>__( 'Custom', self::$pluginname),
					],
                                  'default' => 'default',
                            ]);
              
             
              
                $this->add_control(
			'usernamelabel',
			['label' => __( 'User Name Label', self::$pluginname  ),
				'type' => \Elementor\Controls_Manager::TEXT,
                                'class' => 'pg_elementor_class',
                                 'default' => __( 'Username/Email', self::$pluginname ),
                            'condition'   	=> [ 'fields'  => 'custom'],
				'placeholder' => __( 'Username or Email Address', self::$pluginname )
                            ]);
                $this->add_control(
			'username',
			['label' => __( 'User Name Placeholder', self::$pluginname  ),
				'type' => \Elementor\Controls_Manager::TEXT,
                                'class' => 'pg_elementor_class',
                                 'default' => __( '', self::$pluginname ),
                             'condition'   	=> [ 'fields'  => 'custom'],
				'placeholder' => __( 'Username or Email Address', self::$pluginname )
                            ]);

		 $this->add_control(
			'passwordlabel',
			['label' => __( 'Password Label', self::$pluginname  ),
				'type' => \Elementor\Controls_Manager::TEXT,
                                'class' => 'pg_elementor_class',
                               'default' => __( '', self::$pluginname ),
                             'condition'   	=> [ 'fields'  => 'custom'],
				'placeholder' => __( 'PassWord', self::$pluginname )
                            ]);
                 
                 $this->add_control(
			'password',
			['label' => __( 'Password Placehoder', self::$pluginname  ),
				'type' => \Elementor\Controls_Manager::TEXT,
                                'class' => 'pg_elementor_class',
                               'default' => __( '', self::$pluginname ),
                             'condition'   	=> [ 'fields'  => 'custom'],
				'placeholder' => __( 'PassWord', self::$pluginname )
                            ]);
               
  /* $this->add_control(
			'field_text_size',
			[
				'label' => __( 'Input Size', self::$pluginname  ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default' => __( 'Default', self::$pluginname ),
					'small' => __( 'Small', self::$pluginname ),
					'medium' => __( 'Medium', self::$pluginname ),
					'large' => __( 'Large', self::$pluginname ),
					'xl' => __( 'XL', self::$pluginname ),
					'xxl' => __( 'XXL', self::$pluginname ),
				],
                            
			]
		);
   */
		$this->end_controls_section();
                
                
                $this->start_controls_section(
			'button_section',
			[
				'label' => __( 'Button', self::$pluginname  ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
                
             $this->add_control(
			'buttonlabel',
			['label' => __( 'Text', self::$pluginname  ),
				'type' => \Elementor\Controls_Manager::TEXT,
                                 'default' => __( 'Login', self::$pluginname ),
				'placeholder' => __( 'Login', self::$pluginname )
                            ]);
             
             $this->add_control(
			'btn_size',
			[
				'label' => __( 'Size', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'sm',
				'options' => self::get_button_sizes(),
				
			]
		);
             
            
             
             $this->end_controls_section();
             
              $this->start_controls_section(
			'additional_information',
			[
				'label' => __( 'Additional Settings', self::$pluginname  ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
                
              $this->add_control(
			'display_forgot_password',
			[
				'label'        => __( 'Display Forgot Password Link', self::$pluginname  ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => __( 'Yes', self::$pluginname  ),
				'label_off'    => __( 'No', self::$pluginname  ),
				'return_value' => 'yes',
			]
		);
              $this->add_control(
			'forgotpwdlabel',
			['label' => __( 'Text', self::$pluginname  ),
				'type' => \Elementor\Controls_Manager::TEXT,
                                'class' => 'pg_elementor_class',
                               'default' => __( 'Forgot Password', self::$pluginname ),
				'placeholder' => __( 'Forgot Password', self::$pluginname ),
                            'condition'   	=> [
					'display_forgot_password'  => 'yes'
				],
                            ]);
              
               $this->add_control(
			'display_register',
			[
				'label'        => __( 'Display Registration Link', self::$pluginname  ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => __( 'Yes', self::$pluginname  ),
				'label_off'    => __( 'No', self::$pluginname  ),
				'return_value' => 'yes',
			]
		);
              $this->add_control(
			'registerlabel',
			['label' => __( 'Text', self::$pluginname  ),
				'type' => \Elementor\Controls_Manager::TEXT,
                                 'default' => __( 'Registration', self::$pluginname ),
				'placeholder' => __( 'Registration', self::$pluginname ),
                            'condition'   	=> [
					'display_register'  => 'yes'
				],
                            ]);
                 $this->add_control(
			'redirect_after_login',
			[
				'label'        => __( 'Redirect After Login', self::$pluginname  ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => __( 'Yes', self::$pluginname  ),
				'label_off'    => __( 'No', self::$pluginname  ),
				'return_value' => 'yes',
			]
		);
            
                   $this->add_control(
			'redirect_url',
			['label' => __( 'Redirect URL', self::$pluginname  ),
				'type' => \Elementor\Controls_Manager::SELECT,
                                'options' => [
					'default' =>__( 'Default', self::$pluginname ),
					'custom' =>__( 'Custom', self::$pluginname),
					],
                              'condition'   	=> [ 'redirect_after_login'  => 'yes'],
                                  'default' => 'default',
                            ]);
              
             $this->add_control(
			'redirect_link',
			['label' => __( 'Text', self::$pluginname  ),
				'type' => \Elementor\Controls_Manager::TEXT,
                                 'default' => __( '#', self::$pluginname ),
				'placeholder' => __( 'https://yoursite.com/', self::$pluginname ),
                            'condition'   	=> [
					'redirect_url'  => 'custom'
				],
                            ]);
              
             /*   $this->add_control(
			'pg_redirect_link',
			[
				'label' => __( 'Link',  self::$pluginname  ),
                            'type' => \Elementor\Controls_Manager::URL,
                           'dynamic' => [
					'active' => false,
				],
                             'options' => ['is_external'],
                             'condition'   	=> [ 'redirect_url'  => 'custom'],
				'placeholder' => __( 'https://your-link.com',  self::$pluginname  ),
                            'show_external' => false,
				'default' => [
					'url' => '#',
                              ],
			]
		);
                */
                
                
                
                 $this->add_responsive_control(
			'widget_align',
			[
				'label' => __( 'Alignment', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left'    => [
						'title' => __( 'Left', self::$pluginname ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', self::$pluginname ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => __( 'Right', self::$pluginname ),
						'icon' => 'eicon-text-align-right',
					],
					'justify' => [
						'title' => __( 'Justified', self::$pluginname ),
						'icon' => 'eicon-text-align-justify',
					],
				],
				'prefix_class' => 'elementor%s-align-',
				'default' => '',
			]
		);
             $this->end_controls_section();
             
              $this->start_controls_section(
			'additional_information_after_login',
			[
				'label' => __( 'Additional Settings After Login', self::$pluginname  ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
             
            $this->add_control(
			'display_details_after_login',
			[
				'label'        => __( 'Display Details After Login', self::$pluginname  ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => __( 'Yes', self::$pluginname  ),
				'label_off'    => __( 'No', self::$pluginname  ),
				'return_value' => 'yes',
			]
		);  
              $this->add_control(
			'display_profile_pic',
			[
				'label'        => __( 'Display Profile Picture', self::$pluginname  ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => __( 'Yes', self::$pluginname  ),
				'label_off'    => __( 'No', self::$pluginname  ),
				'return_value' => 'yes',
                                'condition'   	=> [ 'display_details_after_login'  => 'yes'],
			]
		);
              
              $this->add_control(
			'enable_profile_link',
			[
				'label'        => __( 'Enable Profile Link', self::$pluginname  ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => __( 'Yes', self::$pluginname  ),
				'label_off'    => __( 'No', self::$pluginname  ),
				'return_value' => 'yes',
                                'condition'   	=> [ 'display_details_after_login'  => 'yes'],
			]
		);
                 
              $this->add_control(
			'display_group_name',
			[
				'label'        => __( 'Display Group Name', self::$pluginname  ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => __( 'Yes', self::$pluginname  ),
				'label_off'    => __( 'No', self::$pluginname  ),
				'return_value' => 'yes',
                                 'condition'   	=> [ 'display_details_after_login'  => 'yes'],
			]
		);
                 
              $this->add_control(
			'display_group_pic',
			[
				'label'        => __( 'Display Group Pictures', self::$pluginname  ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => __( 'Yes', self::$pluginname  ),
				'label_off'    => __( 'No', self::$pluginname  ),
				'return_value' => 'yes',
                                'condition'   	=> [ 'display_details_after_login'  => 'yes'],
			]
		);
              
               $this->add_control(
			'display_logout_link',
			[
				'label'        => __( 'Display Logout Link', self::$pluginname  ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => __( 'Yes', self::$pluginname  ),
				'label_off'    => __( 'No', self::$pluginname  ),
				'return_value' => 'yes',
                                'condition'   	=> [ 'display_details_after_login'  => 'yes'],
			]
		);
               $this->end_controls_section();
               
               
             $this->start_controls_section(
			'form_section_style',
			[
				'label' => __( 'Form', self::$pluginname ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
             
             $this->add_responsive_control(
			'rows_gap',
			[
				'label' => __( 'Rows Gap', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'default' => [
					'size' => 10   ,                                                                                                                                                                                                                            0,
				],
				'size_units' => [ 'px', 'vh', 'em' ],
				'range' => [
					'px' => [
						'min' => 10,
						'max' => 600,
					],
					'em' => [
						'min' => 0.1,
						'max' => 20,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .elementor-field-group' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
             
              $this->add_control(
			'links_text_color',
			[
				'label' => __( 'Link Color', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{widget_wrapper}} .pg-elementor-links a' => 'color: {{VALUE}};',
				],
			]
		);
              
               $this->add_control(
			'links_hover_text_color',
			[
				'label' => __( 'Links Hover Color', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{widget_wrapper}} .pg-elementor-links a:hover' => 'color: {{VALUE}};',
				],
			]
		);
               
             $this->end_controls_section();
             
             $this->start_controls_section(
			'form_fields_section_style',
			[
				'label' => __( 'Form Fields', self::$pluginname ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
             
             $this->add_control(
			'labels_text_color',
			[
				'label' => __( 'Labels Text Color', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{wrapper}} label' => 'color: {{VALUE}};',
				],
			]
		);
               $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'labeltypography',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{wrapper}} label',
			]
		);
             $this->add_control(
			'input_text_color',
			[
				'label' => __( 'Input Text', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'#elementor-login-email,#elementor-login-password' => 'color: {{VALUE}};',
				],
			]
		);
             
             
             $this->add_responsive_control(
			'input_text_size',
			[
				'label' => __( 'Input text Size', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'default' => [
					'size' => 12   ,                                                                                                                                                                                                                            0,
				],
				'size_units' => [ 'px', 'vh', 'em' ],
				'range' => [
					'px' => [
						'min' => 10,
						'max' => 600,
					],
					'em' => [
						'min' => 0.1,
						'max' => 20,
					],
				],
				'selectors' => [
					'{{WRAPPER}} input' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
             
            $this->end_controls_section();
         
         
             $this->start_controls_section(
			'button_section_style',
			[
				'label' => __( 'Button', self::$pluginname ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
             
                          
              $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'typography',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector' => '{{btnwrapper}} .elementor-button',
			]
		);
             
             $this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'text_shadow',
				'selector' => '{{btnwrapper}} .elementor-button',
			]
		);
             
             $this->start_controls_tabs( 'tabs_button_style' );

		$this->start_controls_tab(
			'tab_button_normal',
			[
				'label' => __( 'Normal', self::$pluginname ),
			]
		);
             
             $this->add_control(
			'button_text_color',
			[
				'label' => __( 'Text Color', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{btnwrapper}} .elementor-button' => 'color: {{VALUE}};',
				],
			]
		);
             
            
             $this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'background',
				'label' => __( 'Background', self::$pluginname ),
				'types' => [ 'classic', 'gradient' ],
				'exclude' => [ 'image' ],
				'selector' => '{{btnwrapper}} .elementor-button',
				'fields_options' => [
					'background' => [
						'default' => 'classic',
					],
					'color' => [
							'default' => '#61CE70',
					],
				],
			]
		);
             
            $this->end_controls_tab();
            $this->start_controls_tab(
			'tab_button_hover',
			[
				'label' => __( 'Hover', self::$pluginname ),
			]
		);

		$this->add_control(
			'hover_color',
			[
				'label' => __( 'Text Color', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{btnwrapper}} .elementor-button:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'button_background_hover',
				'label' => __( 'Background', self::$pluginname ),
				'types' => [ 'classic', 'gradient' ],
				'exclude' => [ 'image' ],
				'selector' => '{{btnwrapper}} .elementor-button:hover',
				'fields_options' => [
					'background' => [
						'default' => 'classic',
					],
				],
			]
		);

		$this->add_control(
			'button_hover_border_color',
			[
				'label' => __( 'Border Color', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'condition' => [
					'border_border!' => '',
				],
				'selectors' => [
					'{{btnwrapper}} .elementor-button:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'hover_animation',
			[
				'label' => __( 'Hover Animation', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::HOVER_ANIMATION,
			]
		);

		$this->end_controls_tab();
             $this->end_controls_tabs();
             
             
             $this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'border',
				'selector' => '{{btnwrapper}} .elementor-button',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'border_radius',
			[
				'label' => __( 'Border Radius', self::$pluginname ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{btnwrapper}} .elementor-button.pg-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'button_box_shadow',
				'selector' => '{{btnwrapper}} .elementor-button',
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
	protected function render() 
        {
              $dbhandler = new PM_DBhandler;
              $pmrequests = new PM_request; 
              $settings = $this->get_settings_for_display();
               $login_err = "";
              $post = isset($_POST) ? $_POST: array();  
         if(isset($_POST['pm_elementor_login_form_submit']))
        {
            if($pmrequests->profile_magic_show_captcha('pm_enable_recaptcha_in_login'))
            {
                    $response = isset( $_POST['g-recaptcha-response'] ) ? esc_attr( $_POST['g-recaptcha-response'] ) : '';
                    $remote_ip = $_SERVER["REMOTE_ADDR"];
                    $check_captcha = $pmrequests->profile_magic_captcha_verification($response,$remote_ip);
            }
            else
            {
                    $check_captcha=true;
            }
	if($check_captcha==true)
	{
		 $username = $post['elementor-login-email'];
                $password = $post['elementor-login-password'];
		$secure_cookie = is_ssl();
    
		if (filter_var($username, FILTER_VALIDATE_EMAIL)) 
		{ //Invalid Email
			$user = get_user_by('email', $username);
		} 
		else 
		{
			$user = get_user_by('login', $username);
		}
    
		if ($user) 
		{
			if(wp_check_password( $password, $user->data->user_pass, $user->ID))
			{
				$creds = array('user_login' => $user->data->user_login, 'user_password' => $password);
				$user = wp_signon( $creds, $secure_cookie );
                                $pm_redirect_after_login = $dbhandler->get_global_option_value('pm_redirect_after_login','0');
			    if($settings['redirect_after_login']=="yes" && $settings['redirect_url']=="default")
				{
                                    if (isset($pm_redirect_after_login)):
				    $url = get_permalink($pm_redirect_after_login);	
                                    else:
                                     $url = home_url('wp-admin');
                                    endif;
                                    wp_redirect( esc_url_raw($url) );exit;
				}
				else if ($settings['redirect_after_login']=="yes" && $settings['redirect_url']=="custom")
				{
				   //  $url = $settings['pg_redirect_link']['url'];
                                   if ($settings['redirect_link']==''):
                                        $url="#";
                                    else :
                                        $url=$settings['redirect_link'];
                                   endif;
                                   
                                             //get_permalink($pm_redirect_after_login);	
                                     wp_redirect( esc_url_raw($url) );exit;
				}
			}
			else
			{
			$login_err = 	"You entered incorrect password. Please try again.";
                        }
		}
		else
		{
		 $login_err = "We don't have any users with that email address. Maybe you used a different one when signing up?";
                }
	}
	else
	{
	  $pm_error .= '<p class="pm_error">'.__( 'Captcha Failed','profilegrid-user-profiles-groups-and-communities' ).'</p>';	
	}
       }  
        ob_start();?>

        <div  <?php echo $this->get_render_attribute_string( 'widget_wrapper' ); ?> >
            <?php 
            if ( !is_user_logged_in() || is_admin()) 
           {
              
                $forget_password_url = $pmrequests->profile_magic_get_frontend_url('pm_forget_password_page',site_url('/wp-login.php?action=lostpassword'));
                $registration_url  = $pmrequests->profile_magic_get_frontend_url('pm_registration_page','');
                $register_link =  $dbhandler->get_global_option_value('pm_show_register_link','0');
                if ($settings['redirect_after_login']=="yes")
                {
                    $pm_redirect_after_login = $dbhandler->get_global_option_value('pm_redirect_after_login','0');
                    if($pm_redirect_after_login==0)
                    {
                      $url = home_url('wp-admin');
                    }
                    else
                    {
                      $url = get_permalink($pm_redirect_after_login);	
                    }
                }
                else
                {
                    $url = "0" ;
                }
                
                $this->add_render_attribute(
		'widget_wrapper',
		[
			'id' => 'custom-widget-outer',
			'class' => 'custom-widget-outer-class',
			
		]
	);
                
                $this->add_render_attribute(
		'wrapper',
		[
		
		    'class' => 'pg-custom-widget-wrapper-class',
                			
		]
	);
                $this->add_render_attribute(
		'text_input',
		[
			//'id' => 'custom-widget-id',
			'class' => 'elementor-field ',
			
		]
	);
               //  if ( ! empty( $settings['field_text_size'] ) ) {
		//	$this->add_render_attribute( 'text_input', 'class', 'pg-elementor-input-size-' . $settings['field_text_size'] );
		//}
                
                $this->add_render_attribute(
		'text_input',
		[
		'class' => 'elementor-field-textual ',
		]
	);
               
                 $this->add_render_attribute(
                'btnwrapper',
                [
                'id' => 'login-widget-btnwrapper-id',
                'class' => 'elementor-field-group e-field-submit elementor-field-type-submit',
                ]
                );
       
          $this->add_render_attribute( 'button', 'class', 'elementor-button' );
            $this->add_render_attribute( 'button', 'class', 'pg-btn' );
          if ( ! empty( $settings['btn_size'] ) ) {
			$this->add_render_attribute( 'button', 'class', 'elementor-size-' . $settings['btn_size'] );
		}      
          if ( $settings['hover_animation'] ) {
			$this->add_render_attribute( 'button', 'class', 'elementor-animation-' . $settings['hover_animation'] );
		} 
                
           
                
                
       ?>     
             
        <form class="elementor-form-fields-wrapper" method="post" action="" id="pm_elementor_login_form" name="pm_elementor_login_form">
    	  <input type="hidden" name="redirect_url" id="redirect_url" value="<?php echo $url ; ?>">
		<div <?php echo $this->get_render_attribute_string( 'wrapper' ); ?>>
                <div class="elementor-field-group e-field-email elementor-column">
                    <label class="elementor-field-label" for="login-email">
                       <?php echo ( $settings['fields']=='custom' ) ? $settings['usernamelabel'] : 'Username/Email'; ?>
                    </label>
                    <input <?php echo $this->get_render_attribute_string( 'text_input' ); ?> id="elementor-login-email" type="text" name="elementor-login-email" required placeholder="<?php echo ( $settings['fields']=='custom' ) ? $settings['username'] : 'Username or Email Address'; ?>">
		</div>
                 <div class="elementor-field-group e-field-password elementor-column">
                    <label class="elementor-field-label" for="login-password">
                       <?php echo ( $settings['fields']=='custom' ) ? $settings['passwordlabel'] : 'Password'; ?>
                    </label>
                    <input <?php echo $this->get_render_attribute_string( 'text_input' ); ?> id="elementor-login-password" type="password" name="elementor-login-password" required placeholder="<?php echo ( $settings['fields']=='custom' ) ? $settings['password'] : 'Password'; ?>">
		</div>
                 <div  <?php echo $this->get_render_attribute_string( 'btnwrapper' ); ?> >
                  <button <?php echo $this->get_render_attribute_string( 'button' ); ?> type="submit" value=" <?php echo ( $settings['buttonlabel']=='' ) ? 'Log In': $settings['buttonlabel']; ?>" name="pm_elementor_login_form_submit">
                      <?php echo ( $settings['buttonlabel']=='' ) ? 'Log In': $settings['buttonlabel']; ?></button>
                    
               </div>   
               
                </div>
                </form>
<?php 
if ($settings['display_forgot_password']=="yes")
{
  ?>
<div class="pg-elementor-links"><a href="<?php echo $forget_password_url; ?>"><?php echo ( $settings['forgotpwdlabel']=='' ) ? 'Forgot Password': $settings['forgotpwdlabel']; ?></a></div>
<?php
}
if ($settings['display_register']=="yes")
{
  ?>
<div class="pg-elementor-links"><a href="<?php echo $registration_url; ?>"><?php echo ( $settings['registerlabel']=='' ) ? 'Forgot Password': $settings['registerlabel']; ?></a></div>
<?php
}
            ?>
                
                <div id="elementor-login-error"><?php _e($login_err,'profilegrid-elementor-login-logout-widget');?></div>
               

               <?php $html = ob_get_contents();
               ob_end_clean();
               echo $html ;
            }
            
            
     else
      {
         ob_start();
         $current_user = wp_get_current_user();
    $uid = $current_user->ID;
    $user_info = get_userdata($current_user->ID);
    $gids = maybe_unserialize($pmrequests->profile_magic_get_user_field_value($uid,'pm_group'));
    $gid = $pmrequests->pg_filter_users_group_ids($gids);
    $group_page_link = $pmrequests->profile_magic_get_frontend_url('pm_group_page','');
    $profile_url = $pmrequests->profile_magic_get_frontend_url('pm_user_profile_page','');
    if(!empty($gid))
    {
        $group_page_link = $pmrequests->profile_magic_get_frontend_url('pm_group_page','',$gid[0]);
        $primary_gid = $pmrequests->pg_get_primary_group_id($gid);
        $group_page_link = add_query_arg( 'gid',$gid[0],$group_page_link );
        $groupinfo = $dbhandler->get_row('GROUPS',$gid[0]);
        $group_leader = maybe_unserialize($groupinfo->group_leaders);
    }
    else
    {
        $gid='';
        $primary_gid = '';
    }
          $login_page_url_widget = wp_logout_url();
      ?>

<div class="pg-user-content pm-border pm-radius5">
<div class="pg-elementor-login-wrap pm-bg pm-pad10">
	 <div class="pg-elementor-login-left">
         <?php if ($settings['display_profile_pic']=="yes"):?>
        <div id="pm-show-profile-image" class="pm-profile-image pm-difl pm-pad10"> 
			<?php echo get_avatar($user_info->user_email,50,'',false,array('class'=>'pm-user','force_display'=>true));?>
        
        </div>
         <?php endif;?>
 

     <div class="pg-loggedin-user-info">
          <div class="pm-profile-title">
          
              <?php if ($settings['enable_profile_link']=="yes"):
                 ?>
              <!--<div class="pm-user-name">-->
              <?php
                  //  echo $pmrequests->pm_get_display_name($uid,true);
                  //  else :
              ?>
                      <div class="pg-elementor-links pm-user-name">
              <a href="<?php echo $profile_url; ?>"><?php echo $pmrequests->pm_get_display_name($uid,true); ?></a>    
             <?php
                    endif; 
             ?>
         </div>
           <?php if(!empty($gid) && $settings['display_group_name']=="yes"):?>
          <div class="pg-elementor-links pm-user-group-name">
              <a href='<?php echo esc_url($group_page_link ); ?>'>
                  <i class="fa fa-users" aria-hidden="true"></i>
                  <?php echo $groupinfo->group_name;?>
              </a>
               <?php $total_assign_group = count(array_unique($gid));if(!empty($gid) && is_array($gid) && $total_assign_group >1):?>
              <?php if($total_assign_group>2){ $group_count_String = __('more groups','profilegrid-user-profiles-groups-and-communities');}else{$group_count_String = __('more group','profilegrid-user-profiles-groups-and-communities');} ?>
              <div class="pg-more-groups"><a class="pg-elementor-links" onclick="pg_open_group_tab()">+<?php echo count(array_unique($gid))-1 .' '.$group_count_String; ?> </a></div>
               <?php endif;?>
               <a></a> 
               
          </div>
          <?php endif;?>
           <?php do_action('profile_magic_show_additional_header_info',$uid);?>
        </div>
         
     </div>

     </div>   

	 <div class="pg-elementor-login-right">
    
              
        <?php if(!empty($gid) && $settings['display_group_pic']=="yes"):?>
            <div id="pg-group-badge">
                <div id="pg-group-badge-dock">
                 <?php $pmrequests->pg_get_user_groups_badge_slider($uid);?>
                </div>
            </div> 
        <?php endif;?>    
              

		</div>
</div>
     <?php
     if ($settings['display_logout_link']=="yes"):
          $login_page_url_widget =  wp_logout_url( $pmrequests->profile_magic_get_frontend_url('pm_user_login_page',''));
       ?>
     <div class="pg-elementor-links pm-pad10"><a href="<?php echo $login_page_url_widget; ?>">Logout</a></div>
     
     <?php endif;
       
       ?>
     
 </div>
      
     <?php  $html = ob_get_contents();
               ob_end_clean();
              echo $html ;
       }
       ?>
                 </div>
<?php

           }     

}