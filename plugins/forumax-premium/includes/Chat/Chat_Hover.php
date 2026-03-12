<?php
/**
 * Chat Hover handler
 *
 * Handles the author hover card functionality on forum pages.
 *
 * @package Forumax_Pro\Chat
 */

namespace Forumax_Pro\Chat;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Chat_Hover
 *
 * Manages the hover card UI for forum authors.
 */
class Chat_Hover {

	/**
	 * Chat_Hover constructor.
	 */
	public function __construct() {
		// Add data attribute to author links for JavaScript targeting.
		add_filter( 'bbp_get_topic_author_link', array( $this, 'add_chat_data_to_author_link' ), 20, 2 );
		add_filter( 'bbp_get_reply_author_link', array( $this, 'add_chat_data_to_author_link' ), 20, 2 );
		add_filter( 'bbp_get_author_link', array( $this, 'add_chat_data_to_author_link' ), 20, 2 );
	}

	/**
	 * Add chat data attributes and hover card HTML to author links.
	 *
	 * @param string $author_link Original author link HTML.
	 * @param array  $args        Arguments passed to the filter.
	 * @return string Modified HTML.
	 */
	public function add_chat_data_to_author_link( $author_link, $args = array() ) {

		// Only for logged in users.
		if ( ! is_user_logged_in() ) {
			return $author_link;
		}

		// Disable in admin dashboard
		if ( is_admin() ) {
			return $author_link;
		}

		// Only show on frontend forum pages.
		if ( ! function_exists( 'is_bbpress' ) || ! is_bbpress() ) {
			return $author_link;
		}

		// Get the post ID or user ID to determine author.
		$post_id = 0;
		if ( isset( $args['post_id'] ) && $args['post_id'] ) {
			$post_id = $args['post_id'];
		} elseif ( isset( $args['topic_id'] ) && $args['topic_id'] ) {
			$post_id = $args['topic_id'];
		} elseif ( isset( $args['reply_id'] ) && $args['reply_id'] ) {
			$post_id = $args['reply_id'];
		}

		$author_id = 0;

		if ( isset( $args['user_id'] ) && $args['user_id'] ) {
			$author_id = $args['user_id'];
		} elseif ( $post_id ) {
			$author_id = get_post_field( 'post_author', $post_id );
		}

		// If no author ID from args, try to extract from link.
		if ( ! $author_id ) {
			// Try to get author ID from the link URL (WordPress/bbPress default structure).
			if ( preg_match( '/\/users\/([^\/]+)\/?/', $author_link, $matches ) ) {
				$user = get_user_by( 'slug', $matches[1] );
				if ( $user ) {
					$author_id = $user->ID;
				}
			}
		}

		// Don't add chat to own profile.
		if ( ! $author_id || $author_id === get_current_user_id() ) {
			return $author_link;
		}

		// Check if this is an anonymous post.
		if ( $post_id ) {
			$anonymous = get_post_meta( $post_id, '_bbp_anonymous_name', true );
			if ( ! empty( $anonymous ) ) {
				return $author_link;
			}
		}

		// Add the chat wrapper and data attributes.
		$user = get_userdata( $author_id );
		if ( ! $user ) {
			return $author_link;
		}

		// Get bbPress specifics.
		$role          = bbp_get_user_display_role( $author_id );
		$topics_count  = bbp_get_user_topic_count_raw( $author_id );
		$replies_count = bbp_get_user_reply_count_raw( $author_id );
		$total_posts   = $topics_count + $replies_count;

		$wrapper = sprintf(
			'<span class="forumax-chat-author-wrap" data-user-id="%1$d" data-user-name="%2$s" data-user-avatar="%3$s">
				%4$s
				<div class="forumax-author-hover-card" data-user-id="%1$d" data-user-name="%2$s" data-user-avatar="%3$s">
					<div class="forumax-hover-card-inner">
						<div class="forumax-hover-card-header">
							<img class="forumax-hover-card-avatar" src="%5$s" alt="">
							<div class="forumax-hover-card-info">
								<span class="forumax-hover-card-name">%6$s</span>
								<span class="forumax-hover-card-role">%7$s</span>
							</div>
						</div>
						<div class="forumax-hover-card-stats">
							<div class="forumax-hover-card-stat">
								<span class="forumax-stat-label">%8$s</span>
								<span class="forumax-stat-value">%9$s</span>
							</div>
						</div>
						<div class="forumax-hover-card-footer">
							<button type="button" class="forumax-chat-author-btn forumax-hover-card-chat-btn">
								<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
								%10$s
							</button>
						</div>
					</div>
				</div>
			</span>',
			esc_attr( $author_id ),
			esc_attr( $user->display_name ),
			esc_attr( get_avatar_url( $author_id, array( 'size' => 48 ) ) ),
			$author_link,
			esc_attr( get_avatar_url( $author_id, array( 'size' => 80 ) ) ),
			esc_html( $user->display_name ),
			esc_html( $role ),
			esc_html__( 'Contributions', 'forumax-pro' ),
			esc_html( number_format_i18n( $total_posts ) ),
			esc_html__( 'Message', 'forumax-pro' )
		);

		return $wrapper;
	}
}
