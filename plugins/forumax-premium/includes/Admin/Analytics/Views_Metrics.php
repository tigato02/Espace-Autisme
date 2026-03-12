<?php
/**
 * Views Metrics Trait for Analytics
 *
 * Handles the Views tab data and statistics.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

namespace Forumax_Pro\Admin\Analytics;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trait Views_Metrics
 *
 * Provides methods for views analytics data.
 *
 * @package Forumax_Pro\Admin\Analytics
 */
trait Views_Metrics {

	/**
	 * Get views tab data.
	 *
	 * @param string $start_date Start date.
	 * @param string $end_date   End date.
	 * @return array Views data.
	 */
	private function get_views_data( $start_date, $end_date ) {
		global $wpdb;

		// Most viewed topics (with enhanced data).
		$most_viewed_topics = new \WP_Query( [
			'post_type'      => 'topic',
			'post_status'    => 'publish',
			'posts_per_page' => 15,
			'meta_key'       => '_btv_view_count',
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
		] );

		// Total views.
		$total_views = $wpdb->get_var(
			"SELECT SUM(CAST(meta_value AS UNSIGNED)) 
			FROM {$wpdb->postmeta} 
			WHERE meta_key = '_btv_view_count'"
		);

		// Average views per topic.
		$topics_with_views = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->postmeta} 
			WHERE meta_key = '_btv_view_count' 
			AND CAST(meta_value AS UNSIGNED) > 0"
		);
		$avg_views = $topics_with_views > 0 ? round( $total_views / $topics_with_views, 1 ) : 0;

		// Views by forum with enhanced data.
		$views_by_forum = [];
		$forums         = get_posts( [
			'post_type'      => 'forum',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		] );

		$forum_ids = wp_list_pluck( $forums, 'ID' );
		$stats_by_forum = [];

		if ( ! empty( $forum_ids ) ) {
			$forum_ids_placeholder = implode( ',', array_fill( 0, count( $forum_ids ), '%d' ) );

			$stats = $wpdb->get_results( $wpdb->prepare(
				"SELECT
					p.post_parent as forum_id,
					COUNT(DISTINCT p.ID) as topic_count,
					SUM(CAST(pm_views.meta_value AS UNSIGNED)) as total_views,
					SUM(CAST(pm_replies.meta_value AS UNSIGNED)) as total_replies
				FROM {$wpdb->posts} p
				LEFT JOIN {$wpdb->postmeta} pm_views ON (p.ID = pm_views.post_id AND pm_views.meta_key = '_btv_view_count')
				LEFT JOIN {$wpdb->postmeta} pm_replies ON (p.ID = pm_replies.post_id AND pm_replies.meta_key = '_bbp_reply_count')
				WHERE p.post_type = 'topic'
				AND p.post_status = 'publish'
				AND p.post_parent IN ($forum_ids_placeholder)
				GROUP BY p.post_parent",
				$forum_ids
			) );

			foreach ( $stats as $stat ) {
				$stats_by_forum[ $stat->forum_id ] = $stat;
			}
		}

		foreach ( $forums as $forum ) {
			$forum_stat    = isset( $stats_by_forum[ $forum->ID ] ) ? $stats_by_forum[ $forum->ID ] : null;
			$topic_count   = $forum_stat ? (int) $forum_stat->topic_count : 0;
			$forum_views   = $forum_stat ? (int) $forum_stat->total_views : 0;
			$forum_replies = $forum_stat ? (int) $forum_stat->total_replies : 0;

			$avg_views_per_topic = $topic_count > 0 ? round( $forum_views / $topic_count, 1 ) : 0;

			$views_by_forum[] = [
				'id'                  => $forum->ID,
				'title'               => $forum->post_title,
				'views'               => $forum_views,
				'topics'              => $topic_count,
				'replies'             => $forum_replies,
				'avg_views_per_topic' => $avg_views_per_topic,
			];
		}

		usort( $views_by_forum, function ( $a, $b ) {
			return $b['views'] - $a['views'];
		} );

		// Calculate weekly view metrics (based on recent topics).
		$weekly_topics = $wpdb->get_results(
			"SELECT p.ID, p.post_title, 
				CAST(pm.meta_value AS UNSIGNED) as view_count,
				p.post_date
			FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
			WHERE p.post_type = 'topic'
			AND p.post_status = 'publish'
			AND pm.meta_key = '_btv_view_count'
			AND p.post_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
			ORDER BY view_count DESC
			LIMIT 5"
		);

		$this_week_views = 0;
		foreach ( $weekly_topics as $topic ) {
			$this_week_views += (int) $topic->view_count;
		}

		// Previous week comparison (topics created in previous week).
		$prev_week_topics = $wpdb->get_results(
			"SELECT p.ID, 
				CAST(pm.meta_value AS UNSIGNED) as view_count
			FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
			WHERE p.post_type = 'topic'
			AND p.post_status = 'publish'
			AND pm.meta_key = '_btv_view_count'
			AND p.post_date >= DATE_SUB(NOW(), INTERVAL 14 DAY)
			AND p.post_date < DATE_SUB(NOW(), INTERVAL 7 DAY)"
		);

		$prev_week_views = 0;
		foreach ( $prev_week_topics as $topic ) {
			$prev_week_views += (int) $topic->view_count;
		}

		// Calculate growth.
		$views_growth = $prev_week_views > 0
			? round( ( ( $this_week_views - $prev_week_views ) / $prev_week_views ) * 100, 1 )
			: ( $this_week_views > 0 ? 100 : 0 );

		// Topics with high views but low engagement (opportunity topics).
		$low_engagement_topics = new \WP_Query( [
			'post_type'      => 'topic',
			'post_status'    => 'publish',
			'posts_per_page' => 5,
			'meta_key'       => '_btv_view_count',
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
			'meta_query'     => [
				'relation' => 'AND',
				[
					'key'     => '_btv_view_count',
					'value'   => 10,
					'compare' => '>=',
					'type'    => 'NUMERIC',
				],
				[
					'key'     => '_bbp_reply_count',
					'value'   => 2,
					'compare' => '<=',
					'type'    => 'NUMERIC',
				],
			],
		] );

		// Topics with low views (need attention).
		$low_views_topics = new \WP_Query( [
			'post_type'      => 'topic',
			'post_status'    => 'publish',
			'posts_per_page' => 5,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'date_query'     => [
				[
					'after' => '-30 days',
				],
			],
			'meta_query'     => [
				'relation' => 'OR',
				[
					'key'     => '_btv_view_count',
					'value'   => 5,
					'compare' => '<',
					'type'    => 'NUMERIC',
				],
				[
					'key'     => '_btv_view_count',
					'compare' => 'NOT EXISTS',
				],
			],
		] );

		// Trending topics (recent with good view velocity).
		$trending_topics = new \WP_Query( [
			'post_type'      => 'topic',
			'post_status'    => 'publish',
			'posts_per_page' => 5,
			'date_query'     => [
				[
					'after' => '-7 days',
				],
			],
			'meta_key'       => '_btv_view_count',
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
		] );

		// Find the most viewed topic to identify the top performer.
		$top_topic       = null;
		$top_topic_views = 0;
		if ( $most_viewed_topics->have_posts() ) {
			$most_viewed_topics->the_post();
			$top_topic = [
				'id'    => get_the_ID(),
				'title' => get_the_title(),
				'views' => (int) get_post_meta( get_the_ID(), '_btv_view_count', true ),
				'url'   => get_permalink(),
				'forum' => get_the_title( bbp_get_topic_forum_id( get_the_ID() ) ),
			];
			$top_topic_views = $top_topic['views'];
			$most_viewed_topics->rewind_posts();
		}

		// Calculate total topics.
		$total_topics = $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} 
			WHERE post_type = 'topic' 
			AND post_status = 'publish'"
		);

		// View velocity (views per day in period).
		$period_days   = max( 1, ( strtotime( $end_date ) - strtotime( $start_date ) ) / 86400 );
		$views_per_day = $total_views > 0 ? round( $total_views / $period_days, 1 ) : 0;

		// Generate insights.
		$insights = [];

		if ( $top_topic && $top_topic['views'] > 0 ) {
			$insights[] = [
				'type'    => 'success',
				'icon'    => 'star-filled',
				'message' => sprintf(
					/* translators: %1$s: topic title, %2$d: view count */
					__( '"%1$s" is your top performer with %2$s views', 'forumax-pro' ),
					wp_trim_words( $top_topic['title'], 5, '...' ),
					number_format_i18n( $top_topic['views'] )
				),
			];
		}

		if ( $views_growth > 20 ) {
			$insights[] = [
				'type'    => 'success',
				'icon'    => 'arrow-up-alt',
				'message' => sprintf(
					/* translators: %s: growth percentage */
					__( 'Great job! Views are up %s%% compared to last week', 'forumax-pro' ),
					$views_growth
				),
			];
		} elseif ( $views_growth < -20 ) {
			$insights[] = [
				'type'    => 'warning',
				'icon'    => 'arrow-down-alt',
				'message' => sprintf(
					/* translators: %s: decrease percentage */
					__( 'Views are down %s%% this week. Consider promoting popular topics.', 'forumax-pro' ),
					abs( $views_growth )
				),
			];
		}

		if ( $low_engagement_topics->found_posts > 0 ) {
			$insights[] = [
				'type'    => 'info',
				'icon'    => 'lightbulb',
				'message' => sprintf(
					/* translators: %d: number of topics */
					__( '%d topics have high views but low replies - these could use more engagement', 'forumax-pro' ),
					$low_engagement_topics->found_posts
				),
			];
		}

		return [
			'most_viewed'           => $most_viewed_topics,
			'total_views'           => (int) $total_views,
			'avg_views'             => $avg_views,
			'views_by_forum'        => array_slice( $views_by_forum, 0, 10 ),
			'this_week_views'       => $this_week_views,
			'prev_week_views'       => $prev_week_views,
			'views_growth'          => $views_growth,
			'trending_topics'       => $trending_topics,
			'low_engagement_topics' => $low_engagement_topics,
			'low_views_topics'      => $low_views_topics,
			'top_topic'             => $top_topic,
			'total_topics'          => (int) $total_topics,
			'topics_with_views'     => (int) $topics_with_views,
			'views_per_day'         => $views_per_day,
			'insights'              => $insights,
		];
	}
}
