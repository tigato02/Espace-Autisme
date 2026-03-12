<?php
/**
 * Analytics Activity Tab Template
 *
 * Displays comprehensive activity trends and patterns with enhanced UI/UX.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Extract data
$daily              = $tab_data['daily'] ?? [];
$weekly_topics      = $tab_data['weekly_topics'] ?? 0;
$weekly_replies     = $tab_data['weekly_replies'] ?? 0;
$topics_growth      = $tab_data['topics_growth'] ?? 0;
$replies_growth     = $tab_data['replies_growth'] ?? 0;
$today_topics       = $tab_data['today_topics'] ?? 0;
$today_replies      = $tab_data['today_replies'] ?? 0;
$monthly_topics     = $tab_data['monthly_topics'] ?? 0;
$monthly_replies    = $tab_data['monthly_replies'] ?? 0;
$peak_hours         = $tab_data['peak_hours'] ?? [];
$busiest_hour       = $tab_data['busiest_hour'] ?? 0;
$busiest_hour_count = $tab_data['busiest_hour_count'] ?? 0;
$day_of_week        = $tab_data['day_of_week'] ?? [];
$busiest_day        = $tab_data['busiest_day'] ?? 1;
$busiest_day_count  = $tab_data['busiest_day_count'] ?? 0;
$activity_by_forum  = $tab_data['activity_by_forum'] ?? [];
$most_active_users  = $tab_data['most_active_users'] ?? [];
$heatmap_data       = $tab_data['heatmap_data'] ?? [];
$recent_activity    = $tab_data['recent_activity'] ?? null;
$avg_daily_posts    = $tab_data['avg_daily_posts'] ?? 0;

// Day names
$day_names = [
	1 => __( 'Sunday', 'forumax-pro' ),
	2 => __( 'Monday', 'forumax-pro' ),
	3 => __( 'Tuesday', 'forumax-pro' ),
	4 => __( 'Wednesday', 'forumax-pro' ),
	5 => __( 'Thursday', 'forumax-pro' ),
	6 => __( 'Friday', 'forumax-pro' ),
	7 => __( 'Saturday', 'forumax-pro' ),
];

$day_names_short = [
	1 => __( 'Sun', 'forumax-pro' ),
	2 => __( 'Mon', 'forumax-pro' ),
	3 => __( 'Tue', 'forumax-pro' ),
	4 => __( 'Wed', 'forumax-pro' ),
	5 => __( 'Thu', 'forumax-pro' ),
	6 => __( 'Fri', 'forumax-pro' ),
	7 => __( 'Sat', 'forumax-pro' ),
];

// Format hour for display
function frmx_format_hour( $hour ) {
	if ( $hour == 0 ) return '12 AM';
	if ( $hour < 12 ) return $hour . ' AM';
	if ( $hour == 12 ) return '12 PM';
	return ( $hour - 12 ) . ' PM';
}
?>

<div class="frmx-tab-content frmx-tab-activity">
	<!-- Tab Header -->
	<header class="frmx-tab-header">
		<h1 class="frmx-tab-heading">
			<span class="dashicons dashicons-chart-line"></span>
			<?php esc_html_e( 'Activity', 'forumax-pro' ); ?>
		</h1>
		<p class="frmx-tab-description"><?php esc_html_e( 'Track posting activity, peak hours, and engagement patterns.', 'forumax-pro' ); ?></p>
	</header>

	<!-- Activity Stats Cards -->
	<section class="frmx-activity-stats frmx-overview-stats-grid">
		<!-- Today -->
		<div class="frmx-stat-card frmx-stat-primary">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-calendar"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( $today_topics + $today_replies ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Today', 'forumax-pro' ); ?></span>
				<div class="frmx-stat-breakdown">
					<span class="frmx-breakdown-item frmx-topics">
						<span class="dashicons dashicons-buddicons-topics"></span>
						<?php echo esc_html( $today_topics ); ?>
					</span>
					<span class="frmx-breakdown-item frmx-replies">
						<span class="dashicons dashicons-buddicons-replies"></span>
						<?php echo esc_html( $today_replies ); ?>
					</span>
				</div>
			</div>
		</div>

		<!-- This Week -->
		<div class="frmx-stat-card frmx-stat-info">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-chart-line"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $weekly_topics + $weekly_replies ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'This Week', 'forumax-pro' ); ?></span>
				<div class="frmx-stat-breakdown">
					<span class="frmx-breakdown-item frmx-topics" title="<?php esc_attr_e( 'Topics', 'forumax-pro' ); ?>">
						<span class="dashicons dashicons-buddicons-topics"></span>
						<?php echo esc_html( $weekly_topics ); ?>
						<?php if ( $topics_growth != 0 ) : ?>
							<span class="frmx-growth <?php echo $topics_growth >= 0 ? 'frmx-growth-up' : 'frmx-growth-down'; ?>">
								<span class="dashicons dashicons-arrow-<?php echo $topics_growth >= 0 ? 'up' : 'down'; ?>-alt"></span>
								<?php echo esc_html( abs( $topics_growth ) ); ?>%
							</span>
						<?php endif; ?>
					</span>
					<span class="frmx-breakdown-item frmx-replies" title="<?php esc_attr_e( 'Replies', 'forumax-pro' ); ?>">
						<span class="dashicons dashicons-buddicons-replies"></span>
						<?php echo esc_html( $weekly_replies ); ?>
						<?php if ( $replies_growth != 0 ) : ?>
							<span class="frmx-growth <?php echo $replies_growth >= 0 ? 'frmx-growth-up' : 'frmx-growth-down'; ?>">
								<span class="dashicons dashicons-arrow-<?php echo $replies_growth >= 0 ? 'up' : 'down'; ?>-alt"></span>
								<?php echo esc_html( abs( $replies_growth ) ); ?>%
							</span>
						<?php endif; ?>
					</span>
				</div>
			</div>
		</div>

		<!-- This Month -->
		<div class="frmx-stat-card frmx-stat-success">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-chart-area"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $monthly_topics + $monthly_replies ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'This Month', 'forumax-pro' ); ?></span>
				<div class="frmx-stat-breakdown">
					<span class="frmx-breakdown-item frmx-topics">
						<span class="dashicons dashicons-buddicons-topics"></span>
						<?php echo esc_html( $monthly_topics ); ?>
					</span>
					<span class="frmx-breakdown-item frmx-replies">
						<span class="dashicons dashicons-buddicons-replies"></span>
						<?php echo esc_html( $monthly_replies ); ?>
					</span>
				</div>
			</div>
		</div>

		<!-- Average Daily -->
		<div class="frmx-stat-card frmx-stat-warning">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-performance"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( $avg_daily_posts ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Daily Avg', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<!-- Peak Hour -->
		<div class="frmx-stat-card frmx-stat-purple">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-clock"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( frmx_format_hour( $busiest_hour ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Peak Hour', 'forumax-pro' ); ?></span>
				<span class="frmx-stat-sublabel"><?php echo esc_html( $busiest_hour_count ); ?> <?php esc_html_e( 'posts', 'forumax-pro' ); ?></span>
			</div>
		</div>
	</section>

	<!-- Quick Insights Bar -->
	<section class="frmx-insights-bar">
		<div class="frmx-insight-pill frmx-pill-peak-hour">
			<span class="dashicons dashicons-clock"></span>
			<span class="frmx-pill-label"><?php esc_html_e( 'Peak Hour:', 'forumax-pro' ); ?></span>
			<strong><?php echo esc_html( frmx_format_hour( $busiest_hour ) ); ?></strong>
			<span class="frmx-pill-detail">(<?php echo esc_html( $busiest_hour_count ); ?> <?php esc_html_e( 'posts', 'forumax-pro' ); ?>)</span>
		</div>
		<div class="frmx-insight-pill frmx-pill-peak-day">
			<span class="dashicons dashicons-calendar-alt"></span>
			<span class="frmx-pill-label"><?php esc_html_e( 'Busiest Day:', 'forumax-pro' ); ?></span>
			<strong><?php echo esc_html( $day_names[ $busiest_day ] ?? '' ); ?></strong>
			<span class="frmx-pill-detail">(<?php echo esc_html( $busiest_day_count ); ?> <?php esc_html_e( 'posts', 'forumax-pro' ); ?>)</span>
		</div>
	</section>

	<!-- Main Activity Chart -->
	<section class="frmx-card frmx-activity-main-chart">
		<div class="frmx-card-header">
			<h2>
				<span class="dashicons dashicons-chart-area"></span>
				<?php esc_html_e( 'Activity Trends', 'forumax-pro' ); ?>
			</h2>
			<div class="frmx-chart-controls">
				<div class="frmx-chart-legend">
					<span class="frmx-legend-item frmx-legend-topics">
						<span class="frmx-legend-dot"></span>
						<?php esc_html_e( 'Topics', 'forumax-pro' ); ?>
					</span>
					<span class="frmx-legend-item frmx-legend-replies">
						<span class="frmx-legend-dot"></span>
						<?php esc_html_e( 'Replies', 'forumax-pro' ); ?>
					</span>
				</div>
			</div>
		</div>
		<div class="frmx-card-body">
			<canvas id="frmx-activity-chart" height="280"></canvas>
		</div>
	</section>

	<!-- Activity Analysis Grid -->
	<div class="frmx-activity-analysis-grid">
		<!-- Peak Hours Chart -->
		<section class="frmx-card frmx-peak-hours-card">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-clock"></span>
					<?php esc_html_e( 'Activity by Hour', 'forumax-pro' ); ?>
				</h2>
			</div>
			<div class="frmx-card-body">
				<canvas id="frmx-hours-chart" height="220"></canvas>
				<div class="frmx-chart-summary">
					<span class="dashicons dashicons-lightbulb"></span>
					<?php 
					printf(
						esc_html__( 'Your forum is most active around %s', 'forumax-pro' ),
						'<strong>' . esc_html( frmx_format_hour( $busiest_hour ) ) . '</strong>'
					); 
					?>
				</div>
			</div>
		</section>

		<!-- Day of Week Chart -->
		<section class="frmx-card frmx-days-card">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-calendar-alt"></span>
					<?php esc_html_e( 'Activity by Day', 'forumax-pro' ); ?>
				</h2>
			</div>
			<div class="frmx-card-body">
				<canvas id="frmx-days-chart" height="220"></canvas>
				<div class="frmx-chart-summary">
					<span class="dashicons dashicons-lightbulb"></span>
					<?php 
					printf(
						esc_html__( '%s sees the highest engagement', 'forumax-pro' ),
						'<strong>' . esc_html( $day_names[ $busiest_day ] ?? '' ) . '</strong>'
					); 
					?>
				</div>
			</div>
		</section>
	</div>

	<!-- Activity Breakdown Grid -->
	<div class="frmx-activity-breakdown-grid">
		<!-- Activity by Forum -->
		<section class="frmx-card frmx-forum-activity-card">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-category"></span>
					<?php esc_html_e( 'Activity by Forum', 'forumax-pro' ); ?>
				</h2>
				<span class="frmx-header-period"><?php esc_html_e( 'In selected period', 'forumax-pro' ); ?></span>
			</div>
			<div class="frmx-card-body">
				<?php if ( ! empty( $activity_by_forum ) ) :
					$max_activity = $activity_by_forum[0]->total_count ?? 1;
				?>
					<ul class="frmx-forum-activity-list">
						<?php foreach ( $activity_by_forum as $index => $forum ) : 
							$progress = ( $forum->total_count / $max_activity ) * 100;
						?>
							<li class="frmx-forum-activity-item">
								<div class="frmx-forum-rank"><?php echo esc_html( $index + 1 ); ?></div>
								<div class="frmx-forum-info">
									<span class="frmx-forum-name"><?php echo esc_html( $forum->forum_title ); ?></span>
									<div class="frmx-forum-bar">
										<div class="frmx-forum-progress" style="width: <?php echo esc_attr( $progress ); ?>%;"></div>
									</div>
								</div>
								<div class="frmx-forum-stats">
									<span class="frmx-fs-topics" title="<?php esc_attr_e( 'Topics', 'forumax-pro' ); ?>">
										<span class="dashicons dashicons-buddicons-topics"></span>
										<?php echo esc_html( $forum->topic_count ); ?>
									</span>
									<span class="frmx-fs-replies" title="<?php esc_attr_e( 'Replies', 'forumax-pro' ); ?>">
										<span class="dashicons dashicons-buddicons-replies"></span>
										<?php echo esc_html( $forum->reply_count ); ?>
									</span>
									<span class="frmx-fs-total">
										<?php echo esc_html( $forum->total_count ); ?>
									</span>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<div class="frmx-empty-state-sm">
						<p><?php esc_html_e( 'No forum activity in this period.', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Most Active Users -->
		<section class="frmx-card frmx-active-users-card">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-superhero"></span>
					<?php esc_html_e( 'Most Active Users', 'forumax-pro' ); ?>
				</h2>
				<span class="frmx-header-period"><?php esc_html_e( 'In selected period', 'forumax-pro' ); ?></span>
			</div>
			<div class="frmx-card-body">
				<?php if ( ! empty( $most_active_users ) ) : ?>
					<ul class="frmx-active-users-list">
						<?php foreach ( $most_active_users as $index => $user_data ) : 
							$user = get_userdata( $user_data->post_author );
							if ( ! $user ) continue;
							$medal = '';
							if ( $index === 0 ) $medal = '🥇';
							elseif ( $index === 1 ) $medal = '🥈';
							elseif ( $index === 2 ) $medal = '🥉';
						?>
							<li class="frmx-active-user-item <?php echo $index < 3 ? 'frmx-top-three' : ''; ?>">
								<span class="frmx-user-rank">
									<?php if ( $medal ) : ?>
										<span class="frmx-medal"><?php echo $medal; ?></span>
									<?php else : ?>
										<?php echo esc_html( $index + 1 ); ?>
									<?php endif; ?>
								</span>
								<?php echo get_avatar( $user_data->post_author, 40 ); ?>
								<div class="frmx-user-info">
									<span class="frmx-user-name"><?php echo esc_html( $user->display_name ); ?></span>
									<span class="frmx-user-posts">
										<?php 
										printf(
											esc_html( _n( '%d post', '%d posts', $user_data->post_count, 'forumax-pro' ) ),
											(int) $user_data->post_count
										); 
										?>
									</span>
								</div>
								<div class="frmx-user-score">
									<span class="frmx-score-value"><?php echo esc_html( $user_data->post_count ); ?></span>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<div class="frmx-empty-state-sm">
						<p><?php esc_html_e( 'No user activity in this period.', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</div>

	<!-- Activity Heatmap & Recent Activity Row (50/50 layout) -->
	<div class="frmx-activity-heatmap-row">
		<!-- Activity Heatmap -->
		<section class="frmx-card frmx-activity-heatmap">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-editor-table"></span>
					<?php esc_html_e( 'Activity Heatmap', 'forumax-pro' ); ?>
				</h2>
				<span class="frmx-header-hint"><?php esc_html_e( 'Darker colors indicate more activity', 'forumax-pro' ); ?></span>
			</div>
		<div class="frmx-card-body">
			<?php if ( ! empty( $heatmap_data ) ) : 
				// Build heatmap matrix
				$heatmap_matrix = [];
				$max_count = 1;
				foreach ( $heatmap_data as $cell ) {
					$day = (int) $cell->day;
					$hour = (int) $cell->hour;
					$count = (int) $cell->count;
					$heatmap_matrix[ $day ][ $hour ] = $count;
					if ( $count > $max_count ) $max_count = $count;
				}
			?>
				<div class="frmx-heatmap-container">
					<div class="frmx-heatmap-grid">
						<!-- Header row with hours -->
						<div class="frmx-heatmap-row frmx-heatmap-header">
							<div class="frmx-heatmap-label"></div>
							<?php for ( $h = 0; $h < 24; $h += 2 ) : ?>
								<div class="frmx-heatmap-hour-label"><?php echo esc_html( $h ); ?></div>
							<?php endfor; ?>
						</div>
						
						<!-- Data rows -->
						<?php for ( $d = 1; $d <= 7; $d++ ) : ?>
							<div class="frmx-heatmap-row">
								<div class="frmx-heatmap-label"><?php echo esc_html( $day_names_short[ $d ] ); ?></div>
								<?php for ( $h = 0; $h < 24; $h++ ) : 
									$count = $heatmap_matrix[ $d ][ $h ] ?? 0;
									$intensity = $max_count > 0 ? round( ( $count / $max_count ) * 100 ) : 0;
									$level = 0;
									if ( $intensity > 0 && $intensity <= 25 ) $level = 1;
									elseif ( $intensity > 25 && $intensity <= 50 ) $level = 2;
									elseif ( $intensity > 50 && $intensity <= 75 ) $level = 3;
									elseif ( $intensity > 75 ) $level = 4;
								?>
									<div class="frmx-heatmap-cell frmx-heat-<?php echo esc_attr( $level ); ?>" 
										title="<?php echo esc_attr( $day_names[ $d ] . ' ' . frmx_format_hour( $h ) . ': ' . $count . ' posts' ); ?>"
										data-count="<?php echo esc_attr( $count ); ?>">
									</div>
								<?php endfor; ?>
							</div>
						<?php endfor; ?>
					</div>
					
					<!-- Legend -->
					<div class="frmx-heatmap-legend">
						<span class="frmx-legend-text"><?php esc_html_e( 'Less', 'forumax-pro' ); ?></span>
						<div class="frmx-heatmap-cell frmx-heat-0"></div>
						<div class="frmx-heatmap-cell frmx-heat-1"></div>
						<div class="frmx-heatmap-cell frmx-heat-2"></div>
						<div class="frmx-heatmap-cell frmx-heat-3"></div>
						<div class="frmx-heatmap-cell frmx-heat-4"></div>
						<span class="frmx-legend-text"><?php esc_html_e( 'More', 'forumax-pro' ); ?></span>
					</div>
				</div>
			<?php else : ?>
				<div class="frmx-empty-state-sm">
					<p><?php esc_html_e( 'Not enough data to generate heatmap.', 'forumax-pro' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Recent Activity Feed -->
	<section class="frmx-card frmx-activity-feed-card">
		<div class="frmx-card-header">
			<h2>
				<span class="dashicons dashicons-update"></span>
				<?php esc_html_e( 'Recent Activity', 'forumax-pro' ); ?>
			</h2>
			<div class="frmx-activity-filter">
				<button class="frmx-filter-btn is-active" data-filter="all"><?php esc_html_e( 'All', 'forumax-pro' ); ?></button>
				<button class="frmx-filter-btn" data-filter="topic"><?php esc_html_e( 'Topics', 'forumax-pro' ); ?></button>
				<button class="frmx-filter-btn" data-filter="reply"><?php esc_html_e( 'Replies', 'forumax-pro' ); ?></button>
			</div>
		</div>
		<div class="frmx-card-body">
			<?php if ( $recent_activity && $recent_activity->have_posts() ) : ?>
				<ul class="frmx-activity-feed" id="frmx-activity-feed">
					<?php while ( $recent_activity->have_posts() ) : $recent_activity->the_post(); 
						$post_id   = get_the_ID();
						$post_type = get_post_type();
						$author_id = get_the_author_meta( 'ID' );
						$is_reply  = $post_type === 'reply';
						$topic_id  = $is_reply ? bbp_get_reply_topic_id( $post_id ) : $post_id;
						$forum_id  = bbp_get_topic_forum_id( $topic_id );
					?>
						<li class="frmx-feed-item" data-type="<?php echo esc_attr( $post_type ); ?>">
							<div class="frmx-feed-avatar">
								<?php echo get_avatar( $author_id, 44 ); ?>
								<span class="frmx-feed-type-badge frmx-type-<?php echo esc_attr( $post_type ); ?>">
									<span class="dashicons dashicons-<?php echo $is_reply ? 'buddicons-replies' : 'buddicons-topics'; ?>"></span>
								</span>
							</div>
							<div class="frmx-feed-content">
								<div class="frmx-feed-header">
									<strong class="frmx-feed-author"><?php the_author(); ?></strong>
									<span class="frmx-feed-action">
										<?php if ( $is_reply ) : ?>
											<?php esc_html_e( 'replied to', 'forumax-pro' ); ?>
										<?php else : ?>
											<?php esc_html_e( 'created', 'forumax-pro' ); ?>
										<?php endif; ?>
									</span>
								</div>
								<a href="<?php echo esc_url( get_permalink( $topic_id ) ); ?>" target="_blank" class="frmx-feed-title">
									<?php echo esc_html( get_the_title( $topic_id ) ); ?>
								</a>
								<div class="frmx-feed-meta">
									<span class="frmx-meta-forum">
										<span class="dashicons dashicons-category"></span>
										<?php echo esc_html( get_the_title( $forum_id ) ); ?>
									</span>
									<span class="frmx-meta-time">
										<span class="dashicons dashicons-clock"></span>
										<?php echo esc_html( human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) ) ); ?>
										<?php esc_html_e( 'ago', 'forumax-pro' ); ?>
									</span>
								</div>
							</div>
							<a href="<?php echo esc_url( get_permalink( $topic_id ) ); ?>" target="_blank" class="frmx-feed-link">
								<span class="dashicons dashicons-external"></span>
							</a>
						</li>
					<?php endwhile; wp_reset_postdata(); ?>
				</ul>
			<?php else : ?>
				<div class="frmx-empty-state">
					<span class="dashicons dashicons-format-chat"></span>
					<h4><?php esc_html_e( 'No Activity Yet', 'forumax-pro' ); ?></h4>
					<p><?php esc_html_e( 'Once users start creating topics and replies, activity will appear here.', 'forumax-pro' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>
	</div><!-- /.frmx-activity-heatmap-row -->
</div>

<!-- Pass data to JavaScript -->
<script type="text/javascript">
	var forumaxChartData = {
		activity: <?php echo wp_json_encode( $daily ); ?>,
		peakHours: <?php echo wp_json_encode( array_map( function( $h ) {
			return [ 'hour' => (int) $h->hour, 'count' => (int) $h->count ];
		}, $peak_hours ) ); ?>,
		dayOfWeek: <?php echo wp_json_encode( array_map( function( $d ) use ( $day_names_short ) {
			return [ 'day' => $day_names_short[ (int) $d->day ] ?? '', 'count' => (int) $d->count ];
		}, $day_of_week ) ); ?>
	};

	// Activity filter functionality
	jQuery(document).ready(function($) {
		$('.frmx-activity-filter .frmx-filter-btn').on('click', function() {
			var filter = $(this).data('filter');
			$('.frmx-filter-btn').removeClass('is-active');
			$(this).addClass('is-active');
			
			$('#frmx-activity-feed .frmx-feed-item').each(function() {
				if (filter === 'all' || $(this).data('type') === filter) {
					$(this).show();
				} else {
					$(this).hide();
				}
			});
		});
	});
</script>
