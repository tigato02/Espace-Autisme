<?php
/**
 * Search Metrics Trait for Analytics
 *
 * Handles the Search tab data and statistics with enhanced metrics.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

namespace Forumax_Pro\Admin\Analytics;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trait Search_Metrics
 *
 * Provides methods for search analytics data.
 *
 * @package Forumax_Pro\Admin\Analytics
 */
trait Search_Metrics {

	/**
	 * Get search tab data.
	 *
	 * @param string $start_date Start date.
	 * @param string $end_date   End date.
	 * @return array Search data.
	 */
	private function get_search_data( $start_date, $end_date ) {
		global $wpdb;

		$table_name   = $wpdb->prefix . 'frmx_search_logs';
		$table_exists = $wpdb->get_var( "SHOW TABLES LIKE '{$table_name}'" );

		if ( ! $table_exists ) {
			$this->create_search_log_table();
			return [
				'top_searches'       => [],
				'total_searches'     => 0,
				'no_results'         => [],
				'search_trends'      => [],
				'table_just_created' => true,
			];
		}

		// Top search queries with success rate.
		$top_searches = $wpdb->get_results(
			"SELECT search_term, 
				COUNT(*) as count,
				SUM(CASE WHEN results_count > 0 THEN 1 ELSE 0 END) as success_count,
				AVG(results_count) as avg_results
			FROM {$table_name} 
			WHERE created_at >= '{$start_date}'
			GROUP BY search_term 
			ORDER BY count DESC 
			LIMIT 20"
		);

		// Total searches.
		$total_searches = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$table_name} WHERE created_at >= '{$start_date}'"
		);

		// Successful searches (with results).
		$successful_searches = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$table_name} 
			WHERE results_count > 0 AND created_at >= '{$start_date}'"
		);

		// Calculate success rate.
		$success_rate = $total_searches > 0 
			? round( ( $successful_searches / $total_searches ) * 100, 1 ) 
			: 0;

		// Unique search terms.
		$unique_terms = $wpdb->get_var(
			"SELECT COUNT(DISTINCT search_term) FROM {$table_name} 
			WHERE created_at >= '{$start_date}'"
		);

		// Searches with no results.
		$no_results = $wpdb->get_results(
			"SELECT search_term, COUNT(*) as count 
			FROM {$table_name} 
			WHERE results_count = 0 AND created_at >= '{$start_date}'
			GROUP BY search_term 
			ORDER BY count DESC 
			LIMIT 15"
		);

		// Search trends over time.
		$search_trends = $wpdb->get_results(
			"SELECT DATE(created_at) as date, 
				COUNT(*) as count,
				SUM(CASE WHEN results_count > 0 THEN 1 ELSE 0 END) as success_count
			FROM {$table_name} 
			WHERE created_at >= '{$start_date}'
			GROUP BY DATE(created_at) 
			ORDER BY date"
		);

		// Peak search hours.
		$peak_hours = $wpdb->get_results(
			"SELECT HOUR(created_at) as hour, COUNT(*) as count
			FROM {$table_name}
			WHERE created_at >= '{$start_date}'
			GROUP BY HOUR(created_at)
			ORDER BY hour"
		);

		// Find busiest hour.
		$busiest_hour = 0;
		$busiest_hour_count = 0;
		foreach ( $peak_hours as $hour ) {
			if ( (int) $hour->count > $busiest_hour_count ) {
				$busiest_hour = (int) $hour->hour;
				$busiest_hour_count = (int) $hour->count;
			}
		}

		// Recent searches (last 20).
		$recent_searches = $wpdb->get_results(
			"SELECT search_term, results_count, user_id, created_at
			FROM {$table_name}
			ORDER BY created_at DESC
			LIMIT 20"
		);

		// Average searches per day.
		$period_days = max( 1, ( strtotime( $end_date ) - strtotime( $start_date ) ) / 86400 );
		$avg_daily_searches = round( $total_searches / $period_days, 1 );

		// Searches by users vs guests.
		$user_searches = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$table_name} 
			WHERE user_id IS NOT NULL AND user_id > 0 AND created_at >= '{$start_date}'"
		);
		$guest_searches = $total_searches - (int) $user_searches;

		// Word cloud data (top 30 terms with counts).
		$word_cloud = $wpdb->get_results(
			"SELECT search_term, COUNT(*) as count
			FROM {$table_name}
			WHERE created_at >= '{$start_date}'
			GROUP BY search_term
			ORDER BY count DESC
			LIMIT 30"
		);

		// Trending searches (recent growth).
		$mid_date = date( 'Y-m-d', strtotime( $start_date ) + ( $period_days / 2 ) * 86400 );
		$trending_searches = $wpdb->get_results(
			"SELECT 
				recent.search_term,
				recent.recent_count,
				COALESCE(older.older_count, 0) as older_count,
				(recent.recent_count - COALESCE(older.older_count, 0)) as growth
			FROM (
				SELECT search_term, COUNT(*) as recent_count
				FROM {$table_name}
				WHERE created_at >= '{$mid_date}'
				GROUP BY search_term
			) recent
			LEFT JOIN (
				SELECT search_term, COUNT(*) as older_count
				FROM {$table_name}
				WHERE created_at >= '{$start_date}' AND created_at < '{$mid_date}'
				GROUP BY search_term
			) older ON recent.search_term = older.search_term
			ORDER BY growth DESC
			LIMIT 10"
		);

		// Generate insights.
		$insights = $this->generate_search_insights(
			$total_searches, 
			$success_rate, 
			$no_results, 
			$top_searches,
			$avg_daily_searches,
			$busiest_hour
		);

		return [
			'top_searches'        => $top_searches,
			'total_searches'      => (int) $total_searches,
			'successful_searches' => (int) $successful_searches,
			'success_rate'        => $success_rate,
			'unique_terms'        => (int) $unique_terms,
			'no_results'          => $no_results,
			'search_trends'       => $search_trends,
			'peak_hours'          => $peak_hours,
			'busiest_hour'        => $busiest_hour,
			'recent_searches'     => $recent_searches,
			'avg_daily_searches'  => $avg_daily_searches,
			'user_searches'       => (int) $user_searches,
			'guest_searches'      => $guest_searches,
			'word_cloud'          => $word_cloud,
			'trending_searches'   => $trending_searches,
			'insights'            => $insights,
		];
	}

	/**
	 * Generate search insights based on data.
	 *
	 * @param int   $total_searches     Total searches.
	 * @param float $success_rate       Success rate percentage.
	 * @param array $no_results         No results queries.
	 * @param array $top_searches       Top search terms.
	 * @param float $avg_daily_searches Average daily searches.
	 * @param int   $busiest_hour       Busiest hour.
	 * @return array Insights array.
	 */
	private function generate_search_insights( $total_searches, $success_rate, $no_results, $top_searches, $avg_daily_searches, $busiest_hour ) {
		$insights = [];

		if ( $total_searches > 0 ) {
			$insights[] = [
				'type'    => 'info',
				'icon'    => 'chart-line',
				'message' => sprintf(
					__( 'Your forum averages %s searches per day with a %s%% success rate.', 'forumax-pro' ),
					'<strong>' . number_format_i18n( $avg_daily_searches, 1 ) . '</strong>',
					'<strong>' . $success_rate . '</strong>'
				),
			];
		}

		if ( $success_rate >= 80 ) {
			$insights[] = [
				'type'    => 'success',
				'icon'    => 'yes-alt',
				'message' => __( 'Excellent! Most searches find relevant results. Your content is well-optimized.', 'forumax-pro' ),
			];
		} elseif ( $success_rate >= 60 ) {
			$insights[] = [
				'type'    => 'warning',
				'icon'    => 'warning',
				'message' => __( 'Search success rate could be improved. Review failed searches to identify content gaps.', 'forumax-pro' ),
			];
		} elseif ( $total_searches > 10 && $success_rate < 60 ) {
			$insights[] = [
				'type'    => 'error',
				'icon'    => 'dismiss',
				'message' => __( 'Many searches return no results. Consider creating content for popular failed searches.', 'forumax-pro' ),
			];
		}

		if ( count( $no_results ) >= 5 ) {
			$top_failed = array_slice( $no_results, 0, 3 );
			$terms = array_map( fn( $s ) => '"' . esc_html( $s->search_term ) . '"', $top_failed );
			$insights[] = [
				'type'    => 'action',
				'icon'    => 'lightbulb',
				'message' => sprintf(
					__( 'Content opportunity: %s are frequently searched but return no results.', 'forumax-pro' ),
					implode( ', ', $terms )
				),
			];
		}

		if ( ! empty( $top_searches ) && $top_searches[0]->count > 5 ) {
			$insights[] = [
				'type'    => 'success',
				'icon'    => 'star-filled',
				'message' => sprintf(
					__( '"%s" is your most popular search term with %s searches. Consider featuring this content prominently.', 'forumax-pro' ),
					esc_html( $top_searches[0]->search_term ),
					number_format_i18n( $top_searches[0]->count )
				),
			];
		}

		if ( $busiest_hour > 0 ) {
			$hour_label = date( 'g A', strtotime( "$busiest_hour:00" ) );
			$insights[] = [
				'type'    => 'info',
				'icon'    => 'clock',
				'message' => sprintf(
					__( 'Peak search activity occurs at %s. Schedule new content releases around this time for maximum visibility.', 'forumax-pro' ),
					'<strong>' . $hour_label . '</strong>'
				),
			];
		}

		if ( empty( $insights ) ) {
			$insights[] = [
				'type'    => 'notice',
				'icon'    => 'info',
				'message' => __( 'Collect more search data to unlock actionable insights about user behavior.', 'forumax-pro' ),
			];
		}

		return $insights;
	}

	/**
	 * Create search log table.
	 *
	 * @return void
	 */
	private function create_search_log_table() {
		global $wpdb;
		$table_name      = $wpdb->prefix . 'frmx_search_logs';
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE IF NOT EXISTS {$table_name} (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			search_term varchar(255) NOT NULL,
			results_count int(11) NOT NULL DEFAULT 0,
			user_id bigint(20) UNSIGNED DEFAULT NULL,
			created_at datetime DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY search_term (search_term),
			KEY created_at (created_at),
			KEY results_count (results_count)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}
}
