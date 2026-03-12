<?php
/**
 * Contributors Metrics Trait for Analytics
 *
 * Handles the Contributors tab data and enhanced statistics.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

namespace Forumax_Pro\Admin\Analytics;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trait Contributors_Metrics
 *
 * Provides methods for contributors analytics data.
 *
 * @package Forumax_Pro\Admin\Analytics
 */
trait Contributors_Metrics {

	/**
	 * Get contributors tab data.
	 *
	 * @param string $start_date Start date.
	 * @param string $end_date   End date.
	 * @return array Contributors data.
	 */
	private function get_contributors_data( $start_date, $end_date ) {
		global $wpdb;

		// Top contributors (all time) with enhanced data.
		$top_contributors = $this->get_top_contributors( 10 );

		// Total unique contributors.
		$total_contributors = $wpdb->get_var(
			"SELECT COUNT(DISTINCT post_author) FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'"
		);

		// Contributors in period.
		$period_contributors = $wpdb->get_var(
			"SELECT COUNT(DISTINCT post_author) FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
			AND post_date >= '{$start_date}'"
		);

		// Total posts in period.
		$period_posts = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
			AND post_date >= '{$start_date}'"
		);

		// Avg posts per contributor.
		$avg_posts = $period_contributors > 0 ? round( $period_posts / $period_contributors, 1 ) : 0;

		// New contributors in period.
		$new_contributors = $wpdb->get_results(
			"SELECT DISTINCT post_author, MIN(post_date) as first_post
			FROM {$wpdb->posts} 
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish' 
			AND post_date >= '{$start_date}'
			GROUP BY post_author
			HAVING MIN(post_date) >= '{$start_date}'
			ORDER BY first_post DESC
			LIMIT 10"
		);

		// Contributor activity distribution.
		$activity_distribution = $wpdb->get_results(
			"SELECT 
				CASE 
					WHEN post_count = 1 THEN '1 post'
					WHEN post_count BETWEEN 2 AND 5 THEN '2-5 posts'
					WHEN post_count BETWEEN 6 AND 10 THEN '6-10 posts'
					WHEN post_count BETWEEN 11 AND 25 THEN '11-25 posts'
					ELSE '25+ posts'
				END as tier,
				COUNT(*) as user_count
			FROM (
				SELECT post_author, COUNT(*) as post_count
				FROM {$wpdb->posts}
				WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
				GROUP BY post_author
			) as counts
			GROUP BY tier
			ORDER BY FIELD(tier, '1 post', '2-5 posts', '6-10 posts', '11-25 posts', '25+ posts')"
		);

		// Most helpful (solved topics).
		$most_helpful = $wpdb->get_results(
			"SELECT p.post_author, COUNT(*) as solved_count
			FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
			WHERE p.post_type = 'reply' AND p.post_status = 'publish'
			AND pm.meta_key = '_bbp_reply_is_solution' AND pm.meta_value = '1'
			GROUP BY p.post_author
			ORDER BY solved_count DESC
			LIMIT 10"
		);

		// Most active this period (for comparison with all-time).
		$most_active_period = $wpdb->get_results(
			"SELECT post_author, COUNT(*) as post_count,
				SUM(CASE WHEN post_type = 'topic' THEN 1 ELSE 0 END) as topic_count,
				SUM(CASE WHEN post_type = 'reply' THEN 1 ELSE 0 END) as reply_count
			FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
			AND post_date >= '{$start_date}'
			GROUP BY post_author
			ORDER BY post_count DESC
			LIMIT 10"
		);



		// Reply-to-topic ratio leaders (high helpers).
		$reply_leaders = $wpdb->get_results(
			"SELECT post_author,
				SUM(CASE WHEN post_type = 'reply' THEN 1 ELSE 0 END) as reply_count,
				SUM(CASE WHEN post_type = 'topic' THEN 1 ELSE 0 END) as topic_count,
				COUNT(*) as total
			FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
			GROUP BY post_author
			HAVING reply_count > 5 AND topic_count > 0
			ORDER BY (reply_count / topic_count) DESC
			LIMIT 5"
		);

		// Contribution trend (daily for chart).
		$contribution_trend = $wpdb->get_results(
			"SELECT DATE(post_date) as date,
				COUNT(DISTINCT post_author) as contributors,
				COUNT(*) as posts
			FROM {$wpdb->posts}
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
			AND post_date >= '{$start_date}'
			GROUP BY DATE(post_date)
			ORDER BY date"
		);

		// Contributor growth (new contributors per period chunk).
		$mid_date = date( 'Y-m-d', strtotime( $start_date ) + ( ( strtotime( $end_date ) - strtotime( $start_date ) ) / 2 ) );
		
		$first_half_new = $wpdb->get_var(
			"SELECT COUNT(DISTINCT post_author) FROM (
				SELECT post_author, MIN(post_date) as first_post
				FROM {$wpdb->posts}
				WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
				GROUP BY post_author
				HAVING MIN(post_date) >= '{$start_date}' AND MIN(post_date) < '{$mid_date}'
			) as new_first"
		);

		$second_half_new = $wpdb->get_var(
			"SELECT COUNT(DISTINCT post_author) FROM (
				SELECT post_author, MIN(post_date) as first_post
				FROM {$wpdb->posts}
				WHERE post_type IN ('topic', 'reply') AND post_status = 'publish'
				GROUP BY post_author
				HAVING MIN(post_date) >= '{$mid_date}'
			) as new_second"
		);

		$growth_rate = $first_half_new > 0 
			? round( ( ( $second_half_new - $first_half_new ) / $first_half_new ) * 100, 1 )
			: ( $second_half_new > 0 ? 100 : 0 );

		// Generate badges for top contributors.
		$badges = $this->generate_contributor_badges( $top_contributors, $most_helpful );

		// Generate insights.
		$insights = $this->generate_contributor_insights(
			$total_contributors,
			count( $new_contributors ),
			$avg_posts,
			$growth_rate,
			$top_contributors
		);

		return [
			'top_contributors'      => $top_contributors,
			'total_contributors'    => (int) $total_contributors,
			'period_contributors'   => (int) $period_contributors,
			'period_posts'          => (int) $period_posts,
			'avg_posts'             => $avg_posts,
			'new_contributors'      => $new_contributors,
			'activity_distribution' => $activity_distribution,
			'most_helpful'          => $most_helpful,
			'most_active_period'    => $most_active_period,

			'reply_leaders'         => $reply_leaders,
			'contribution_trend'    => $contribution_trend,
			'growth_rate'           => $growth_rate,
			'badges'                => $badges,
			'insights'              => $insights,
		];
	}

	/**
	 * Generate badges for contributors.
	 *
	 * @param array $top_contributors Top contributors.
	 * @param array $most_helpful     Most helpful contributors.
	 * @return array Badges data keyed by user ID.
	 */
	private function generate_contributor_badges( $top_contributors, $most_helpful ) {
		$badges = [];

		// Top contributor badge.
		if ( ! empty( $top_contributors[0] ) ) {
			$badges[ $top_contributors[0]['id'] ][] = [
				'icon'  => '👑',
				'label' => __( 'Top Contributor', 'forumax-pro' ),
				'color' => 'gold',
			];
		}

		// Prolific writer (100+ posts).
		foreach ( $top_contributors as $c ) {
			if ( $c['total_posts'] >= 100 ) {
				$badges[ $c['id'] ][] = [
					'icon'  => '✍️',
					'label' => __( 'Prolific Writer', 'forumax-pro' ),
					'color' => 'purple',
				];
			}
			if ( $c['reply_count'] > $c['topic_count'] * 3 ) {
				$badges[ $c['id'] ][] = [
					'icon'  => '🤝',
					'label' => __( 'Community Helper', 'forumax-pro' ),
					'color' => 'blue',
				];
			}
		}

		// Problem solver badge.
		foreach ( $most_helpful as $h ) {
			if ( $h->solved_count >= 5 ) {
				$badges[ $h->post_author ][] = [
					'icon'  => '🏆',
					'label' => __( 'Problem Solver', 'forumax-pro' ),
					'color' => 'green',
				];
			}
		}

		return $badges;
	}

	/**
	 * Generate contributor insights.
	 *
	 * @param int   $total_contributors Total contributors.
	 * @param int   $new_count          New contributor count.
	 * @param float $avg_posts          Average posts per contributor.
	 * @param float $growth_rate        Growth rate.
	 * @param array $top_contributors   Top contributors.
	 * @return array Insights.
	 */
	private function generate_contributor_insights( $total_contributors, $new_count, $avg_posts, $growth_rate, $top_contributors ) {
		$insights = [];

		if ( $total_contributors > 0 ) {
			$insights[] = [
				'type'    => 'info',
				'icon'    => 'groups',
				'message' => sprintf(
					__( 'Your forum has %s contributors with an average of %s posts per active contributor.', 'forumax-pro' ),
					'<strong>' . number_format_i18n( $total_contributors ) . '</strong>',
					'<strong>' . $avg_posts . '</strong>'
				),
			];
		}

		if ( $new_count > 0 ) {
			$insights[] = [
				'type'    => 'success',
				'icon'    => 'star-filled',
				'message' => sprintf(
					__( 'Great news! %s new contributors joined during this period.', 'forumax-pro' ),
					'<strong>' . $new_count . '</strong>'
				),
			];
		}

		if ( $growth_rate > 20 ) {
			$insights[] = [
				'type'    => 'success',
				'icon'    => 'arrow-up-alt',
				'message' => sprintf(
					__( 'Contributor growth is up %s%% compared to the first half of this period!', 'forumax-pro' ),
					'<strong>' . $growth_rate . '</strong>'
				),
			];
		} elseif ( $growth_rate < -20 ) {
			$insights[] = [
				'type'    => 'warning',
				'icon'    => 'arrow-down-alt',
				'message' => __( 'Contributor growth has slowed. Consider engagement initiatives to attract new members.', 'forumax-pro' ),
			];
		}

		if ( ! empty( $top_contributors ) && $top_contributors[0]['total_posts'] > 50 ) {
			$insights[] = [
				'type'    => 'action',
				'icon'    => 'awards',
				'message' => sprintf(
					__( '%s is your champion contributor with %s total posts. Consider featuring them!', 'forumax-pro' ),
					'<strong>' . esc_html( $top_contributors[0]['name'] ) . '</strong>',
					number_format_i18n( $top_contributors[0]['total_posts'] )
				),
			];
		}

		return $insights;
	}

	/**
	 * Get top contributors.
	 *
	 * @param int $limit Number of contributors to retrieve.
	 * @return array Top contributors data.
	 */
	public function get_top_contributors( $limit = 5 ) {
		global $wpdb;

		$contributors = $wpdb->get_results( $wpdb->prepare(
			"SELECT post_author, COUNT(*) as post_count 
			FROM {$wpdb->posts} 
			WHERE post_type IN ('topic', 'reply') AND post_status = 'publish' 
			GROUP BY post_author 
			ORDER BY post_count DESC 
			LIMIT %d",
			$limit
		) );

		$top_contributors = [];

		foreach ( $contributors as $contributor ) {
			$user = get_userdata( $contributor->post_author );
			if ( $user ) {
				$topic_count = $wpdb->get_var( $wpdb->prepare(
					"SELECT COUNT(*) FROM {$wpdb->posts} 
					WHERE post_author = %d AND post_type = 'topic' AND post_status = 'publish'",
					$contributor->post_author
				) );

				$reply_count = $wpdb->get_var( $wpdb->prepare(
					"SELECT COUNT(*) FROM {$wpdb->posts} 
					WHERE post_author = %d AND post_type = 'reply' AND post_status = 'publish'",
					$contributor->post_author
				) );

				// Get solved count for this user.
				$solved_count = $wpdb->get_var( $wpdb->prepare(
					"SELECT COUNT(*) FROM {$wpdb->posts} p
					INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
					WHERE p.post_author = %d AND p.post_type = 'reply'
					AND pm.meta_key = '_bbp_reply_is_solution' AND pm.meta_value = '1'",
					$contributor->post_author
				) );

				// Get last activity.
				$last_activity = $wpdb->get_var( $wpdb->prepare(
					"SELECT MAX(post_date) FROM {$wpdb->posts}
					WHERE post_author = %d AND post_type IN ('topic', 'reply') AND post_status = 'publish'",
					$contributor->post_author
				) );

				$top_contributors[] = [
					'id'            => $contributor->post_author,
					'name'          => $user->display_name,
					'avatar'        => get_avatar_url( $contributor->post_author, [ 'size' => 64 ] ),
					'total_posts'   => (int) $contributor->post_count,
					'topic_count'   => (int) $topic_count,
					'reply_count'   => (int) $reply_count,
					'solved_count'  => (int) $solved_count,
					'last_activity' => $last_activity,
					'profile_url'   => bbp_get_user_profile_url( $contributor->post_author ),
				];
			}
		}

		return $top_contributors;
	}
}
