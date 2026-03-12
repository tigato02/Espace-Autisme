<?php
/**
 * Resolution Metrics Trait for Analytics
 *
 * Enhanced resolution tracking with response times, urgency levels, and insights.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

namespace Forumax_Pro\Admin\Analytics;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trait Resolution_Metrics
 */
trait Resolution_Metrics {

	/**
	 * Get resolution tab data.
	 *
	 * @param string $start_date Start date.
	 * @param string $end_date   End date.
	 * @return array Resolution data.
	 */
	private function get_resolution_data( $start_date, $end_date ) {
		global $wpdb;

		$resolution_stats = $this->get_resolution_stats();
		$resolution_trend = [];
		$current          = strtotime( $start_date );
		$end              = strtotime( $end_date );

		// Fetch solved counts grouped by date.
		$solved_results = $wpdb->get_results( $wpdb->prepare(
			"SELECT DATE(p.post_modified) as date, COUNT(*) as count
			FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
			WHERE p.post_type = 'topic'
			AND pm.meta_key = '_bbp_topic_is_solved'
			AND pm.meta_value = '1'
			AND DATE(p.post_modified) >= %s
			AND DATE(p.post_modified) <= %s
			GROUP BY DATE(p.post_modified)",
			date( 'Y-m-d', $current ),
			date( 'Y-m-d', $end )
		) );

		$solved_counts = [];
		foreach ( $solved_results as $row ) {
			$solved_counts[ $row->date ] = (int) $row->count;
		}

		// Fetch new topics counts grouped by date.
		$new_results = $wpdb->get_results( $wpdb->prepare(
			"SELECT DATE(post_date) as date, COUNT(*) as count
			FROM {$wpdb->posts}
			WHERE post_type = 'topic' AND post_status = 'publish'
			AND DATE(post_date) >= %s
			AND DATE(post_date) <= %s
			GROUP BY DATE(post_date)",
			date( 'Y-m-d', $current ),
			date( 'Y-m-d', $end )
		) );

		$new_counts = [];
		foreach ( $new_results as $row ) {
			$new_counts[ $row->date ] = (int) $row->count;
		}

		while ( $current <= $end ) {
			$day = date( 'Y-m-d', $current );

			$resolution_trend[] = [
				'date'   => date( 'M d', $current ),
				'solved' => isset( $solved_counts[ $day ] ) ? $solved_counts[ $day ] : 0,
				'new'    => isset( $new_counts[ $day ] ) ? $new_counts[ $day ] : 0,
			];
			$current = strtotime( '+1 day', $current );
		}

		// Awaiting response with urgency levels.
		$awaiting_response = new \WP_Query( [
			'post_type'      => 'topic',
			'post_status'    => 'publish',
			'posts_per_page' => 15,
			'meta_query'     => [
				'relation' => 'AND',
				[ 'key' => '_bbp_reply_count', 'value' => 0, 'compare' => '=', 'type' => 'NUMERIC' ],
				[
					'relation' => 'OR',
					[ 'key' => '_bbp_topic_is_solved', 'compare' => 'NOT EXISTS' ],
					[ 'key' => '_bbp_topic_is_solved', 'value' => '', 'compare' => '=' ],
				],
			],
			'orderby' => 'date',
			'order'   => 'ASC',
		] );

		$avg_response_time   = $this->calculate_avg_response_time();
		$response_time_raw   = $this->get_response_time_seconds();
		$resolution_by_forum = [];
		$forums              = get_posts( [ 'post_type' => 'forum', 'post_status' => 'publish', 'posts_per_page' => -1 ] );

		// Get total topics by forum.
		$total_topics_by_forum = $wpdb->get_results(
			"SELECT post_parent as forum_id, COUNT(*) as count
			FROM {$wpdb->posts}
			WHERE post_type = 'topic' AND post_status = 'publish'
			GROUP BY post_parent",
			OBJECT_K
		);

		// Get solved topics by forum.
		$solved_topics_by_forum = $wpdb->get_results(
			"SELECT p.post_parent as forum_id, COUNT(*) as count
			FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
			WHERE p.post_type = 'topic' AND p.post_status = 'publish'
			AND pm.meta_key = '_bbp_topic_is_solved' AND pm.meta_value = '1'
			GROUP BY p.post_parent",
			OBJECT_K
		);

		foreach ( $forums as $forum ) {
			$total_topics  = isset( $total_topics_by_forum[ $forum->ID ] ) ? (int) $total_topics_by_forum[ $forum->ID ]->count : 0;
			$solved_topics = isset( $solved_topics_by_forum[ $forum->ID ] ) ? (int) $solved_topics_by_forum[ $forum->ID ]->count : 0;

			if ( $total_topics > 0 ) {
				$resolution_by_forum[] = [
					'id'             => $forum->ID,
					'title'          => $forum->post_title,
					'total'          => $total_topics,
					'solved'         => $solved_topics,
					'resolution_pct' => round( ( $solved_topics / $total_topics ) * 100, 1 ),
				];
			}
		}

		usort( $resolution_by_forum, fn( $a, $b ) => $b['resolution_pct'] - $a['resolution_pct'] );

		// Top problem solvers.
		$top_solvers = $wpdb->get_results(
			"SELECT p.post_author, COUNT(*) as solved_count
			FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
			WHERE p.post_type = 'reply' AND p.post_status = 'publish'
			AND pm.meta_key = '_bbp_reply_is_solution' AND pm.meta_value = '1'
			GROUP BY p.post_author
			ORDER BY solved_count DESC
			LIMIT 5"
		);

		// Resolution time breakdown.
		$time_breakdown = $this->get_resolution_time_breakdown();

		// Health score (0-100).
		$health_score = $this->calculate_health_score( $resolution_stats, $response_time_raw );

		// Recently resolved (quick wins showcase).
		$recently_resolved = new \WP_Query( [
			'post_type'      => 'topic',
			'posts_per_page' => 5,
			'meta_query'     => [
				[ 'key' => '_bbp_topic_is_solved', 'value' => '1', 'compare' => '=' ],
			],
			'orderby'        => 'modified',
			'order'          => 'DESC',
		] );

		// Generate insights.
		$insights = $this->generate_resolution_insights( $resolution_stats, $response_time_raw, $health_score );

		return [
			'stats'              => $resolution_stats,
			'trend'              => $resolution_trend,
			'awaiting_response'  => $awaiting_response,
			'avg_response_time'  => $avg_response_time,
			'response_time_raw'  => $response_time_raw,
			'by_forum'           => $resolution_by_forum,
			'top_solvers'        => $top_solvers,
			'time_breakdown'     => $time_breakdown,
			'health_score'       => $health_score,
			'recently_resolved'  => $recently_resolved,
			'insights'           => $insights,
		];
	}

	/**
	 * Get raw response time in seconds.
	 *
	 * @return int Average response time in seconds.
	 */
	private function get_response_time_seconds() {
		global $wpdb;

		$response_times = $wpdb->get_results(
			"SELECT t.ID as topic_id, t.post_date as topic_date, MIN(r.post_date) as first_reply_date
			FROM {$wpdb->posts} t
			INNER JOIN {$wpdb->posts} r ON r.post_parent = t.ID
			WHERE t.post_type = 'topic' AND t.post_status = 'publish'
			AND r.post_type = 'reply' AND r.post_status = 'publish'
			GROUP BY t.ID LIMIT 200"
		);

		if ( empty( $response_times ) ) {
			return 0;
		}

		$total_seconds = 0;
		$count         = 0;

		foreach ( $response_times as $rt ) {
			$diff = strtotime( $rt->first_reply_date ) - strtotime( $rt->topic_date );
			if ( $diff > 0 ) {
				$total_seconds += $diff;
				$count++;
			}
		}

		return $count > 0 ? round( $total_seconds / $count ) : 0;
	}

	/**
	 * Get resolution time breakdown.
	 *
	 * @return array Time breakdown categories.
	 */
	private function get_resolution_time_breakdown() {
		global $wpdb;

		// Get resolved topics with their resolution times.
		$resolved = $wpdb->get_results(
			"SELECT t.ID, t.post_date, t.post_modified,
				TIMESTAMPDIFF(HOUR, t.post_date, t.post_modified) as hours_to_resolve
			FROM {$wpdb->posts} t
			INNER JOIN {$wpdb->postmeta} pm ON t.ID = pm.post_id
			WHERE t.post_type = 'topic' AND t.post_status = 'publish'
			AND pm.meta_key = '_bbp_topic_is_solved' AND pm.meta_value = '1'
			LIMIT 500"
		);

		$breakdown = [
			'within_1h'   => 0,
			'within_24h'  => 0,
			'within_week' => 0,
			'over_week'   => 0,
		];

		foreach ( $resolved as $topic ) {
			$hours = (int) $topic->hours_to_resolve;
			if ( $hours <= 1 ) {
				$breakdown['within_1h']++;
			} elseif ( $hours <= 24 ) {
				$breakdown['within_24h']++;
			} elseif ( $hours <= 168 ) { // 7 days.
				$breakdown['within_week']++;
			} else {
				$breakdown['over_week']++;
			}
		}

		$total = array_sum( $breakdown );
		
		return [
			'counts' => $breakdown,
			'percentages' => [
				'within_1h'   => $total > 0 ? round( ( $breakdown['within_1h'] / $total ) * 100, 1 ) : 0,
				'within_24h'  => $total > 0 ? round( ( $breakdown['within_24h'] / $total ) * 100, 1 ) : 0,
				'within_week' => $total > 0 ? round( ( $breakdown['within_week'] / $total ) * 100, 1 ) : 0,
				'over_week'   => $total > 0 ? round( ( $breakdown['over_week'] / $total ) * 100, 1 ) : 0,
			],
			'total' => $total,
		];
	}

	/**
	 * Calculate forum health score.
	 *
	 * @param array $stats        Resolution stats.
	 * @param int   $response_sec Response time in seconds.
	 * @return array Health score data.
	 */
	private function calculate_health_score( $stats, $response_sec ) {
		$score = 0;

		// Resolution rate contributes 40 points max.
		$resolution_score = min( 40, ( $stats['solved_pct'] ?? 0 ) * 0.4 );
		$score += $resolution_score;

		// Response time contributes 30 points max.
		// < 1hr = 30pts, 1-6hr = 25pts, 6-24hr = 15pts, > 24hr = 5pts.
		if ( $response_sec > 0 ) {
			if ( $response_sec <= 3600 ) {
				$score += 30;
			} elseif ( $response_sec <= 21600 ) {
				$score += 25;
			} elseif ( $response_sec <= 86400 ) {
				$score += 15;
			} else {
				$score += 5;
			}
		}

		// Low unanswered rate contributes 30 points max.
		$unanswered_score = max( 0, 30 - ( ( $stats['no_reply_pct'] ?? 0 ) * 0.5 ) );
		$score += $unanswered_score;

		$score = min( 100, max( 0, round( $score ) ) );

		// Determine grade.
		if ( $score >= 80 ) {
			$grade = 'A';
			$label = __( 'Excellent', 'forumax-pro' );
			$color = 'success';
		} elseif ( $score >= 60 ) {
			$grade = 'B';
			$label = __( 'Good', 'forumax-pro' );
			$color = 'info';
		} elseif ( $score >= 40 ) {
			$grade = 'C';
			$label = __( 'Fair', 'forumax-pro' );
			$color = 'warning';
		} else {
			$grade = 'D';
			$label = __( 'Needs Work', 'forumax-pro' );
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
	 * Generate resolution insights.
	 *
	 * @param array $stats         Stats.
	 * @param int   $response_time Response time seconds.
	 * @param array $health        Health score.
	 * @return array Insights.
	 */
	private function generate_resolution_insights( $stats, $response_time, $health ) {
		$insights = [];

		// High resolution rate.
		if ( ( $stats['solved_pct'] ?? 0 ) >= 70 ) {
			$insights[] = [
				'type'    => 'success',
				'icon'    => 'yes-alt',
				'message' => sprintf(
					__( 'Excellent! Your forum has a %s%% resolution rate - your community is effectively finding solutions.', 'forumax-pro' ),
					'<strong>' . $stats['solved_pct'] . '</strong>'
				),
			];
		} elseif ( ( $stats['solved_pct'] ?? 0 ) < 30 ) {
			$insights[] = [
				'type'    => 'warning',
				'icon'    => 'warning',
				'message' => __( 'Your resolution rate is below 30%. Consider encouraging users to mark topics as solved when issues are resolved.', 'forumax-pro' ),
			];
		}

		// Response time insights.
		if ( $response_time > 0 && $response_time <= 3600 ) {
			$insights[] = [
				'type'    => 'success',
				'icon'    => 'clock',
				'message' => __( 'Great response time! Most topics get a reply within an hour.', 'forumax-pro' ),
			];
		} elseif ( $response_time > 86400 ) {
			$insights[] = [
				'type'    => 'action',
				'icon'    => 'megaphone',
				'message' => __( 'Average response time is over 24 hours. Consider recruiting moderators or enabling email notifications.', 'forumax-pro' ),
			];
		}

		// Unanswered topics.
		if ( ( $stats['no_replies'] ?? 0 ) > 10 ) {
			$insights[] = [
				'type'    => 'warning',
				'icon'    => 'editor-help',
				'message' => sprintf(
					__( 'You have %s topics with no replies. These users need help!', 'forumax-pro' ),
					'<strong>' . number_format_i18n( $stats['no_replies'] ) . '</strong>'
				),
			];
		}

		return $insights;
	}

	/**
	 * Calculate average response time.
	 *
	 * @return string Formatted response time.
	 */
	private function calculate_avg_response_time() {
		$avg_seconds = $this->get_response_time_seconds();

		if ( 0 === $avg_seconds ) {
			return __( 'N/A', 'forumax-pro' );
		}

		if ( $avg_seconds < 3600 ) {
			return sprintf( __( '%d min', 'forumax-pro' ), round( $avg_seconds / 60 ) );
		} elseif ( $avg_seconds < 86400 ) {
			$hours = round( $avg_seconds / 3600 );
			return sprintf( _n( '%d hour', '%d hours', $hours, 'forumax-pro' ), $hours );
		}
		$days = round( $avg_seconds / 86400 );
		return sprintf( _n( '%d day', '%d days', $days, 'forumax-pro' ), $days );
	}

	/**
	 * Get resolution statistics.
	 *
	 * @return array Resolution stats.
	 */
	public function get_resolution_stats() {
		global $wpdb;

		// Total published topics (including closed).
		$total = (int) $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} 
			WHERE post_type = 'topic' 
			AND post_status IN ('publish', 'closed')"
		);

		// Solved topics (topics with _bbp_topic_is_solved = '1').
		$solved = (int) $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
			WHERE p.post_type = 'topic'
			AND p.post_status IN ('publish', 'closed')
			AND pm.meta_key = '_bbp_topic_is_solved'
			AND pm.meta_value = '1'"
		);

		// All closed topics (regardless of solved status).
		$all_closed = (int) $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts}
			WHERE post_type = 'topic'
			AND post_status = 'closed'"
		);

		// Closed topics that ARE solved.
		$closed_and_solved = (int) $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
			WHERE p.post_type = 'topic'
			AND p.post_status = 'closed'
			AND pm.meta_key = '_bbp_topic_is_solved'
			AND pm.meta_value = '1'"
		);

		// Closed but NOT solved = all closed - closed that are solved.
		$closed = $all_closed - $closed_and_solved;

		// Open topics = total - solved - (closed but not solved).
		$open = $total - $solved - $closed;

		// Topics with no replies.
		$no_replies = (int) $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
			WHERE p.post_type = 'topic'
			AND p.post_status = 'publish'
			AND pm.meta_key = '_bbp_reply_count'
			AND pm.meta_value = '0'"
		);

		return [
			'total'        => $total,
			'solved'       => $solved,
			'closed'       => max( 0, $closed ),
			'no_replies'   => $no_replies,
			'open'         => max( 0, $open ),
			'solved_pct'   => $total > 0 ? round( ( $solved / $total ) * 100, 1 ) : 0,
			'closed_pct'   => $total > 0 ? round( ( $closed / $total ) * 100, 1 ) : 0,
			'no_reply_pct' => $total > 0 ? round( ( $no_replies / $total ) * 100, 1 ) : 0,
		];
	}
}
