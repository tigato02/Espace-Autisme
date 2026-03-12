<?php
/*
Plugin Name:       Forumax
Plugin URI:        https://forumax.spider-themes.net/
Description:       Forumax is forum software for community discussions with public and private replies, private chats, voting, solved topics and more.
Author:            spider-themes
Author URI:        https://forumax.spider-themes.net/
Text Domain:       forumax
Version:           2.2.1
Requires at least: 5.0
Tested up to:      6.9
Requires PHP:      7.4
License:           GPLv3 or later
License URI:       https://www.gnu.org/licenses/gpl-3.0.html
*/

defined('ABSPATH') || exit;

// Load bbPress very early so other plugins (like docy-core) can detect it
// This must happen before the Forumax class to ensure proper load order
if (!class_exists('bbPress')) {
	require_once __DIR__ . '/vendor/bbpress/bbpress.php';
}

if (!function_exists('bc_fs')) {
	// Create a helper function for easy SDK access.
	function bc_fs()
	{
		global $bc_fs;

		if (!isset($bc_fs)) {
			// Include Freemius SDK.
			require_once dirname(__FILE__) . '/vendor/fs/start.php';

			$bc_fs = fs_dynamic_init([
				'id' => '10864',
				'slug' => 'forumax',
				'type' => 'plugin',
				'public_key' => 'pk_41277ad11125f6e2a1b4e66f40164',
				'is_premium' => false,
				'is_premium_only' => false,
				'has_addons' => false,
				'has_paid_plans' => true,
				'trial' => [
					'days' => 14,
					'is_require_payment' => true,
				],
				'menu' => [
					'slug' => 'forumax',
					'contact' => false,
					'support' => false,
					'first-path' => 'admin.php?page=forumax',
				],
				'parallel_activation' => [
					'enabled' => true,
					'premium_version_basename' => 'forumax-premium/forumax.php',
				],
			]);
		}

		return $bc_fs;
	}

	// Add filter to hide the Freemius badge from the plugin page.
	bc_fs()->add_filter('hide_freemius_powered_by', '__return_true');

	// Suppress Freemius update row modification to avoid double notices or licensing nags on the plugins page.
	add_action('admin_init', function () {
		if (function_exists('bc_fs')) {
			$updater = FS_Plugin_Updater::instance(bc_fs());
			$basename = bc_fs()->get_plugin_basename();
			remove_action("after_plugin_row_{$basename}", array($updater, 'catch_plugin_update_row'), 9);
			remove_action("after_plugin_row_{$basename}", array($updater, 'edit_and_echo_plugin_update_row'), 11);
		}
	});

	// Signal that SDK was initiated.
	do_action('bc_fs_loaded');
}

require_once __DIR__ . '/autoloader.php';

/**
 * Plugin's heart
 */
final class Forumax
{
	const VERSION = '2.2.1';

	/**
	 * Class constructor.
	 */
	public function __construct()
	{

		$this->define_constants();
		$this->core_includes();

		register_activation_hook(__FILE__, [$this, 'activate']);
		register_deactivation_hook(__FILE__, [$this, 'deactivate']);
		add_action('plugins_loaded', [$this, 'init_plugin']);
		add_action('after_setup_theme', [$this, 'load_csf_files'], 20);

		// Added Documentation links to plugin row meta
		add_filter('plugin_row_meta', [$this, 'forumax_row_meta'], 10, 2);

		// Prevent deactivation if Forumax Pro is active
		add_action('admin_init', [$this, 'prevent_deactivation_if_pro_active']);
		add_filter('plugin_action_links_' . plugin_basename(__FILE__), [$this, 'modify_deactivate_link'], 10, 4);

		/**
		 * Removes admin notices on the Forumax Forum builder page.
		 *
		 * @return void
		 */
		add_action('admin_head', function () {
			// Get the current screen
			$screen = get_current_screen();

			// Check if the current screen is for your plugin page
			if (isset($_GET['page']) && in_array($_GET['page'], ['forumax', 'forumax-builder'], true)) {
				// Remove admin notices
				remove_all_actions('admin_notices');
				remove_all_actions('all_admin_notices');

				// Re-add a specific notice
				if (!forumax_is_premium() && forumax_is_plugin_installed_for_days(12)) {
					add_action('admin_notices', 'forumax_offer_notice');
				}
			}
		});
	}

	/**
	 * Define Plugin Constants.
	 *
	 * @return void
	 */
	public function define_constants()
	{
		define('FORUMAX_VERSION', self::VERSION);
		define('FORUMAX_FILE', __FILE__);
		define('FORUMAX_DIR', __DIR__ . '/');
		define('FORUMAX_PATH', FORUMAX_DIR);
		define('FORUMAX_URL', plugins_url('/', __FILE__));
		define('FORUMAX_ASSETS', FORUMAX_URL . 'assets/');
		define('FORUMAX_FRONT_ASS', FORUMAX_URL . 'assets/frontend/');
		define('FORUMAX_ADMIN_ASS', FORUMAX_ASSETS . 'admin/');
		define('FORUMAX_IMG', FORUMAX_ASSETS . 'img/');
		define('FORUMAX_VEND', FORUMAX_ASSETS . 'vendors/');
	}

	/**
	 * File includes.
	 */
	public function core_includes()
	{
		// Smart bbPress nVerify compatibility layer
		require_once __DIR__ . '/includes/sbv-compatibility.php';

		// Docy Core compatibility layer (fixes Forums widget class not found error)
		require_once __DIR__ . '/includes/docy-core-compatibility.php';

		require_once __DIR__ . '/includes/functions.php';

		require_once __DIR__ . '/includes/template-functions.php';
		require_once __DIR__ . '/includes/bbpress-config.php';

		require_once __DIR__ . '/includes/admin/menu/Approve_Topic.php';
		require_once __DIR__ . '/includes/admin/menu/Create_Forum.php';
		require_once __DIR__ . '/includes/admin/menu/Create_Topic.php';
		require_once __DIR__ . '/includes/admin/menu/Delete_Forum.php';
		require_once __DIR__ . '/includes/admin/menu/Delete_Topic.php';
		require_once __DIR__ . '/includes/Elementor/Forumax_Widgets.php';
		require_once __DIR__ . '/includes/ajax_actions.php';
		include_once(ABSPATH . 'wp-admin/includes/plugin.php');

		require_once __DIR__ . '/widgets/widgets.php';
		require_once __DIR__ . '/includes/Blocks/Blocks_Register.php';
		new \admin\Blocks\Blocks_Register();
		require_once __DIR__ . '/includes/Elementor/inc/forum-ajax.php';

		// Core installer notice
		require_once __DIR__ . '/includes/admin/notices/_notices.php';

		//Register Pro Widgets
		$theme = wp_get_theme();

		if ('Ama' !== $theme->get('Name') || !forumax_is_premium()) {
			require_once __DIR__ . '/includes/admin/Pro_El_Widget_Map.php';
			require_once __DIR__ . '/includes/admin/Pro_El_Widget_Service.php';
		}

		// Hooks
		require FORUMAX_DIR . 'includes/hooks/actions.php';
		require FORUMAX_DIR . 'includes/hooks/image_sizes.php';
		require FORUMAX_DIR . 'includes/login-form.php';

		require FORUMAX_DIR . '/includes/classes/Forumax_Forum_Class.php';
	}

	/**
	 *  Initializing Forumax class.
	 *
	 * @return \Forumax
	 */
	static function init()
	{
		static $instance = false;

		if (!$instance) {
			$instance = new self();
		}
	}

	/**
	 * Actions on plugin activation.
	 *
	 * @return void
	 */
	public function activate()
	{
		$installed = get_option('bbpc_installed');
		if (!$installed) {
			update_option('bbpc_installed', time());
		}

		update_option('bbpc_version', FORUMAX_VERSION);
		
		// Ensure default option for forumax_settings
		$defaults = [
			'is_bbpc_insert_media' => false,
		];

		$current = get_option('bbp_core_settings', []);
		$updated = wp_parse_args($current, $defaults);

		update_option('bbp_core_settings', $updated);
		
		// Migrate old docy-core widgets to Forumax widgets
		$this->migrate_docy_core_widgets();
	}

	/**
	 * Actions on plugin deactivation.
	 *
	 * @return void
	 */
	public function deactivate()
	{
		wp_clear_scheduled_hook('frmx_auto_close_stale_topics');
	}

	/**
	 * Migrate old Docy Core Forums widgets to Forumax widgets
	 * 
	 * This function automatically converts any existing docy-core Forums widgets
	 * to the new Forumax Forums List widgets to ensure seamless transition.
	 *
	 * @return void
	 */
	private function migrate_docy_core_widgets()
	{
		// Get all sidebars and their widgets
		$sidebars_widgets = get_option('sidebars_widgets', []);
		$widget_migrated = false;

		// Get old docy-core widget settings
		// WordPress stores widget settings with lowercase class name and hyphens
		$old_widget_option_key = 'widget_docycore-wpwidgets-forums';
		$old_widget_options = get_option($old_widget_option_key, []);
		
		// New Forumax widget option key
		$new_widget_option_key = 'widget_forumax-wpwidgets-forumax_forums_list';
		$new_widget_options = get_option($new_widget_option_key, []);

		// Loop through each sidebar
		foreach ($sidebars_widgets as $sidebar_id => $widgets) {
			if ($sidebar_id === 'wp_inactive_widgets' || $sidebar_id === 'array_version' || !is_array($widgets)) {
				continue;
			}

			// Loop through widgets in this sidebar
			foreach ($widgets as $key => $widget_id) {
				// WordPress widget ID format: {widget_base_id}-{instance_number}
				// Example: docycore-wpwidgets-forums-2
				
				// Check if this is an old docy-core Forums widget
				// Possible formats:
				// - docycore-wpwidgets-forums-{number}
				// - widget_docycore-wpwidgets-forums-{number}
				if (preg_match('/^(widget_)?docycore-wpwidgets-forums-(\d+)$/', $widget_id, $matches)) {
					$instance_number = $matches[2];
					
					// Check if old widget has settings
					if (isset($old_widget_options[$instance_number])) {
						// Copy settings to new Forumax widget
						$new_widget_options[$instance_number] = $old_widget_options[$instance_number];
						
						// Update the widget ID in sidebar
						// New format: forumax-wpwidgets-forumax_forums_list-{number}
						$new_widget_id = 'forumax-wpwidgets-forumax_forums_list-' . $instance_number;
						$sidebars_widgets[$sidebar_id][$key] = $new_widget_id;
						
						$widget_migrated = true;
						
						// Log migration (for debugging)
						error_log(sprintf(
							'Forumax: Migrated widget from "%s" to "%s" in sidebar "%s"',
							$widget_id,
							$new_widget_id,
							$sidebar_id
						));
					}
				}
			}
		}

		// Save updated widget options and sidebars if any widget was migrated
		if ($widget_migrated) {
			update_option($new_widget_option_key, $new_widget_options);
			update_option('sidebars_widgets', $sidebars_widgets);
			
			// Log successful migration
			error_log('Forumax: Widget migration completed successfully');
		}
	}


	/**
	 * Initialize the plugin functionality.
	 *
	 * @return void
	 */
	public function init_plugin()
	{

		$this->load_features();

		if (is_admin()) {
			new Admin();
			new admin\Admin_Assets();
			
			// Check for widget migration on every admin load (once per session)
			// This catches cases where plugins were updated in wrong order
			add_action('admin_init', [$this, 'check_widget_migration'], 5);
		} elseif (!is_admin()) {
			new Frontend\Frontend_Assets();
		}

		// If bbPress is not active, don't load assets and widgets.
		if (!class_exists('bbPress') || !class_exists('Forumax')) {
			return;
		}

		new admin\Elementor\Forumax_Widgets();
	}

	/**
	 * Check and run widget migration if needed
	 * 
	 * This runs on admin_init to catch widgets that need migration
	 * even if the plugin was updated in the wrong order.
	 *
	 * @return void
	 */
	public function check_widget_migration() {

		/**
		 * forumax list widget id update
		 * @var mixed
		 */
		
		 $new_id = 'forumax_forums_list'; 
		 $new_option_name = 'widget_' . $new_id;
		 $new_data = get_option($new_option_name);
			
		if ( empty($new_data) || (is_array($new_data) && count($new_data) <= 1) ) {
			
		
			$docy_data = get_option('widget_forums');
			
		
			$docly_data = get_option('widget_doclycore\\wpwidgets\\forums_widget');
			
		
			$ama_data = get_option('widget_amacore\\wpwidgets\\forums_widget');

		
			if ( !empty($docy_data) && is_array($docy_data) && count($docy_data) > 1 ) {
				update_option($new_option_name, $docy_data);
			} 
			elseif ( !empty($docly_data) && is_array($docly_data) && count($docly_data) > 1 ) {
				update_option($new_option_name, $docly_data);
			}
			elseif ( !empty($ama_data) && is_array($ama_data) && count($ama_data) > 1 ) {
				update_option($new_option_name, $ama_data);
			}
		}


		// Check if migration has already been done
		$migration_done = get_option('forumax_widget_migration_done', false);
		
		if ($migration_done) {
			return; // Already migrated
		}
		
		// Check if there are any old docy-core widgets that need migration
		$sidebars_widgets = get_option('sidebars_widgets', []);
		$needs_migration = false;
		
		foreach ($sidebars_widgets as $sidebar_id => $widgets) {
			if ($sidebar_id === 'wp_inactive_widgets' || $sidebar_id === 'array_version' || !is_array($widgets)) {
				continue;
			}
			
			foreach ($widgets as $widget_id) {
				if (preg_match('/^(widget_)?docycore-wpwidgets-forums-(\d+)$/', $widget_id)) {
					$needs_migration = true;
					break 2; // Break out of both loops
				}
			}
		}
		
		if ($needs_migration) {
			// Run migration
			$this->migrate_docy_core_widgets();
			
			// Mark as done
			update_option('forumax_widget_migration_done', true);
			
			// Add admin notice
			add_action('admin_notices', function() {
				?>
				<div class="notice notice-success is-dismissible">
					<p>
						<strong><?php esc_html_e('Forumax:', 'forumax'); ?></strong>
						<?php esc_html_e('Your widgets have been automatically migrated from Docy Core to Forumax.', 'forumax'); ?>
					</p>
				</div>
				<?php
			});
		} else {
			// No migration needed, mark as done
			update_option('forumax_widget_migration_done', true);
		}
	}


	/**
	 * Include CSF files include
	 */
	public function load_csf_files()
	{
		require FORUMAX_DIR . 'vendor/csf/classes/setup.class.php';
		require FORUMAX_DIR . 'includes/admin/options/settings.php';
	}

	/**
	 * Load different features.
	 *
	 * @return void
	 */
	public function load_features()
	{
		define('FORUMAX_FEAT_PATH', plugin_dir_path(__FILE__) . 'includes/features/');

		if (forumax_get_opt('is_solved_topics', true)) {
			require FORUMAX_FEAT_PATH . 'bbp_solved_topic.php';
		}

		// Auto Close Stale Topics
		require FORUMAX_FEAT_PATH . 'forumax_auto_close.php';

		if (forumax_get_opt('is_private_replies', true)) {
			require FORUMAX_FEAT_PATH . 'bbp-private-replies.php';
		}

		if (forumax_is_premium() || class_exists('BBPC_GEO_ROLES')) {
			if (forumax_get_opt('agree_disagree_voting')) {
				require FORUMAX_FEAT_PATH . 'bbp_voting/agree-disagree/init.php';
				require FORUMAX_FEAT_PATH . 'bbp_voting/agree-disagree/actions.php';
			}
		}

		if (forumax_get_opt('is_votes', true)) {
			new features\bbp_voting();
		}

		if (forumax_get_opt('is_attachment', true)) {
			new features\bbp_attachments();
		}
	}

	/**
	 * Documentation links to plugin row meta
	 */
	public function forumax_row_meta($links, $file)
	{
		// Check if this is your plugin
		if (plugin_basename(__FILE__) === $file) {
			// Add your custom links
			$plugin_links = [
				'<a href="https://helpdesk.spider-themes.net/docs/forumax-wordpress-plugin/" target="_blank">' . esc_html__('Documentation', 'forumax') . '</a>'
			];
			// Merge the custom links with the existing links
			$links = array_merge($links, $plugin_links);
		}

		return $links;
	}

/**
 * Prevent deactivation of Forumax if Forumax Pro is active
 * Users must deactivate Forumax Pro first before deactivating Forumax
 *
 * @return void
 */
public function prevent_deactivation_if_pro_active()
{
	// Check if we're on the plugins page
	if (!isset($_SERVER['REQUEST_URI']) || strpos($_SERVER['REQUEST_URI'], 'plugins.php') === false) {
		return;
	}

	// Check if user is trying to deactivate this plugin
	if (isset($_GET['action']) && $_GET['action'] === 'deactivate' &&
		isset($_GET['plugin']) && $_GET['plugin'] === plugin_basename(__FILE__)) {
		
		// Check if Forumax Pro is active
		if (is_plugin_active('forumax-premium/forumax.php')) {
			// Prevent deactivation
			wp_die(
				'<h1>' . esc_html__('Cannot Deactivate Forumax', 'forumax') . '</h1>' .
				'<p>' . esc_html__('You cannot deactivate Forumax while Forumax Pro is active.', 'forumax') . '</p>' .
				'<p>' . esc_html__('Please deactivate Forumax Pro first, then you can deactivate Forumax.', 'forumax') . '</p>',
				esc_html__('Plugin Dependency Error', 'forumax'),
				array('back_link' => true)
			);
		}
	}
}

/**
 * Modify the deactivate link to show a disabled state when Forumax Pro is active
 *
 * @param array  $actions     An array of plugin action links.
 * @param string $plugin_file Path to the plugin file relative to the plugins directory.
 * @param array  $plugin_data An array of plugin data.
 * @param string $context     The plugin context (active, inactive, etc).
 * @return array Modified action links
 */
public function modify_deactivate_link($actions, $plugin_file, $plugin_data, $context)
{
	// Check if Forumax Pro is active
	if (is_plugin_active('forumax-premium/forumax.php')) {
		// Remove the default deactivate link
		if (isset($actions['deactivate'])) {
			unset($actions['deactivate']);
			
			// Add a disabled deactivate message
		$actions['deactivate_disabled'] = '<span style="color: #a0a5aa; cursor: not-allowed;" title="' . 
			esc_attr__('Please deactivate Forumax Pro first', 'forumax') . '">' . 
			esc_html__('Deactivate', 'forumax') .
			'</span>';
		}
	}
	
	return $actions;
}
	
}

/**
 * Initialize the Forumax plugin.
 *
 * @return \Forumax
 */
function forumax()
{
	return Forumax::init();
}

forumax();
