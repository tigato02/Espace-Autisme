<?php
/**
 * Overview Metrics Trait for Analytics
 *
 * Handles the Overview tab data and statistics.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

namespace Forumax_Pro\Admin\Analytics;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trait Overview_Metrics
 *
 * Provides methods for overview analytics data.
 *
 * @package Forumax_Pro\Admin\Analytics
 */
trait Overview_Metrics {

	/**
	 * Get overview data.
	 *
	 * @param string $start_date Start date.
	 * @param string $end_date   End date.
	 * @return array Overview data.
	 */
	private function get_overview_data( $start_date, $end_date ) {
		return [
			'stats'        => $this->get_overview_stats(),
			'trends'       => $this->get_activity_trends( $start_date, $end_date ),
			'resolution'   => $this->get_resolution_stats(),
			'top_topics'   => $this->get_top_topics( 5 ),
			'top_forums'   => $this->get_top_forums( 5 ),
			'contributors' => $this->get_top_contributors( 5 ),
			'engagement'   => $this->get_user_engagement(),
		];
	}

	/**
	 * Get overview statistics.
	 *
	 * @return array Overview stats.
	 */
	public function get_overview_stats() {
		if ( ! class_exists( 'bbPress' ) ) {
			return [];
		}

		$stats = bbp_get_statistics();

		// Count solved topics.
		$solved_topics = new \WP_Query( [
			'post_type'      => 'topic',
			'meta_key'       => '_bbp_topic_is_solved',
			'meta_value'     => true,
			'posts_per_page' => -1,
		] );

		// Count closed topics.
		$closed_topics = new \WP_Query( [
			'post_type'      => 'topic',
			'post_status'    => 'closed',
			'posts_per_page' => -1,
		] );

		$total_topics  = isset( $stats['topic_count_int'] ) ? (int) $stats['topic_count_int'] : 0;
		$total_replies = isset( $stats['reply_count_int'] ) ? (int) $stats['reply_count_int'] : 0;

		return [
			'total_forums'    => isset( $stats['forum_count_int'] ) ? (int) $stats['forum_count_int'] : 0,
			'total_topics'    => $total_topics,
			'total_replies'   => $total_replies,
			'total_users'     => isset( $stats['user_count_int'] ) ? (int) $stats['user_count_int'] : 0,
			'solved_topics'   => $solved_topics->found_posts,
			'closed_topics'   => $closed_topics->found_posts,
			'avg_replies'     => $total_topics > 0 ? round( $total_replies / $total_topics, 1 ) : 0,
			'resolution_rate' => $total_topics > 0 ? round( ( $solved_topics->found_posts / $total_topics ) * 100, 1 ) : 0,
		];
	}

	/**
	 * Get top topics by replies.
	 *
	 * @param int $limit Number of topics to retrieve.
	 * @return array Top topics data.
	 */
	public function get_top_topics( $limit = 5 ) {
		$topics = new \WP_Query( [
			'post_type'      => 'topic',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'meta_key'       => '_bbp_reply_count',
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
		] );

		$top_topics = [];

		if ( $topics->have_posts() ) {
			// Pre-fetch forum data to avoid N+1 queries.
			$forum_ids = [];
			foreach ( $topics->posts as $post ) {
				$forum_id = bbp_get_topic_forum_id( $post->ID );
				if ( $forum_id ) {
					$forum_ids[] = $forum_id;
				}
			}

			if ( ! empty( $forum_ids ) ) {
				_prime_post_caches( array_unique( $forum_ids ) );
			}

			while ( $topics->have_posts() ) {
				$topics->the_post();
				$topic_id = get_the_ID();

				$top_topics[] = [
					'id'          => $topic_id,
					'title'       => get_the_title(),
					'author'      => get_the_author(),
					'author_id'   => get_the_author_meta( 'ID' ),
					'reply_count' => (int) get_post_meta( $topic_id, '_bbp_reply_count', true ),
					'view_count'  => (int) get_post_meta( $topic_id, '_btv_view_count', true ),
					'forum_id'    => bbp_get_topic_forum_id( $topic_id ),
					'forum_title' => get_the_title( bbp_get_topic_forum_id( $topic_id ) ),
					'permalink'   => get_permalink(),
					'date'        => get_the_date(),
				];
			}
			wp_reset_postdata();
		}

		return $top_topics;
	}

	/**
	 * Get top forums by topics.
	 *
	 * @param int $limit Number of forums to retrieve.
	 * @return array Top forums data.
	 */
	public function get_top_forums( $limit = 5 ) {
		$forums = new \WP_Query( [
			'post_type'      => 'forum',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'meta_key'       => '_bbp_topic_count',
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
		] );

		$top_forums = [];

		if ( $forums->have_posts() ) {
			while ( $forums->have_posts() ) {
				$forums->the_post();
				$forum_id = get_the_ID();

				$top_forums[] = [
					'id'          => $forum_id,
					'title'       => get_the_title(),
					'topic_count' => (int) get_post_meta( $forum_id, '_bbp_topic_count', true ),
					'reply_count' => (int) get_post_meta( $forum_id, '_bbp_reply_count', true ),
					'permalink'   => get_permalink(),
				];
			}
			wp_reset_postdata();
		}

		return $top_forums;
	}
}
