<?php
/**
 * Engagement Metrics Trait for Analytics
 *
 * Enhanced engagement tracking with user segments, peak times, and engagement scoring.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

namespace Forumax_Pro\Admin\Analytics;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trait Engagement_Metrics
 */
trait Engagement_Metrics {

	/**
	 * Get engagement tab data.
	 *
	 * @param string $start_date Start date.
	 * @param string $end_date   End date.
	 * @return array Engagement data.
	 */
	private function get_engagement_data( $start_date, $end_date ) {
		global $wpdb;

		$user_engagement = $this->get_user_engagement();
		$period_days     = ( strtotime( $end_date ) - strtotime( $start_date ) ) / 86400;
		$mid_date        = date( 'Y-m-d', strtotime( $start_date ) + ( $period_days / 2 ) * 86400 );

		$first_half_users = $wpdb->get_col(
			"SELECT DISTINCT post_author FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
			AND post_date >= '{$start_date}' AND post_date < '{$mid_date}'"
		);

		$retained_users = 0;
		if ( ! empty( $first_half_users ) ) {
			$user_ids       = implode( ',', array_map( 'intval', $first_half_users ) );
			$retained_users = $wpdb->get_var(
				"SELECT COUNT(DISTINCT post_author) FROM {$wpdb->posts}
				WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
				AND post_date >= '{$mid_date}' AND post_author IN ({$user_ids})"
			);
		}

		$retention_rate    = count( $first_half_users ) > 0 ? round( ( $retained_users / count( $first_half_users ) ) * 100, 1 ) : 0;
		$subscribed_topics = $wpdb->get_var( "SELECT COUNT(DISTINCT post_id) FROM {$wpdb->postmeta} WHERE meta_key = '_bbp_subscription'" );
		$subscribed_forums = $wpdb->get_var( "SELECT COUNT(DISTINCT post_id) FROM {$wpdb->postmeta} WHERE meta_key = '_bbp_forum_subscriptions'" );

		$user_growth = [];
		$current     = strtotime( $start_date );
		$end         = strtotime( $end_date );

		while ( $current <= $end ) {
			$day          = date( 'Y-m-d', $current );
			$new_users    = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->users} WHERE DATE(user_registered) = %s", $day ) );
			$active_users = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(DISTINCT post_author) FROM {$wpdb->posts} WHERE post_type IN ('topic', 'reply') AND post_status = 'publish' AND DATE(post_date) = %s", $day ) );

			$user_growth[] = [
				'date'         => date( 'M d', $current ),
				'new_users'    => (int) $new_users,
				'active_users' => (int) $active_users,
			];
			$current = strtotime( '+1 day', $current );
		}

		$total_votes = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key LIKE '%_vote%' OR meta_key LIKE '%_like%'" );

		// Enhanced metrics.
		$engagement_score   = $this->calculate_engagement_score( $user_engagement, $retention_rate );
		$user_segments      = $this->get_user_segments();
		$peak_activity      = $this->get_peak_activity();
		$top_engaged_users  = $this->get_top_engaged_users( 5 );
		$activity_breakdown = $this->get_activity_breakdown();

		// Generate insights.
		$insights = $this->generate_engagement_insights( $user_engagement, $retention_rate, $engagement_score, $user_segments );

		return [
			'user_engagement'    => $user_engagement,
			'retention_rate'     => $retention_rate,
			'subscribed_topics'  => (int) $subscribed_topics,
			'subscribed_forums'  => (int) $subscribed_forums,
			'user_growth'        => $user_growth,
			'total_votes'        => (int) $total_votes,
			'engagement_score'   => $engagement_score,
			'user_segments'      => $user_segments,
			'peak_activity'      => $peak_activity,
			'top_engaged_users'  => $top_engaged_users,
			'activity_breakdown' => $activity_breakdown,
			'insights'           => $insights,
		];
	}

	/**
	 * Calculate engagement score (0-100).
	 *
	 * @param array $engagement    User engagement data.
	 * @param float $retention     Retention rate.
	 * @return array Engagement score data.
	 */
	private function calculate_engagement_score( $engagement, $retention ) {
		$score = 0;

		// Active users ratio (30 pts max).
		$total_users = count_users();
		$total_count = $total_users['total_users'] ?? 1;
		$active_ratio = ( $engagement['active_users'] ?? 0 ) / max( 1, $total_count );
		$score += min( 30, $active_ratio * 300 );

		// Retention rate (25 pts max).
		$score += min( 25, $retention * 0.25 );

		// Returning users (20 pts max).
		$return_ratio = ( $engagement['returning_users'] ?? 0 ) / max( 1, $total_count );
		$score += min( 20, $return_ratio * 200 );

		// Posts per user (15 pts max).
		$avg_posts = $engagement['avg_posts_per_user'] ?? 0;
		$score += min( 15, $avg_posts * 3 );

		// New users (10 pts max).
		$new_ratio = ( $engagement['new_users'] ?? 0 ) / 30; // Normalized to ~1 per day.
		$score += min( 10, $new_ratio * 10 );

		$score = min( 100, max( 0, round( $score ) ) );

		// Grade determination.
		if ( $score >= 80 ) {
			$grade = 'A';
			$label = __( 'Thriving', 'forumax-pro' );
			$color = 'success';
		} elseif ( $score >= 60 ) {
			$grade = 'B';
			$label = __( 'Growing', 'forumax-pro' );
			$color = 'info';
		} elseif ( $score >= 40 ) {
			$grade = 'C';
			$label = __( 'Developing', 'forumax-pro' );
			$color = 'warning';
		} else {
			$grade = 'D';
			$label = __( 'Needs Attention', 'forumax-pro' );
			$color = 'danger';
		}

		return [
			'score' => $score,
			'grade' => $grade,
			'label' => $label,
			'color' => $color,
		];
	}

	/**
	 * Get user segments based on activity.
	 *
	 * @return array User segment counts.
	 */
	private function get_user_segments() {
		global $wpdb;

		// Power users: 10+ posts in 30 days.
		$power = $wpdb->get_var(
			"SELECT COUNT(DISTINCT post_author) FROM (
				SELECT post_author, COUNT(*) as cnt FROM {$wpdb->posts}
				WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
				AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
				GROUP BY post_author HAVING cnt >= 10
			) as power_users"
		);

		// Regular users: 3-9 posts in 30 days.
		$regular = $wpdb->get_var(
			"SELECT COUNT(DISTINCT post_author) FROM (
				SELECT post_author, COUNT(*) as cnt FROM {$wpdb->posts}
				WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
				AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
				GROUP BY post_author HAVING cnt BETWEEN 3 AND 9
			) as regular_users"
		);

		// Casual users: 1-2 posts in 30 days.
		$casual = $wpdb->get_var(
			"SELECT COUNT(DISTINCT post_author) FROM (
				SELECT post_author, COUNT(*) as cnt FROM {$wpdb->posts}
				WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
				AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
				GROUP BY post_author HAVING cnt BETWEEN 1 AND 2
			) as casual_users"
		);

		// Dormant: Active 30-90 days ago but not in last 30 days.
		$dormant = $wpdb->get_var(
			"SELECT COUNT(DISTINCT old.post_author) FROM (
				SELECT DISTINCT post_author FROM {$wpdb->posts}
				WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
				AND post_date BETWEEN DATE_SUB(NOW(), INTERVAL 90 DAY) AND DATE_SUB(NOW(), INTERVAL 30 DAY)
			) as old
			LEFT JOIN (
				SELECT DISTINCT post_author FROM {$wpdb->posts}
				WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
				AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
			) as recent ON old.post_author = recent.post_author
			WHERE recent.post_author IS NULL"
		);

		$total = (int) $power + (int) $regular + (int) $casual;

		return [
			'power'   => (int) $power,
			'regular' => (int) $regular,
			'casual'  => (int) $casual,
			'dormant' => (int) $dormant,
			'total_active' => $total,
			'pct' => [
				'power'   => $total > 0 ? round( ( (int) $power / $total ) * 100, 1 ) : 0,
				'regular' => $total > 0 ? round( ( (int) $regular / $total ) * 100, 1 ) : 0,
				'casual'  => $total > 0 ? round( ( (int) $casual / $total ) * 100, 1 ) : 0,
			],
		];
	}

	/**
	 * Get peak activity times.
	 *
	 * @return array Peak activity data.
	 */
	private function get_peak_activity() {
		global $wpdb;

		// Hourly distribution.
		$hourly = $wpdb->get_results(
			"SELECT HOUR(post_date) as hour, COUNT(*) as count
			FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
			AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
			GROUP BY HOUR(post_date)
			ORDER BY hour"
		);

		$hourly_data = array_fill( 0, 24, 0 );
		$max_hourly  = 0;
		foreach ( $hourly as $row ) {
			$hourly_data[ (int) $row->hour ] = (int) $row->count;
			$max_hourly = max( $max_hourly, (int) $row->count );
		}

		// Find peak hour.
		$peak_hour = array_search( max( $hourly_data ), $hourly_data );

		// Daily distribution.
		$daily = $wpdb->get_results(
			"SELECT DAYOFWEEK(post_date) as day, COUNT(*) as count
			FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
			AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
			GROUP BY DAYOFWEEK(post_date)
			ORDER BY day"
		);

		$day_names  = [ '', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat' ];
		$daily_data = [];
		$max_daily  = 0;
		foreach ( $daily as $row ) {
			$daily_data[ $day_names[ (int) $row->day ] ] = (int) $row->count;
			$max_daily = max( $max_daily, (int) $row->count );
		}

		// Find peak day.
		$peak_day = ! empty( $daily_data ) ? array_search( max( $daily_data ), $daily_data ) : 'N/A';

		return [
			'hourly'     => $hourly_data,
			'daily'      => $daily_data,
			'peak_hour'  => $peak_hour,
			'peak_day'   => $peak_day,
			'max_hourly' => $max_hourly,
			'max_daily'  => $max_daily,
		];
	}

	/**
	 * Get top engaged users.
	 *
	 * @param int $limit Number of users.
	 * @return array Top users.
	 */
	private function get_top_engaged_users( $limit = 5 ) {
		global $wpdb;

		return $wpdb->get_results( $wpdb->prepare(
			"SELECT post_author as user_id,
				COUNT(*) as total_posts,
				SUM(CASE WHEN post_type = 'topic' THEN 1 ELSE 0 END) as topics,
				SUM(CASE WHEN post_type = 'reply' THEN 1 ELSE 0 END) as replies
			FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
			AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
			GROUP BY post_author
			ORDER BY total_posts DESC
			LIMIT %d",
			$limit
		) );
	}

	/**
	 * Get activity breakdown (topics vs replies).
	 *
	 * @return array Activity breakdown.
	 */
	private function get_activity_breakdown() {
		global $wpdb;

		$topics = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts}
			WHERE post_type = 'topic' AND post_status = 'publish'
			AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
		);

		$replies = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts}
			WHERE post_type = 'reply' AND post_status = 'publish'
			AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
		);

		$total = (int) $topics + (int) $replies;

		return [
			'topics'  => (int) $topics,
			'replies' => (int) $replies,
			'total'   => $total,
			'ratio'   => $topics > 0 ? round( (int) $replies / (int) $topics, 1 ) : 0,
			'pct'     => [
				'topics'  => $total > 0 ? round( ( (int) $topics / $total ) * 100, 1 ) : 0,
				'replies' => $total > 0 ? round( ( (int) $replies / $total ) * 100, 1 ) : 0,
			],
		];
	}

	/**
	 * Generate engagement insights.
	 *
	 * @param array $engagement User engagement.
	 * @param float $retention  Retention rate.
	 * @param array $score      Engagement score.
	 * @param array $segments   User segments.
	 * @return array Insights.
	 */
	private function generate_engagement_insights( $engagement, $retention, $score, $segments ) {
		$insights = [];

		// Power users insight.
		if ( $segments['power'] > 0 ) {
			$insights[] = [
				'type'    => 'success',
				'icon'    => 'star-filled',
				'message' => sprintf(
					__( 'You have %s power users (10+ posts/month) driving community engagement!', 'forumax-pro' ),
					'<strong>' . number_format_i18n( $segments['power'] ) . '</strong>'
				),
			];
		}

		// Dormant users warning.
		if ( $segments['dormant'] > 5 ) {
			$insights[] = [
				'type'    => 'warning',
				'icon'    => 'backup',
				'message' => sprintf(
					__( '%s users became inactive in the last month. Consider re-engagement campaigns.', 'forumax-pro' ),
					'<strong>' . number_format_i18n( $segments['dormant'] ) . '</strong>'
				),
			];
		}

		// Retention insight.
		if ( $retention >= 50 ) {
			$insights[] = [
				'type'    => 'success',
				'icon'    => 'update',
				'message' => sprintf(
					__( 'Great retention! %s%% of users return to contribute again.', 'forumax-pro' ),
					'<strong>' . $retention . '</strong>'
				),
			];
		} elseif ( $retention < 25 && $retention > 0 ) {
			$insights[] = [
				'type'    => 'action',
				'icon'    => 'megaphone',
				'message' => __( 'Low retention rate. Enable email notifications and consider gamification features.', 'forumax-pro' ),
			];
		}

		// New user growth.
		if ( ( $engagement['new_users'] ?? 0 ) > 10 ) {
			$insights[] = [
				'type'    => 'success',
				'icon'    => 'groups',
				'message' => sprintf(
					__( 'Strong growth! %s new users joined in the last 30 days.', 'forumax-pro' ),
					'<strong>' . number_format_i18n( $engagement['new_users'] ) . '</strong>'
				),
			];
		}

		return $insights;
	}

	/**
	 * Get user engagement metrics.
	 *
	 * @return array User engagement data.
	 */
	public function get_user_engagement() {
		global $wpdb;

		$active_users = $wpdb->get_var(
			"SELECT COUNT(DISTINCT post_author) FROM {$wpdb->posts} 
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish' 
			AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
		);

		$new_users = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->users} WHERE user_registered >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
		);

		$total_posts        = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'" );
		$total_users        = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->users}" );
		$avg_posts_per_user = $total_users > 0 ? round( $total_posts / $total_users, 1 ) : 0;

		$returning_users = $wpdb->get_var(
			"SELECT COUNT(*) FROM (
				SELECT post_author FROM {$wpdb->posts} 
				WHERE post_type = 'topic' AND post_status = 'publish' 
				GROUP BY post_author HAVING COUNT(*) > 1
			) as returning"
		);

		return [
			'active_users'       => (int) $active_users,
			'new_users'          => (int) $new_users,
			'avg_posts_per_user' => $avg_posts_per_user,
			'returning_users'    => (int) $returning_users,
			'total_users'        => (int) $total_users,
		];
	}
}
