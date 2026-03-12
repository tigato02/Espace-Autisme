<?php
/**
 * Analytics Class for Forumax Pro
 *
 * Handles the Analytics admin page with comprehensive forum metrics.
 * This feature is only available for the Promax plan.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

namespace Forumax_Pro\Admin;

use Forumax_Pro\Admin\Analytics\Overview_Metrics;
use Forumax_Pro\Admin\Analytics\Activity_Metrics;
use Forumax_Pro\Admin\Analytics\Views_Metrics;
use Forumax_Pro\Admin\Analytics\Search_Metrics;
use Forumax_Pro\Admin\Analytics\Contributors_Metrics;
use Forumax_Pro\Admin\Analytics\Resolution_Metrics;
use Forumax_Pro\Admin\Analytics\Engagement_Metrics;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load metric traits.
require_once __DIR__ . '/Analytics/Overview_Metrics.php';
require_once __DIR__ . '/Analytics/Activity_Metrics.php';
require_once __DIR__ . '/Analytics/Views_Metrics.php';
require_once __DIR__ . '/Analytics/Search_Metrics.php';
require_once __DIR__ . '/Analytics/Contributors_Metrics.php';
require_once __DIR__ . '/Analytics/Resolution_Metrics.php';
require_once __DIR__ . '/Analytics/Engagement_Metrics.php';

/**
 * Class Analytics
 *
 * Main Analytics class that uses metric traits for modular data handling.
 *
 * @package Forumax_Pro\Admin
 */
class Analytics {

	// Include all metric traits.
	use Overview_Metrics;
	use Activity_Metrics;
	use Views_Metrics;
	use Search_Metrics;
	use Contributors_Metrics;
	use Resolution_Metrics;
	use Engagement_Metrics;

	/**
	 * Available analytics tabs.
	 *
	 * @var array
	 */
	private $tabs = [];

	/**
	 * Current active tab.
	 *
	 * @var string
	 */
	private $current_tab = 'overview';

	/**
	 * Constructor.
	 *
	 * Initializes analytics hooks.
	 */
	public function __construct() {
		// Defer tab initialization to after translations are loaded.
		add_action( 'init', [ $this, 'init_tabs' ] );
		add_action( 'admin_menu', [ $this, 'register_analytics_menu' ], 99 );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_analytics_assets' ] );
	}

	/**
	 * Initialize analytics tabs configuration.
	 *
	 * @return void
	 */
	public function init_tabs() {
		$this->tabs = [
			'overview'     => [
				'title'       => __( 'Overview', 'forumax-pro' ),
				'icon'        => 'dashicons-analytics',
				'description' => __( 'Aggregated forum statistics at a glance', 'forumax-pro' ),
			],
			'activity'     => [
				'title'       => __( 'Activity', 'forumax-pro' ),
				'icon'        => 'dashicons-chart-line',
				'description' => __( 'Track forum activity trends over time', 'forumax-pro' ),
			],
			'views'        => [
				'title'       => __( 'Views', 'forumax-pro' ),
				'icon'        => 'dashicons-visibility',
				'description' => __( 'Analyze topic and forum view patterns', 'forumax-pro' ),
			],
			'search'       => [
				'title'       => __( 'Search', 'forumax-pro' ),
				'icon'        => 'dashicons-search',
				'description' => __( 'Understand what users are searching for', 'forumax-pro' ),
			],
			'contributors' => [
				'title'       => __( 'Contributors', 'forumax-pro' ),
				'icon'        => 'dashicons-groups',
				'description' => __( 'Detailed contributor statistics and rankings', 'forumax-pro' ),
			],
			'resolution'   => [
				'title'       => __( 'Resolution', 'forumax-pro' ),
				'icon'        => 'dashicons-yes-alt',
				'description' => __( 'Topic resolution rates and response times', 'forumax-pro' ),
			],
			'engagement'   => [
				'title'       => __( 'Engagement', 'forumax-pro' ),
				'icon'        => 'dashicons-heart',
				'description' => __( 'User engagement and retention metrics', 'forumax-pro' ),
			],
		];
	}

	/**
	 * Get available tabs.
	 *
	 * @return array
	 */
	public function get_tabs() {
		return $this->tabs;
	}

	/**
	 * Get current active tab.
	 *
	 * @return string
	 */
	public function get_current_tab() {
		$tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'overview';
		return array_key_exists( $tab, $this->tabs ) ? $tab : 'overview';
	}

	/**
	 * Register the Analytics submenu page under Forumax menu.
	 *
	 * @return void
	 */
	public function register_analytics_menu() {
		add_submenu_page(
			'forumax',
			__( 'Analytics', 'forumax-pro' ),
			__( 'Analytics', 'forumax-pro' ),
			'manage_options',
			'forumax-analytics',
			[ $this, 'render_analytics_page' ]
		);
	}

	/**
	 * Enqueue analytics page assets.
	 *
	 * @return void
	 */
	public function enqueue_analytics_assets() {
		if ( ! $this->is_analytics_page() ) {
			return;
		}

		// Enqueue Chart.js for charts.
		wp_enqueue_script(
			'chartjs',
			'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js',
			[],
			'4.4.1',
			true
		);

		// Enqueue analytics styles.
		wp_enqueue_style(
			'forumax-analytics',
			BBPCPRO_ASSETS . '/css/analytics-styles.css',
			[],
			BBPCPRO_VERSION
		);

		// Enqueue analytics scripts.
		wp_enqueue_script(
			'forumax-analytics',
			BBPCPRO_ASSETS . '/js/analytics.js',
			[ 'jquery', 'chartjs' ],
			BBPCPRO_VERSION,
			true
		);

		wp_localize_script( 'forumax-analytics', 'forumaxAnalytics', [
			'ajaxurl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'forumax_analytics_nonce' ),
			'currentTab' => $this->get_current_tab(),
		] );
	}

	/**
	 * Check if current page is the analytics page.
	 *
	 * @return bool
	 */
	private function is_analytics_page() {
		$current_page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
		return 'forumax-analytics' === $current_page;
	}

	/**
	 * Render the Analytics page.
	 *
	 * @return void
	 */
	public function render_analytics_page() {
		// Check for Promax plan access.
		if ( ! function_exists( 'forumax_is_promax' ) || ! forumax_is_promax() ) {
			include BBPCPRO_PATH . '/includes/Admin/templates/analytics-locked.php';
			return;
		}

		// Get current tab.
		$current_tab = $this->get_current_tab();

		// Pass data to template.
		$tabs     = $this->tabs;
		$period   = isset( $_GET['period'] ) ? sanitize_text_field( wp_unslash( $_GET['period'] ) ) : '30days';
		$tab_data = $this->get_tab_data( $current_tab, $period );

		include BBPCPRO_PATH . '/includes/Admin/templates/analytics-main.php';
	}

	/**
	 * Get data for specific tab.
	 *
	 * @param string $tab    Tab identifier.
	 * @param string $period Time period.
	 * @return array Tab-specific data.
	 */
	public function get_tab_data( $tab, $period = '30days' ) {
		$start_date = $this->get_start_date( $period );
		$end_date   = current_time( 'Y-m-d' );

		switch ( $tab ) {
			case 'overview':
				return $this->get_overview_data( $start_date, $end_date );
			case 'activity':
				return $this->get_activity_data( $start_date, $end_date );
			case 'views':
				return $this->get_views_data( $start_date, $end_date );
			case 'search':
				return $this->get_search_data( $start_date, $end_date );
			case 'contributors':
				return $this->get_contributors_data( $start_date, $end_date );
			case 'resolution':
				return $this->get_resolution_data( $start_date, $end_date );
			case 'engagement':
				return $this->get_engagement_data( $start_date, $end_date );
			default:
				return [];
		}
	}

	/**
	 * Get start date based on period.
	 *
	 * @param string $period The time period.
	 * @return string Start date in Y-m-d format.
	 */
	private function get_start_date( $period ) {
		switch ( $period ) {
			case '7days':
				return date( 'Y-m-d', strtotime( '-7 days' ) );
			case '90days':
				return date( 'Y-m-d', strtotime( '-90 days' ) );
			case 'year':
				return date( 'Y-m-d', strtotime( '-1 year' ) );
			case '30days':
			default:
				return date( 'Y-m-d', strtotime( '-30 days' ) );
		}
	}
}
