<?php
namespace Forumax_Pro\Admin;
use WP_Query;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Admin_Actions
 * @package Forumax_Pro\Admin
 */
class Admin_Actions {
	function __construct() {
		add_action( 'forumax_pro_notification', [ $this, 'forumax_pro_notification' ], 99, 1 );
		add_action( 'wp_ajax_forumax_load_more_notifications', [ $this, 'load_more_notifications' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_notification_scripts' ] );
		add_action( 'pre_get_posts', [ $this, 'filter_topics_by_status' ] );
	}

	/**
	 * Filter topics based on custom frmx_filter parameter.
	 *
	 * Handles filtering for 'solved' and 'no_replies' topics from analytics links.
	 *
	 * @param WP_Query $query The WordPress query object.
	 * @return void
	 */
	public function filter_topics_by_status( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() ) {
			return;
		}

		$post_type = $query->get( 'post_type' );
		if ( 'topic' !== $post_type ) {
			return;
		}

		$filter = isset( $_GET['frmx_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['frmx_filter'] ) ) : '';

		if ( empty( $filter ) ) {
			return;
		}

		$meta_query = $query->get( 'meta_query' ) ?: [];

		switch ( $filter ) {
			case 'solved':
				$meta_query[] = [
					'key'     => '_bbp_topic_is_solved',
					'value'   => '1',
					'compare' => '=',
				];
				// Include both publish and closed statuses for solved topics.
				$query->set( 'post_status', [ 'publish', 'closed' ] );
				break;

			case 'no_replies':
				$meta_query[] = [
					'key'     => '_bbp_reply_count',
					'value'   => 0,
					'compare' => '=',
					'type'    => 'NUMERIC',
				];
				break;
		}

		if ( ! empty( $meta_query ) ) {
			$query->set( 'meta_query', $meta_query );
		}
	}

	/**
	 * Enqueue notification scripts
	 */
	public function enqueue_notification_scripts() {
		if ( ! function_exists( 'forumax_admin_pages' ) || ! forumax_admin_pages( 'admin' ) ) {
			return;
		}

		wp_enqueue_script(
			'forumax-pro-notification',
			BBPCPRO_ASSETS . '/js/notification.js',
			[ 'jquery' ],
			BBPCPRO_VERSION,
			true
		);
	}

	/**
	 * Get merged notification post IDs
	 * 
	 * @return array Array containing merged_post_ids, counts, and posts_per_page
	 */
	private function get_notification_data( $offset = 0, $posts_per_page = 10 ) {
		$closed_topics = get_posts( [
			'fields'            => 'ids',
			'orderby'           => 'date',
			'order'             => 'DESC',
			'post_type'         => 'topic',
			'post_status'       => 'closed',
			'suppress_filters'  => false,
			'posts_per_page'    => -1
		] );

		$solved_topics = get_posts( [
			'fields'            => 'ids',
			'orderby'           => 'date',
			'order'             => 'DESC',
			'post_type'         => 'topic', 
			'suppress_filters'  => false,
			'meta_key'          => '_bbp_topic_is_solved',
			'meta_value'        => true,
			'posts_per_page'    => -1
		] );

		$latest_replies = get_posts( [
			'fields'            => 'ids',
			'orderby'           => 'date',
			'order'             => 'DESC',
			'post_type'         => 'reply',
			'post_status'       => 'publish',
			'suppress_filters'  => false,
			'posts_per_page'    => -1
		] );

		$merged_post_ids = array_merge( $closed_topics, $solved_topics, $latest_replies );
		$merged_post_ids = array_unique( $merged_post_ids );

		return [
			'merged_post_ids' => $merged_post_ids,
			'reply_count'     => count( $latest_replies ),
			'closed_count'    => count( $closed_topics ),
			'solved_count'    => count( $solved_topics ),
			'total_count'     => count( $merged_post_ids ),
		];
	}

	/**
	 * Render notification items
	 */
	private function render_notification_items( $merged_post_ids, $offset = 0, $limit = 10 ) {
		if ( empty( $merged_post_ids ) ) {
			return '';
		}

		$merged_posts = new WP_Query( [
			'post_type'       => ['topic', 'reply'],
			'post__in'        => $merged_post_ids, 
			'orderby'         => 'date',
			'order'           => 'DESC',
			'posts_per_page'  => $limit,
			'offset'          => $offset,
		] );

		ob_start();

		if ( $merged_posts->have_posts() ) :
			while ( $merged_posts->have_posts() ) : $merged_posts->the_post();
				$post_id         = get_the_ID();
				$post_type       = get_post_type( $post_id );
				$is_reply        = 'reply' === $post_type;
				$topic_status    = '';
				$icon_class      = '';
				$notification_type = '';

				if ( $is_reply ) {
					$topic_id         = bbp_get_reply_topic_id( $post_id );
					$notify_permalink = get_permalink( $topic_id ) . '/#post-' . $post_id;
					$icon_class       = 'type-reply';
					$notification_type = 'reply';
				} else {
					$notify_permalink   = get_permalink( $post_id );
					$topic_status       = get_post_status( $post_id );
					$is_topic_resolved  = get_post_meta( $post_id, '_bbp_topic_is_solved', true );
					
					if ( 'closed' === $topic_status ) {
						$icon_class       = 'type-closed';
						$notification_type = 'closed';
					} elseif ( ! empty( $is_topic_resolved ) ) {
						$icon_class       = 'type-solved';
						$notification_type = 'solved';
					}
				}
				?>
				<li class="notify-item" data-type="<?php echo esc_attr( $notification_type ); ?>">
					<a href="<?php echo esc_url( $notify_permalink ); ?>" target="_blank" class="d-flex">
						<div class="notify-icon">
							<div class="notify-icon-wrapper <?php echo esc_attr( $icon_class ); ?>">
								<?php if ( $is_reply ) : ?>
									<span class="dashicons dashicons-buddicons-replies"></span>
								<?php elseif ( 'closed' === $topic_status ) : ?>
									<span class="dashicons dashicons-lock"></span>
								<?php else : ?>
									<span class="dashicons dashicons-yes-alt"></span>
								<?php endif; ?>
							</div>
						</div>
						<div class="notify-content-wrap">
							<div class="notify-content-header d-flex justify-content-between">
								<?php if ( $is_reply ) : ?>
									<span class="noti-type"><?php esc_html_e( 'Reply', 'forumax-pro' ); ?></span>
								<?php elseif ( 'closed' === $topic_status ) : ?>
									<span class="noti-type"><?php esc_html_e( 'Closed', 'forumax-pro' ); ?></span>
								<?php elseif ( ! empty( $is_topic_resolved ) ) : ?>
									<span class="noti-type resolved"><?php esc_html_e( 'Resolved', 'forumax-pro' ); ?></span>
								<?php endif; ?>
								<span class="notify-creation" title="<?php bbp_topic_post_date(); ?>">
									<?php echo esc_html( human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) ) ); ?>
								</span>
							</div>
							<div class="notify-content-summary">
								<p><?php echo esc_html( wp_trim_words( get_the_content(), 20, '...' ) ); ?></p>
							</div>
						</div>
					</a>
				</li>
				<?php
			endwhile;
		endif;
		wp_reset_postdata();

		return ob_get_clean();
	}

	/**
	 * Ajax handler for loading more notifications
	 */
	public function load_more_notifications() {
		check_ajax_referer( 'forumax_notification_nonce', 'nonce' );

		$offset = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
		$filter = isset( $_POST['filter'] ) ? sanitize_text_field( $_POST['filter'] ) : 'all';
		$limit  = 10;

		$notification_data = $this->get_notification_data();
		$merged_post_ids   = $notification_data['merged_post_ids'];

		// Apply filter
		if ( 'all' !== $filter ) {
			$filtered_ids = [];
			foreach ( $merged_post_ids as $post_id ) {
				$post_type = get_post_type( $post_id );
				if ( 'replies' === $filter && 'reply' === $post_type ) {
					$filtered_ids[] = $post_id;
				} elseif ( 'topics' === $filter && 'topic' === $post_type ) {
					$filtered_ids[] = $post_id;
				}
			}
			$merged_post_ids = $filtered_ids;
		}

		$html     = $this->render_notification_items( $merged_post_ids, $offset, $limit );
		$has_more = ( $offset + $limit ) < count( $merged_post_ids );

		wp_send_json_success( [
			'html'     => $html,
			'has_more' => $has_more,
			'total'    => count( $merged_post_ids ),
		] );
	}

	/**
	 * EazyDocs Notification
	 */
	public function forumax_pro_notification() {
		$notification_data = $this->get_notification_data();
		$merged_post_ids   = $notification_data['merged_post_ids'];
		$reply_count       = $notification_data['reply_count'];
		$total_count       = $notification_data['total_count'];

		// Calculate topic count (closed + solved - duplicates)
		$topic_count = $total_count - $reply_count;
		?>
		<li class="easydocs-notification" title="<?php esc_attr_e( 'Notifications', 'forumax-pro' ); ?>">
			<div class="header-notify-icon">
				<img class="notify-icon" src="<?php echo esc_url( FORUMAX_IMG . 'admin/notification.svg' ); ?>" alt="<?php esc_attr_e( 'Notify Icon', 'forumax-pro' ); ?>">
			</div>
			<?php if ( ! empty( $merged_post_ids ) ) : ?>
				<span class="easydocs-badge">
					<?php echo esc_html( min( $total_count, 99 ) ); ?><?php echo $total_count > 99 ? '+' : ''; ?>
				</span>
			<?php endif; ?>

			<div class="easydocs-dropdown notification-dropdown" 
				 data-nonce="<?php echo esc_attr( wp_create_nonce( 'forumax_notification_nonce' ) ); ?>"
				 data-offset="0"
				 data-total="<?php echo esc_attr( $total_count ); ?>">

				<?php if ( ! empty( $merged_post_ids ) ) : ?>
					<!-- Header -->
					<div class="notification-head d-flex alignment-center justify-content-between">
						<span class="header-text">
							<?php esc_html_e( 'Notifications', 'forumax-pro' ); ?>
						</span>
						<div class="notification-actions">
							<button type="button" class="notification-action-btn" id="mark-all-read" title="<?php esc_attr_e( 'Mark all as read', 'forumax-pro' ); ?>">
								<span class="dashicons dashicons-yes"></span>
								<?php esc_html_e( 'Mark read', 'forumax-pro' ); ?>
							</button>
						</div>
					</div>

					<!-- Filter Tabs -->
					<div class="notification-tabs">
						<button type="button" class="notification-tab is-active" data-filter="all">
							<?php esc_html_e( 'All', 'forumax-pro' ); ?>
							<span class="tab-count"><?php echo esc_html( $total_count ); ?></span>
						</button>
						<button type="button" class="notification-tab" data-filter="replies">
							<?php esc_html_e( 'Replies', 'forumax-pro' ); ?>
							<span class="tab-count"><?php echo esc_html( $reply_count ); ?></span>
						</button>
						<button type="button" class="notification-tab" data-filter="topics">
							<?php esc_html_e( 'Topics', 'forumax-pro' ); ?>
							<span class="tab-count"><?php echo esc_html( $topic_count ); ?></span>
						</button>
					</div>

					<!-- Notification Body -->
					<div class="notification-body" data-ref="container-1">
						<div class="notify-column" id="notification-scroll-container">
							<ul id="notification-list">
								<?php echo $this->render_notification_items( $merged_post_ids, 0, 10 ); ?>
							</ul>
							
							<!-- Loading indicator (hidden by default) -->
							<div class="notification-loading" style="display: none;">
								<div class="loading-spinner"></div>
								<div class="loading-text"><?php esc_html_e( 'Loading...', 'forumax-pro' ); ?></div>
							</div>

							<!-- End message (hidden by default) -->
							<div class="notification-end" style="display: none;">
								<?php esc_html_e( 'All caught up!', 'forumax-pro' ); ?>
							</div>
						</div>
					</div>

					<!-- Footer -->
					<div class="notification-footer">
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=forumax-builder' ) ); ?>" class="view-all-link">
							<?php esc_html_e( 'View all activity', 'forumax-pro' ); ?>
							<span class="dashicons dashicons-arrow-right-alt2"></span>
						</a>
					</div>

				<?php else : ?>
					<!-- Empty State -->
					<div class="notification-empty">
						<div class="empty-icon">
							<span class="dashicons dashicons-bell"></span>
						</div>
						<div class="empty-title"><?php esc_html_e( 'No notifications yet', 'forumax-pro' ); ?></div>
						<div class="empty-text"><?php esc_html_e( 'When you have new replies or resolved topics, they will appear here.', 'forumax-pro' ); ?></div>
					</div>
				<?php endif; ?>
			</div>
		</li>
		<?php
	}
}
