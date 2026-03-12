<?php
/**
 * Ama functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package ama
 */

if ( ! function_exists( 'ama_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function ama_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on gull, use a find and replace
		 * to change 'gull' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'ama', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		// Enable excerpt support for page.
		add_post_type_support( 'page', 'excerpt' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );
		add_post_type_support( 'forum', 'thumbnail' );
		add_post_type_support( 'topic', 'thumbnail' );
		add_theme_support( 'post-formats', array( 'video', 'quote', 'link' ) );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'main_menu' => esc_html__( 'Main Menu', 'ama' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
			)
		);

		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style-editor.css' );
		add_theme_support( 'responsive-embeds' );

		// Theme settings 
		require get_template_directory() . '/options/opt-config.php';
	}
endif;

add_action( 'after_setup_theme', 'ama_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function ama_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'ama_content_width', 1170 );
}

add_action( 'after_setup_theme', 'ama_content_width', 0 );

/**
 * Constants
 * Defining default asset paths
 */
define( 'AMA_DIR_CSS', get_template_directory_uri() . '/assets/css' );
define( 'AMA_DIR_JS', get_template_directory_uri() . '/assets/js' );
define( 'AMA_DIR_VEND', get_template_directory_uri() . '/assets/vendors' );
define( 'AMA_DIR_IMG', get_template_directory_uri() . '/assets/img' );
define( 'AMA_DIR_FONT', get_template_directory_uri() . '/assets/fonts' );

/**
 * Enqueue scripts and styles.
 */
require get_template_directory() . '/inc/enqueue.php';

/**
 * Theme's helper functions
 */
require get_template_directory() . '/inc/classes/Ama_helper.php';

/**
 * Theme's filters and actions
 */
require get_template_directory() . '/inc/filter_actions.php';
require get_template_directory() . '/inc/ajax_actions.php';

/**
 * Classes
 */
require get_template_directory() . '/inc/classes/Ama_Mobile_Nav_Walker.php';
require get_template_directory() . '/inc/classes/Ama_Walker_Comment.php';

/**
 * Configure one click demo
 */
require get_template_directory() . '/inc/demo_config.php';

/**
 * Required plugins activation
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Required plugins activation
 */
require get_template_directory() . '/inc/tgm/plugin_activation.php';

/**
 * Bootstrap Nav Walker
 */
require get_template_directory() . '/inc/classes/Ama_Nav_Walker.php';

/**
 * Forumax plugin version check
 */
if ( ! function_exists( 'ama_forumax_core_version_check' ) ) {
	function ama_forumax_core_version_check() {
		$plugin_path = 'bbp-core/forumax.php';
		
		// Check if the plugin is active
		if ( is_plugin_active( $plugin_path ) ) {
			$plugin_file = WP_PLUGIN_DIR . '/' . $plugin_path;
			
			// Check if plugin file exists
			if ( ! file_exists( $plugin_file ) ) {
				return;
			}
			
			// Get plugin data
			if ( ! function_exists( 'get_plugin_data' ) ) {
				require_once ABSPATH . 'wp-admin/includes/plugin.php';
			}
			
			$plugin_data       = get_plugin_data( $plugin_file );
			$current_plugin_v  = $plugin_data['Version'];
			$required_plugin_v = '2.1.0';

			// Compare versions
			if ( version_compare( $current_plugin_v, $required_plugin_v, '<' ) ) {
				?>
				<div class="notice notice-error" style="border-left-color: #dc3232; padding: 15px;">
					<div style="display: flex; align-items: flex-start; gap: 15px;">
						<span style="font-size: 40px; line-height: 1;">⚠️</span>
						<div style="flex: 1;">
							<h2 style="margin: 0 0 10px 0; color: #dc3232; font-size: 18px;">
								<?php esc_html_e( '🚨 CRITICAL: Immediate Action Required!', 'ama' ); ?>
							</h2>
							<p style="font-size: 15px; margin: 0 0 10px 0; line-height: 1.6;">
								<strong><?php esc_html_e( 'Your site may break or malfunction!', 'ama' ); ?></strong>
							</p>
							<p style="font-size: 14px; margin: 0 0 15px 0; line-height: 1.6;">
								<?php
								printf(
									/* translators: 1: Current version, 2: Required version */
									esc_html__( 'Your %1$s is outdated (version %2$s). Please update to version %3$s or higher to avoid compatibility issues. We have made significant changes to the plugin architecture, and using an outdated version will cause compatibility issues and may break your website functionality.', 'ama' ),
									'<strong>' . esc_html__( 'Forumax Plugin', 'ama' ) . '</strong>',
									'<code style="background: #fff3cd; padding: 2px 6px; border-radius: 3px; color: #856404;">' . esc_html( $current_plugin_v ) . '</code>',
									'<code style="background: #d4edda; padding: 2px 6px; border-radius: 3px; color: #155724; font-weight: bold;">' . esc_html( $required_plugin_v ) . '</code>'
								);
								?>
							</p>
							<div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 12px; margin-bottom: 15px;">
								<p style="margin: 0; font-size: 13px; color: #856404;">
									<strong><?php esc_html_e( '⚡ What has changed:', 'ama' ); ?></strong><br>
									<?php esc_html_e( 'We have completely restructured the plugin with new features, improved performance, enhanced security, and better compatibility. The old version is no longer compatible with the latest theme updates.', 'ama' ); ?>
								</p>
							</div>
							<p style="margin: 0;">
								<a href="<?php echo esc_url( admin_url( 'update-core.php' ) ); ?>" class="button button-primary" style="background: #dc3232; border-color: #dc3232; font-size: 14px; height: auto; padding: 8px 20px;">
									<?php esc_html_e( '🔄 Update Forumax Plugin Now', 'ama' ); ?>
								</a>
								<span style="margin-left: 15px; color: #666; font-size: 13px;">
									<?php esc_html_e( 'This update is mandatory for your site to function properly.', 'ama' ); ?>
								</span>
							</p>
						</div>
					</div>
				</div>
				<style>
					.notice.notice-error h2 {
						font-size: 18px !important;
					}
				</style>
				<?php
			}
		}
	}
	add_action( 'admin_notices', 'ama_forumax_core_version_check' );
}

/**
 * Register Sidebar Areas
 */
require get_template_directory() . '/inc/sidebars.php';