<?php
/**
 * Activity Metrics Trait for Analytics
 *
 * Handles the Activity tab data and statistics.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

namespace Forumax_Pro\Admin\Analytics;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trait Activity_Metrics
 *
 * Provides methods for activity analytics data.
 *
 * @package Forumax_Pro\Admin\Analytics
 */
trait Activity_Metrics {

	/**
	 * Get activity tab data.
	 *
	 * @param string $start_date Start date.
	 * @param string $end_date   End date.
	 * @return array Activity data.
	 */
	private function get_activity_data( $start_date, $end_date ) {
		global $wpdb;

		// Daily activity breakdown.
		$daily_activity = $this->get_activity_trends( $start_date, $end_date );

		// Weekly summary.
		$weekly_topics = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} 
			WHERE post_type = 'topic' 
			AND post_status = 'publish' 
			AND post_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
		);

		$weekly_replies = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} 
			WHERE post_type = 'reply' 
			AND post_status = 'publish' 
			AND post_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
		);

		// Previous week for comparison.
		$prev_weekly_topics = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} 
			WHERE post_type = 'topic' 
			AND post_status = 'publish' 
			AND post_date >= DATE_SUB(NOW(), INTERVAL 14 DAY)
			AND post_date < DATE_SUB(NOW(), INTERVAL 7 DAY)"
		);

		$prev_weekly_replies = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} 
			WHERE post_type = 'reply' 
			AND post_status = 'publish' 
			AND post_date >= DATE_SUB(NOW(), INTERVAL 14 DAY)
			AND post_date < DATE_SUB(NOW(), INTERVAL 7 DAY)"
		);

		// Calculate growth percentages.
		$topics_growth = $prev_weekly_topics > 0
			? round( ( ( $weekly_topics - $prev_weekly_topics ) / $prev_weekly_topics ) * 100, 1 )
			: ( $weekly_topics > 0 ? 100 : 0 );

		$replies_growth = $prev_weekly_replies > 0
			? round( ( ( $weekly_replies - $prev_weekly_replies ) / $prev_weekly_replies ) * 100, 1 )
			: ( $weekly_replies > 0 ? 100 : 0 );

		// Today's activity.
		$today_topics = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} 
			WHERE post_type = 'topic' 
			AND post_status = 'publish' 
			AND DATE(post_date) = CURDATE()"
		);

		$today_replies = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} 
			WHERE post_type = 'reply' 
			AND post_status = 'publish' 
			AND DATE(post_date) = CURDATE()"
		);

		// Monthly totals.
		$monthly_topics = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} 
			WHERE post_type = 'topic' 
			AND post_status = 'publish' 
			AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
		);

		$monthly_replies = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} 
			WHERE post_type = 'reply' 
			AND post_status = 'publish' 
			AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
		);

		// Peak hours analysis.
		$peak_hours = $wpdb->get_results(
			"SELECT HOUR(post_date) as hour, COUNT(*) as count 
			FROM {$wpdb->posts} 
			WHERE post_type IN ('topic', 'reply') 
			AND post_status = 'publish' 
			AND post_date >= '{$start_date}'
			GROUP BY HOUR(post_date) 
			ORDER BY hour"
		);

		// Find the busiest hour.
		$busiest_hour       = 0;
		$busiest_hour_count = 0;
		foreach ( $peak_hours as $hour ) {
			if ( (int) $hour->count > $busiest_hour_count ) {
				$busiest_hour       = (int) $hour->hour;
				$busiest_hour_count = (int) $hour->count;
			}
		}

		// Day of week analysis.
		$day_of_week = $wpdb->get_results(
			"SELECT DAYOFWEEK(post_date) as day, COUNT(*) as count 
			FROM {$wpdb->posts} 
			WHERE post_type IN ('topic', 'reply') 
			AND post_status = 'publish' 
			AND post_date >= '{$start_date}'
			GROUP BY DAYOFWEEK(post_date) 
			ORDER BY day"
		);

		// Find the busiest day.
		$busiest_day       = 1;
		$busiest_day_count = 0;
		foreach ( $day_of_week as $day ) {
			if ( (int) $day->count > $busiest_day_count ) {
				$busiest_day       = (int) $day->day;
				$busiest_day_count = (int) $day->count;
			}
		}

		// Activity by forum.
		$activity_by_forum = $wpdb->get_results(
			"SELECT 
				f.ID as forum_id,
				f.post_title as forum_title,
				COUNT(CASE WHEN p.post_type = 'topic' THEN 1 END) as topic_count,
				COUNT(CASE WHEN p.post_type = 'reply' THEN 1 END) as reply_count,
				COUNT(*) as total_count
			FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->posts} f ON (
				(p.post_type = 'topic' AND p.post_parent = f.ID) OR
				(p.post_type = 'reply' AND p.post_parent IN (SELECT ID FROM {$wpdb->posts} WHERE post_parent = f.ID AND post_type = 'topic'))
			)
			WHERE p.post_type IN ('topic', 'reply')
			AND p.post_status = 'publish'
			AND f.post_type = 'forum'
			AND p.post_date >= '{$start_date}'
			GROUP BY f.ID, f.post_title
			ORDER BY total_count DESC
			LIMIT 10"
		);

		// Most active users in period.
		$most_active_users = $wpdb->get_results(
			"SELECT post_author, COUNT(*) as post_count
			FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply')
			AND post_status = 'publish'
			AND post_date >= '{$start_date}'
			GROUP BY post_author
			ORDER BY post_count DESC
			LIMIT 5"
		);

		// Heatmap data (hour x day).
		$heatmap_data = $wpdb->get_results(
			"SELECT 
				DAYOFWEEK(post_date) as day,
				HOUR(post_date) as hour,
				COUNT(*) as count
			FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply')
			AND post_status = 'publish'
			AND post_date >= '{$start_date}'
			GROUP BY DAYOFWEEK(post_date), HOUR(post_date)
			ORDER BY day, hour"
		);

		// Recent activity feed.
		$recent_activity = new \WP_Query( [
			'post_type'      => [ 'topic', 'reply' ],
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'orderby'        => 'date',
			'order'          => 'DESC',
		] );

		// Average daily posts.
		$period_days           = max( 1, ( strtotime( $end_date ) - strtotime( $start_date ) ) / 86400 );
		$total_posts_in_period = array_sum( $daily_activity['topics'] ?? [] ) + array_sum( $daily_activity['replies'] ?? [] );
		$avg_daily_posts       = round( $total_posts_in_period / $period_days, 1 );

		return [
			'daily'              => $daily_activity,
			'weekly_topics'      => (int) $weekly_topics,
			'weekly_replies'     => (int) $weekly_replies,
			'topics_growth'      => $topics_growth,
			'replies_growth'     => $replies_growth,
			'today_topics'       => (int) $today_topics,
			'today_replies'      => (int) $today_replies,
			'monthly_topics'     => (int) $monthly_topics,
			'monthly_replies'    => (int) $monthly_replies,
			'peak_hours'         => $peak_hours,
			'busiest_hour'       => $busiest_hour,
			'busiest_hour_count' => $busiest_hour_count,
			'day_of_week'        => $day_of_week,
			'busiest_day'        => $busiest_day,
			'busiest_day_count'  => $busiest_day_count,
			'activity_by_forum'  => $activity_by_forum,
			'most_active_users'  => $most_active_users,
			'heatmap_data'       => $heatmap_data,
			'recent_activity'    => $recent_activity,
			'avg_daily_posts'    => $avg_daily_posts,
		];
	}

	/**
	 * Get activity trends data for charts.
	 *
	 * @param string $start_date Start date.
	 * @param string $end_date   End date.
	 * @return array Activity trends data.
	 */
	public function get_activity_trends( $start_date, $end_date ) {
		global $wpdb;

		$topics_data  = [];
		$replies_data = [];
		$labels       = [];

		$current = strtotime( $start_date );
		$end     = strtotime( $end_date );

		while ( $current <= $end ) {
			$day      = date( 'Y-m-d', $current );
			$labels[] = date( 'M d', $current );

			// Count topics for this day.
			$topics_count = $wpdb->get_var( $wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->posts} 
				WHERE post_type = 'topic' 
				AND post_status = 'publish' 
				AND DATE(post_date) = %s",
				$day
			) );

			// Count replies for this day.
			$replies_count = $wpdb->get_var( $wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->posts} 
				WHERE post_type = 'reply' 
				AND post_status = 'publish' 
				AND DATE(post_date) = %s",
				$day
			) );

			$topics_data[]  = (int) $topics_count;
			$replies_data[] = (int) $replies_count;

			$current = strtotime( '+1 day', $current );
		}

		return [
			'labels'  => $labels,
			'topics'  => $topics_data,
			'replies' => $replies_data,
		];
	}
}
