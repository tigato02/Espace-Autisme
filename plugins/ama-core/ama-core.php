<?php
/**
 * Plugin Name: Ama Core
 * Plugin URI: https://themeforest.net/user/spider-themes/portfolio
 * Description: This plugin adds the core features to the Ama WordPress theme. You must have to install this plugin to get all the features included with the Ama theme.
 * Version: 1.7.1
 * Requires at least: 5.0
 * Tested up to: 6.9
 * Requires PHP: 8.0
 * Author: Spider Themes
 * Author URI: https://themeforest.net/user/spider-themes/portfolio
 * Text domain: ama-core
 */
if (!defined('ABSPATH')) {
	die('-1');
}

// Ama Core Directories
define('W_IMAGES', plugins_url('widgets/images/', __FILE__));
define('AMA_PATH', plugin_dir_path(__FILE__));
define('AMA_URL', plugin_dir_url(__FILE__));

// Make sure the same class is not loaded twice in free/premium versions.
if (!class_exists('Ama_core')) {
	/**
	 * Main Ama Core Class
	 *
	 * The main class that initiates and runs the Ama Core plugin.
	 */
	class Ama_core
	{
		/**
		 * Ama Core Version
		 *
		 * Holds the version of the plugin.
		 *
		 * @var string The plugin version.
		 */
		const VERSION = '1.7.1';

		/**
		 * Minimum Elementor Version
		 *
		 * Holds the minimum Elementor version required to run the plugin.
		 *
		 * @var string Minimum Elementor version required to run the plugin.
		 */
		const MINIMUM_ELEMENTOR_VERSION = '3.5.3';
		/**
		 * Minimum PHP Version
		 *
		 * Holds the minimum PHP version required to run the plugin.
		 *
		 * @var string Minimum PHP version required to run the plugin.
		 */
		const MINIMUM_PHP_VERSION = '7.4';
		/**
		 * Plugin's directory paths
		 *
		 * @since 1.0
		 */
		const CSS = null;
		const JS = null;
		const IMG = null;
		const VEND = null;

		/**
		 * Instance
		 *
		 * Holds a single instance of the `Ama_Core` class.
		 *
		 * @access private
		 * @static
		 *
		 * @var Ama_Core A single instance of the class.
		 */
		private static $_instance = null;

		/**
		 * Instance
		 *
		 * Ensures only one instance of the class is loaded or can be loaded.
		 *
		 * @access public
		 * @static
		 *
		 * @return Ama_Core An instance of the class.
		 */
		public static function instance()
		{
			if (is_null(self::$_instance)) {
				self::$_instance = new self();
			}

			return self::$_instance;
		}

		/**
		 * Clone
		 *
		 * Disable class cloning.
		 *
		 * @access protected
		 *
		 * @return void
		 */
		public function __clone()
		{
			// Cloning instances of the class is forbidden.
			_doing_it_wrong(__FUNCTION__, esc_html__('Cheatin&#8217; huh?', 'ama-core'), '1.7.0');
		}

		/**
		 * Wakeup
		 *
		 * Disable unserializing the class.
		 *
		 * @access protected
		 *
		 * @return void
		 */
		public function __wakeup()
		{
			// Unserializing instances of the class is forbidden.
			_doing_it_wrong(__FUNCTION__, esc_html__('Cheatin&#8217; huh?', 'ama-core'), '1.7.0');
		}

		/**
		 * Constructor
		 *
		 * Initialize the Ama Core plugins.
		 *
		 * @access public
		 */
		public function __construct()
		{
			$this->init_hooks();
			$this->core_includes();
			do_action('ama_core_loaded');
		}

		/**
		 * Include Files
		 *
		 * Load core files required to run the plugin.
		 *
		 * @access public
		 */
		public function core_includes()
		{

			// Extra functions.
			require_once __DIR__ . '/inc/extra.php';

			// Custom post-types.
			require_once __DIR__ . '/post-type/faq.pt.php';
			require_once __DIR__ . '/post-type/video.pt.php';
			require_once __DIR__ . '/post-type/none.pt.php';


			// Elementor custom section
			require_once __DIR__ . '/inc/elementor-advance/Dark_Mode.php';

			/**
			 * Register widget area.
			 *
			 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
			 */
			require_once __DIR__ . '/wp-widgets/widgets.php';

			// Elementor custom field icons
			require_once __DIR__ . '/inc/icons.php';

			// RGBA color picker
			require plugin_dir_path(__FILE__) . '/inc/acf-rgba/acf-rgba-color-picker.php';
		}

		/**
		 * Init Hooks
		 *
		 * Hook into actions and filters.
		 *
		 * @access private
		 */
		private function init_hooks()
		{
			add_action('init', [$this, 'i18n']);
			add_action('plugins_loaded', [$this, 'init']);
		}

		/**
		 * Load Textdomain
		 *
		 * Load plugin localization files.
		 *
		 * @access public
		 */
		public function i18n()
		{
			load_plugin_textdomain('ama-core', false, plugin_basename(dirname(__FILE__)) . '/languages');
		}

		/**
		 * Init Ama Core
		 *
		 * Load the plugin after Elementor (and other plugins) are loaded.
		 *
		 * @access public
		 */
		public function init()
		{
			if (!did_action('elementor/loaded')) {
				add_action('admin_notices', [$this, 'admin_notice_missing_main_plugin']);

				return;
			}

			// Check for required Elementor version
			if (!version_compare(ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=')) {
				add_action('admin_notices', [$this, 'admin_notice_minimum_elementor_version']);

				return;
			}

			// Check for required PHP version
			if (version_compare(PHP_VERSION, self::MINIMUM_PHP_VERSION, '<')) {
				add_action('admin_notices', [$this, 'admin_notice_minimum_php_version']);

				return;
			}

			add_filter('elementor/icons_manager/additional_tabs', [$this, 'font_icons']);

			// Add new Elementor Categories
			add_action('elementor/init', [$this, 'add_elementor_category']);

			// Register Widget Scripts
			add_action('elementor/frontend/after_register_scripts', [$this, 'register_widget_scripts']);
			add_action('elementor/editor/before_enqueue_scripts', [$this, 'register_widget_scripts']);
			add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);

			// Register Widget Scripts.
			add_action('elementor/editor/before_enqueue_scripts', [$this, 'enqueue_elementor_editor_styles']);
			add_action('elementor/frontend/after_enqueue_styles', [$this, 'enqueue_widget_styles']);

			// Register New Widgets.
			add_action('elementor/widgets/register', [$this, 'on_widgets_registered']);


		}


		/**
		 * Admin notice
		 *
		 * Warning when the site doesn't have Elementor installed or activated.
		 *
		 * @access public
		 */
		public function admin_notice_missing_main_plugin()
		{
			$message = sprintf(
				/* translators: 1: Ama Core 2: Elementor */
				esc_html__('"%1$s" requires "%2$s" to be installed and activated.', 'ama-core'),
				'<strong>' . esc_html__('Ama core', 'ama-core') . '</strong>',
				'<strong>' . esc_html__('Elementor', 'ama-core') . '</strong>'
			);
			printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
		}

		/**
		 * Admin notice
		 *
		 * Warning when the site doesn't have a minimum required Elementor version.
		 *
		 * @access public
		 */
		public function admin_notice_minimum_elementor_version()
		{
			$message = sprintf(
				/* translators: 1: Ama Core 2: Elementor 3: Required Elementor version */
				esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'ama-core'),
				'<strong>' . esc_html__('Ama Core', 'ama-core') . '</strong>',
				'<strong>' . esc_html__('Elementor', 'ama-core') . '</strong>',
				self::MINIMUM_ELEMENTOR_VERSION
			);

			printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
		}

		/**
		 * Admin notice
		 *
		 * Warning when the site doesn't have a minimum required PHP version.
		 *
		 * @access public
		 */
		public function admin_notice_minimum_php_version()
		{
			$message = sprintf(
				/* translators: 1: Ama Core 2: PHP 3: Required PHP version */
				esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'ama-core'),
				'<strong>' . esc_html__('Ama Core', 'ama-core') . '</strong>',
				'<strong>' . esc_html__('PHP', 'ama-core') . '</strong>',
				self::MINIMUM_PHP_VERSION
			);
			printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
		}

		/**
		 * Add new Elementor Categories
		 *
		 * Register new widget categories for Ama Core widgets.
		 *
		 * @since 1.0.0
		 * @since 1.7.1 The method moved to this class.
		 *
		 * @access public
		 */
		public function add_elementor_category()
		{
			\Elementor\Plugin::instance()->elements_manager->add_category(
				'ama-elements',
				[
					'title' => __('Ama Elements', 'ama-core'),
				],
				1
			);
		}

		/**
		 * Register Widget Styles
		 *
		 * Register custom styles required to run Ama Core.
		 *
		 * @access public
		 */
		public function enqueue_widget_styles()
		{
			wp_register_style('ionicons', 'https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css', '', '2.0.1');
			wp_register_style('prism', plugins_url('assets/vendors/prism/prism.min.css', __FILE__));
			wp_register_style('nice-select', plugins_url('assets/vendors/niceselectpicker/nice-select.css', __FILE__));
			wp_register_style('simple-line-icon', plugins_url('assets/vendors/simple-line-icon/simple-line-icons.css', __FILE__));
			wp_register_style('animated', plugins_url('assets/vendors/animation/animated.css', __FILE__));
			wp_register_style('elegant-icon', plugins_url('assets/vendors/elegant-icon/style.css', __FILE__));
			wp_register_style('video-js', plugins_url('assets/vendors/video/videojs.min.css', __FILE__));
			wp_register_style('video-js-theaterMode', plugins_url('assets/vendors/video/videojs.theaterMode.css', __FILE__));
		}

		/**
		 * Register Widget Scripts
		 *
		 * Register custom scripts required to run Ama Core.
		 *
		 * @access public
		 */
		public function register_widget_scripts()
		{
			wp_register_script('ajax-chimp', plugins_url('assets/js/ajax-chimp.js', __FILE__), 'jquery', '1.0', true);
			wp_register_script('prism', plugins_url('assets/vendors/prism/prism.js', __FILE__), ['jquery'], '1.17.1', true);
			wp_register_script('tooltipster', plugins_url('assets/vendors/tooltipster/js/tooltipster.bundle.min.js', __FILE__), ['jquery'], '4.2.7', true);
			wp_register_script('parallaxie', plugins_url('assets/js/parallaxie.js', __FILE__), ['jquery'], '0.5', true);
			wp_register_script('nice-select', plugins_url('assets/vendors/niceselectpicker/jquery.nice-select.min.js', __FILE__), 'jquery', '1.0', true);
			wp_register_script('floatThead', plugins_url('assets/js/jquery.floatThead.min.js', __FILE__), ['jquery'], '2.1.4', true);
			wp_register_script('counterup', plugins_url('assets/vendors/counterup/jquery.counterup.min.js', __FILE__), ['jquery'], '1.0.0', true);
			wp_register_script('waypoints', plugins_url('assets/vendors/counterup/jquery.waypoints.min.js', __FILE__), ['jquery'], '4.0.1', true);
			wp_register_script('tweenmax', plugins_url('assets/js/TweenMax.min.js', __FILE__), ['jquery'], '2.0.0', true);
			wp_register_script('wavify', plugins_url('assets/js/jquery.wavify.js', __FILE__), ['jquery'], '1.0.0', true);
			wp_register_script('chart', plugins_url('assets/js/Chart.js', __FILE__), ['jquery'], '1.0.0', true);
			wp_register_script('artplayer', plugins_url('assets/vendors/video/artplayer.js', __FILE__), ['jquery'], '3.5.26', true);
			wp_register_script('mcustomscrollbar', plugins_url('assets/vendors/mcustomscrollbar/jquery.mCustomScrollbar.concat.min.js', __FILE__), ['jquery'], '3.1.13', true);
			wp_register_script('video-js', plugins_url('assets/vendors/video/video.min.js', __FILE__), ['jquery'], '7.6.0', true);
			wp_register_script('video-js-nuevo', plugins_url('assets/vendors/video/nuevo.min.js', __FILE__), ['jquery'], '7.6.0', true);

			wp_enqueue_script('ajax-chimp');

		}

		public function enqueue_elementor_editor_styles()
		{
			wp_enqueue_style('ama-elementor-editor', plugins_url('assets/css/elementor-editor.css', __FILE__));
		}

		public function enqueue_scripts()
		{

			wp_enqueue_style('ama-core-main', plugins_url('assets/css/style.css', __FILE__));

			wp_deregister_style('elementor-animations');


			// dequeue validation error scripts
			wp_dequeue_style('extendify-utilities');

			wp_enqueue_script('ama-core-ajax', plugins_url('assets/js/ama-ajax.js', __FILE__), ['jquery'], '1.0.0', true);
			wp_enqueue_script('ama-core-script', plugins_url('assets/js/custom.js', __FILE__), ['jquery'], '1.0.0', true);



		}

		/**
		 * Register New Widgets
		 *
		 * Include Ama Core widgets files and register them in Elementor.
		 *
		 * @access public
		 */
		public function on_widgets_registered()
		{
			$this->include_widgets();
			$this->register_widgets();
		}

		/***
		 * Added Custom Font Icon Integrated Elementor Icon Library
		 */
		public function font_icons($custom_fonts)
		{
			$css_data = plugins_url('assets/vendors/elegant-icon/style.css', __FILE__);
			$json_data = plugins_url('/assets/vendors/elegant-icon/eleganticons.json', __FILE__);

			$custom_fonts['elegant-icon'] = [
				'name' => 'elegant-icon',
				'label' => esc_html__('Elegant Icons', 'ama'),
				'url' => $css_data,
				'prefix' => '',
				'displayPrefix' => '',
				'labelIcon' => 'icon_star',
				'ver' => '',
				'fetchJson' => $json_data,
				'native' => true,
			];

			return $custom_fonts;
		}

		public static function generate_custom_font_icons()
		{
			$css_source = '';
			global $wp_filesystem;
			require_once ABSPATH . '/wp-admin/includes/file.php';
			WP_Filesystem();
			$css_file = AMA_PATH . '/assets/vendors/elegant-icon/style.css';
			if ($wp_filesystem->exists($css_file)) {
				$css_source = $wp_filesystem->get_contents($css_file);
			}
			preg_match_all('/\.(.*?):\w*?\s*?{/', $css_source, $matches, PREG_SET_ORDER, 0);
			$iconList = [];
			foreach ($matches as $match) {
				$icon = str_replace('', '', $match[1]);
				$icons = explode(' ', $icon);
				$iconList[] = current($icons);
			}
			$icons = new \stdClass();
			$icons->icons = $iconList;
			$icon_data = json_encode($icons);
			$js_file = AMA_PATH . '/assets/vendors/elegant-icon/eleganticons.json';
			global $wp_filesystem;
			require_once ABSPATH . '/wp-admin/includes/file.php';
			WP_Filesystem();
			if ($wp_filesystem->exists($js_file)) {
				$content = $wp_filesystem->put_contents($js_file, $icon_data);
			}
		}

		/**
		 * Include Widgets Files
		 *
		 * Load Ama Core widgets files.
		 *
		 * @access private
		 */
		private function include_widgets()
		{
			include __DIR__ . '/widgets/Hero.php';
			include __DIR__ . '/widgets/Button.php';
			include __DIR__ . '/widgets/Blog.php';
			include __DIR__ . '/widgets/Testimonial.php';
			include __DIR__ . '/widgets/Newsletter.php';
			include __DIR__ . '/widgets/Status_Chart.php';
			include __DIR__ . '/widgets/Quote.php';
			include __DIR__ . '/widgets/Info_box.php';
			include __DIR__ . '/widgets/Counter.php';
			include __DIR__ . '/widgets/Search.php';
			include __DIR__ . '/widgets/Titlebar.php';
		}

		/**
		 * Register Widgets
		 *
		 * Register Ama Core widgets.
		 *
		 * @access private
		 */
		private function register_widgets()
		{

			$widgets = [
				'Hero',
				'Button',
				'Blog',
				'Testimonial',
				'Newsletter',
				'Status_Chart',
				'Quote',
				'Info_box',
				'Counter',
				'Search',
				'Titlebar',
			];

			foreach ($widgets as $widget) {
				$classname = "\\AmaCore\\Widgets\\$widget";
				\Elementor\Plugin::instance()->widgets_manager->register(new $classname());
			}
		}
	}
}

// Make sure the same function is not loaded twice in free/premium versions.
if (!function_exists('ama_core_load')) {
	/**
	 * Load Ama Core
	 *
	 * Main instance of Ama_Core.
	 */
	function ama_core_load()
	{
		return Ama_core::instance();
	}

	// Run Ama Core
	ama_core_load();
}


function ama_admin_cpt_script($hook)
{

	wp_enqueue_style('ama-core-admin', plugins_url('assets/css/ama-core-admin.css', __FILE__));

}

add_action('admin_enqueue_scripts', 'ama_admin_cpt_script', 13, 1);