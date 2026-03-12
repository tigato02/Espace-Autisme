<?php
/**
 * Analytics Engagement Tab Template
 *
 * Enhanced engagement tracking with user segments, peak activity, and scoring.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Extract data.
$user_engagement    = $tab_data['user_engagement'] ?? [];
$retention_rate     = $tab_data['retention_rate'] ?? 0;
$subscribed_topics  = $tab_data['subscribed_topics'] ?? 0;
$subscribed_forums  = $tab_data['subscribed_forums'] ?? 0;
$user_growth        = $tab_data['user_growth'] ?? [];
$total_votes        = $tab_data['total_votes'] ?? 0;
$engagement_score   = $tab_data['engagement_score'] ?? [ 'score' => 0, 'grade' => 'D', 'label' => '', 'color' => 'warning' ];
$user_segments      = $tab_data['user_segments'] ?? [];
$peak_activity      = $tab_data['peak_activity'] ?? [];
$top_engaged_users  = $tab_data['top_engaged_users'] ?? [];
$activity_breakdown = $tab_data['activity_breakdown'] ?? [];
$insights           = $tab_data['insights'] ?? [];
?>

<div class="frmx-tab-content frmx-tab-engagement">
	<!-- Tab Header -->
	<header class="frmx-tab-header">
		<h1 class="frmx-tab-heading">
			<span class="dashicons dashicons-heart"></span>
			<?php esc_html_e( 'Engagement', 'forumax-pro' ); ?>
		</h1>
		<p class="frmx-tab-description"><?php esc_html_e( 'Understand user engagement patterns and retention metrics.', 'forumax-pro' ); ?></p>
	</header>

	<!-- Engagement Hero Section -->
	<section class="frmx-engagement-hero">
		<!-- Engagement Score Card -->
		<div class="frmx-engagement-score-card frmx-score-<?php echo esc_attr( $engagement_score['color'] ); ?>">
			<div class="frmx-score-gauge">
				<svg viewBox="0 0 120 120" class="frmx-gauge-svg">
					<circle class="frmx-gauge-bg" cx="60" cy="60" r="54" fill="none" stroke-width="12"/>
					<circle class="frmx-gauge-fill" cx="60" cy="60" r="54" fill="none" stroke-width="12"
						stroke-dasharray="339.29" 
						stroke-dashoffset="<?php echo esc_attr( 339.29 - ( 339.29 * $engagement_score['score'] / 100 ) ); ?>"
						transform="rotate(-90 60 60)"/>
				</svg>
				<div class="frmx-score-center">
					<span class="frmx-score-grade"><?php echo esc_html( $engagement_score['grade'] ); ?></span>
					<span class="frmx-score-value"><?php echo esc_html( $engagement_score['score'] ); ?></span>
				</div>
			</div>
			<div class="frmx-score-info">
				<h3><?php esc_html_e( 'Engagement Score', 'forumax-pro' ); ?></h3>
				<span class="frmx-score-label"><?php echo esc_html( $engagement_score['label'] ); ?></span>
			</div>
		</div>

		<!-- Key Metrics Grid -->
		<div class="frmx-engagement-metrics-grid">
			<div class="frmx-engage-metric frmx-metric-active">
				<div class="frmx-metric-icon">
					<span class="dashicons dashicons-admin-users"></span>
				</div>
				<div class="frmx-metric-data">
					<span class="frmx-metric-value"><?php echo esc_html( number_format_i18n( $user_engagement['active_users'] ?? 0 ) ); ?></span>
					<span class="frmx-metric-label"><?php esc_html_e( 'Active Users', 'forumax-pro' ); ?></span>
				</div>
				<span class="frmx-metric-period"><?php esc_html_e( 'Last 30 days', 'forumax-pro' ); ?></span>
			</div>

			<div class="frmx-engage-metric frmx-metric-retention">
				<div class="frmx-metric-icon">
					<span class="dashicons dashicons-update"></span>
				</div>
				<div class="frmx-metric-data">
					<span class="frmx-metric-value"><?php echo esc_html( $retention_rate ); ?>%</span>
					<span class="frmx-metric-label"><?php esc_html_e( 'Retention Rate', 'forumax-pro' ); ?></span>
				</div>
			</div>

			<div class="frmx-engage-metric frmx-metric-new">
				<div class="frmx-metric-icon">
					<span class="dashicons dashicons-plus-alt2"></span>
				</div>
				<div class="frmx-metric-data">
					<span class="frmx-metric-value"><?php echo esc_html( number_format_i18n( $user_engagement['new_users'] ?? 0 ) ); ?></span>
					<span class="frmx-metric-label"><?php esc_html_e( 'New Users', 'forumax-pro' ); ?></span>
				</div>
				<span class="frmx-metric-period"><?php esc_html_e( 'Last 30 days', 'forumax-pro' ); ?></span>
			</div>

			<div class="frmx-engage-metric frmx-metric-returning">
				<div class="frmx-metric-icon">
					<span class="dashicons dashicons-groups"></span>
				</div>
				<div class="frmx-metric-data">
					<span class="frmx-metric-value"><?php echo esc_html( number_format_i18n( $user_engagement['returning_users'] ?? 0 ) ); ?></span>
					<span class="frmx-metric-label"><?php esc_html_e( 'Returning Users', 'forumax-pro' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<!-- Main Content Grid -->
	<div class="frmx-engagement-main-grid">
		<!-- Left Column -->
		<div class="frmx-engagement-left">
			<!-- User Activity Chart -->
			<section class="frmx-card frmx-user-activity-chart">
				<div class="frmx-card-header">
					<h2>
						<span class="dashicons dashicons-chart-area"></span>
						<?php esc_html_e( 'User Activity Trend', 'forumax-pro' ); ?>
					</h2>
					<div class="frmx-chart-legend">
						<span class="frmx-legend-item frmx-legend-active">
							<span class="frmx-legend-dot"></span>
							<?php esc_html_e( 'Active', 'forumax-pro' ); ?>
						</span>
						<span class="frmx-legend-item frmx-legend-new-users">
							<span class="frmx-legend-dot"></span>
							<?php esc_html_e( 'New', 'forumax-pro' ); ?>
						</span>
					</div>
				</div>
				<div class="frmx-card-body">
					<?php if ( ! empty( $user_growth ) ) : ?>
						<canvas id="frmx-user-growth-chart" height="280"></canvas>
					<?php else : ?>
						<div class="frmx-empty-state-sm">
							<p><?php esc_html_e( 'Not enough data to show user growth trend.', 'forumax-pro' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<!-- User Segments -->
			<section class="frmx-card frmx-user-segments">
				<div class="frmx-card-header">
					<h2>
						<span class="dashicons dashicons-groups"></span>
						<?php esc_html_e( 'User Segments', 'forumax-pro' ); ?>
					</h2>
					<span class="frmx-header-badge"><?php echo esc_html( number_format_i18n( $user_segments['total_active'] ?? 0 ) ); ?> <?php esc_html_e( 'active', 'forumax-pro' ); ?></span>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-segments-visual">
						<div class="frmx-segment-chart">
							<canvas id="frmx-segments-chart" height="180"></canvas>
						</div>
						<div class="frmx-segments-list">
							<div class="frmx-segment-item frmx-segment-power">
								<div class="frmx-segment-dot"></div>
								<div class="frmx-segment-info">
									<span class="frmx-segment-label"><?php esc_html_e( 'Power Users', 'forumax-pro' ); ?></span>
									<span class="frmx-segment-desc"><?php esc_html_e( '10+ posts/month', 'forumax-pro' ); ?></span>
								</div>
								<span class="frmx-segment-count"><?php echo esc_html( $user_segments['power'] ?? 0 ); ?></span>
								<span class="frmx-segment-pct"><?php echo esc_html( $user_segments['pct']['power'] ?? 0 ); ?>%</span>
							</div>
							<div class="frmx-segment-item frmx-segment-regular">
								<div class="frmx-segment-dot"></div>
								<div class="frmx-segment-info">
									<span class="frmx-segment-label"><?php esc_html_e( 'Regular Users', 'forumax-pro' ); ?></span>
									<span class="frmx-segment-desc"><?php esc_html_e( '3-9 posts/month', 'forumax-pro' ); ?></span>
								</div>
								<span class="frmx-segment-count"><?php echo esc_html( $user_segments['regular'] ?? 0 ); ?></span>
								<span class="frmx-segment-pct"><?php echo esc_html( $user_segments['pct']['regular'] ?? 0 ); ?>%</span>
							</div>
							<div class="frmx-segment-item frmx-segment-casual">
								<div class="frmx-segment-dot"></div>
								<div class="frmx-segment-info">
									<span class="frmx-segment-label"><?php esc_html_e( 'Casual Users', 'forumax-pro' ); ?></span>
									<span class="frmx-segment-desc"><?php esc_html_e( '1-2 posts/month', 'forumax-pro' ); ?></span>
								</div>
								<span class="frmx-segment-count"><?php echo esc_html( $user_segments['casual'] ?? 0 ); ?></span>
								<span class="frmx-segment-pct"><?php echo esc_html( $user_segments['pct']['casual'] ?? 0 ); ?>%</span>
							</div>
							<div class="frmx-segment-item frmx-segment-dormant">
								<div class="frmx-segment-dot"></div>
								<div class="frmx-segment-info">
									<span class="frmx-segment-label"><?php esc_html_e( 'Dormant', 'forumax-pro' ); ?></span>
									<span class="frmx-segment-desc"><?php esc_html_e( 'Inactive 30+ days', 'forumax-pro' ); ?></span>
								</div>
								<span class="frmx-segment-count frmx-count-muted"><?php echo esc_html( $user_segments['dormant'] ?? 0 ); ?></span>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Retention Analysis -->
			<section class="frmx-card frmx-retention-card">
				<div class="frmx-card-header">
					<h2>
						<span class="dashicons dashicons-update"></span>
						<?php esc_html_e( 'Retention Analysis', 'forumax-pro' ); ?>
					</h2>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-retention-visual">
						<div class="frmx-retention-gauge">
							<svg viewBox="0 0 100 100" class="frmx-retention-svg">
								<circle class="frmx-retention-bg" cx="50" cy="50" r="40" fill="none" stroke-width="10"/>
								<circle class="frmx-retention-fill <?php echo $retention_rate >= 50 ? 'frmx-fill-good' : ( $retention_rate >= 25 ? 'frmx-fill-ok' : 'frmx-fill-low' ); ?>" 
									cx="50" cy="50" r="40" fill="none" stroke-width="10"
									stroke-dasharray="<?php echo esc_attr( ( $retention_rate / 100 ) * 251.2 ); ?>, 251.2"
									transform="rotate(-90 50 50)"/>
							</svg>
							<div class="frmx-retention-center">
								<span class="frmx-retention-value"><?php echo esc_html( $retention_rate ); ?>%</span>
								<span class="frmx-retention-label"><?php esc_html_e( 'Retained', 'forumax-pro' ); ?></span>
							</div>
						</div>
						<div class="frmx-retention-info">
							<?php if ( $retention_rate >= 50 ) : ?>
								<div class="frmx-retention-status frmx-status-good">
									<span class="dashicons dashicons-yes-alt"></span>
									<p><?php esc_html_e( 'Excellent! Over half of your users return to contribute.', 'forumax-pro' ); ?></p>
								</div>
							<?php elseif ( $retention_rate >= 25 ) : ?>
								<div class="frmx-retention-status frmx-status-ok">
									<span class="dashicons dashicons-info"></span>
									<p><?php esc_html_e( 'Moderate retention. Consider strategies to boost engagement.', 'forumax-pro' ); ?></p>
								</div>
							<?php else : ?>
								<div class="frmx-retention-status frmx-status-low">
									<span class="dashicons dashicons-warning"></span>
									<p><?php esc_html_e( 'Low retention. Focus on user experience and reminders.', 'forumax-pro' ); ?></p>
								</div>
							<?php endif; ?>

							<div class="frmx-retention-tips">
								<h4><?php esc_html_e( 'Quick Tips', 'forumax-pro' ); ?></h4>
								<ul>
									<li><span class="dashicons dashicons-email-alt"></span> <?php esc_html_e( 'Email notifications for replies', 'forumax-pro' ); ?></li>
									<li><span class="dashicons dashicons-awards"></span> <?php esc_html_e( 'Reward active contributors', 'forumax-pro' ); ?></li>
									<li><span class="dashicons dashicons-admin-comments"></span> <?php esc_html_e( 'Respond quickly to topics', 'forumax-pro' ); ?></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>

		<!-- Right Sidebar -->
		<div class="frmx-engagement-sidebar">
			<!-- Peak Activity -->
			<?php if ( ! empty( $peak_activity ) ) : ?>
			<section class="frmx-card frmx-peak-activity">
				<div class="frmx-card-header frmx-header-info">
					<h2>
						<span class="dashicons dashicons-clock"></span>
						<?php esc_html_e( 'Peak Activity Times', 'forumax-pro' ); ?>
					</h2>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-peak-summary">
						<div class="frmx-peak-item">
							<span class="frmx-peak-icon">🕐</span>
							<div class="frmx-peak-info">
								<span class="frmx-peak-label"><?php esc_html_e( 'Peak Hour', 'forumax-pro' ); ?></span>
								<span class="frmx-peak-value">
									<?php 
									$peak_hour = $peak_activity['peak_hour'] ?? 0;
									echo esc_html( sprintf( '%02d:00 - %02d:00', $peak_hour, ( $peak_hour + 1 ) % 24 ) ); 
									?>
								</span>
							</div>
						</div>
						<div class="frmx-peak-item">
							<span class="frmx-peak-icon">📅</span>
							<div class="frmx-peak-info">
								<span class="frmx-peak-label"><?php esc_html_e( 'Peak Day', 'forumax-pro' ); ?></span>
								<span class="frmx-peak-value"><?php echo esc_html( $peak_activity['peak_day'] ?? 'N/A' ); ?></span>
							</div>
						</div>
					</div>
					<div class="frmx-hourly-chart">
						<h4><?php esc_html_e( 'Hourly Distribution', 'forumax-pro' ); ?></h4>
						<div class="frmx-hourly-bars">
							<?php 
							$max = max( 1, $peak_activity['max_hourly'] ?? 1 );
							for ( $i = 0; $i < 24; $i += 2 ) :
								$val = ( $peak_activity['hourly'][ $i ] ?? 0 ) + ( $peak_activity['hourly'][ $i + 1 ] ?? 0 );
								$pct = round( ( $val / ( $max * 2 ) ) * 100 );
							?>
							<div class="frmx-hour-bar" title="<?php echo esc_attr( sprintf( '%02d:00 - %02d:00: %d posts', $i, $i + 2, $val ) ); ?>">
								<div class="frmx-hour-fill" style="height: <?php echo esc_attr( max( 5, $pct ) ); ?>%;"></div>
								<span class="frmx-hour-label"><?php echo esc_html( $i ); ?></span>
							</div>
							<?php endfor; ?>
						</div>
					</div>
				</div>
			</section>
			<?php endif; ?>

			<!-- Activity Breakdown -->
			<section class="frmx-card frmx-activity-breakdown">
				<div class="frmx-card-header">
					<h2>
						<span class="dashicons dashicons-chart-pie"></span>
						<?php esc_html_e( 'Activity Breakdown', 'forumax-pro' ); ?>
					</h2>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-breakdown-visual">
						<div class="frmx-breakdown-bar">
							<div class="frmx-breakdown-topics" style="width: <?php echo esc_attr( $activity_breakdown['pct']['topics'] ?? 0 ); ?>%;"></div>
							<div class="frmx-breakdown-replies" style="width: <?php echo esc_attr( $activity_breakdown['pct']['replies'] ?? 0 ); ?>%;"></div>
						</div>
						<div class="frmx-breakdown-legend">
							<div class="frmx-breakdown-item frmx-item-topics">
								<span class="frmx-bd-dot"></span>
								<span class="frmx-bd-label"><?php esc_html_e( 'Topics', 'forumax-pro' ); ?></span>
								<span class="frmx-bd-value"><?php echo esc_html( number_format_i18n( $activity_breakdown['topics'] ?? 0 ) ); ?></span>
							</div>
							<div class="frmx-breakdown-item frmx-item-replies">
								<span class="frmx-bd-dot"></span>
								<span class="frmx-bd-label"><?php esc_html_e( 'Replies', 'forumax-pro' ); ?></span>
								<span class="frmx-bd-value"><?php echo esc_html( number_format_i18n( $activity_breakdown['replies'] ?? 0 ) ); ?></span>
							</div>
						</div>
						<div class="frmx-breakdown-ratio">
							<?php esc_html_e( 'Reply Ratio:', 'forumax-pro' ); ?>
							<strong><?php echo esc_html( $activity_breakdown['ratio'] ?? 0 ); ?>x</strong>
						</div>
					</div>
				</div>
			</section>

			<!-- Top Engaged Users -->
			<?php if ( ! empty( $top_engaged_users ) ) : ?>
			<section class="frmx-card frmx-top-engaged">
				<div class="frmx-card-header frmx-header-primary">
					<h2>
						<span class="dashicons dashicons-star-filled"></span>
						<?php esc_html_e( 'Most Engaged Users', 'forumax-pro' ); ?>
					</h2>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-engaged-list">
						<?php foreach ( $top_engaged_users as $index => $user ) :
							$user_data = get_userdata( $user->user_id );
							if ( ! $user_data ) continue;
						?>
						<div class="frmx-engaged-item">
							<span class="frmx-engaged-rank <?php echo $index < 3 ? 'frmx-rank-top' : ''; ?>">
								<?php echo $index === 0 ? '🥇' : ( $index === 1 ? '🥈' : ( $index === 2 ? '🥉' : esc_html( $index + 1 ) ) ); ?>
							</span>
							<?php echo get_avatar( $user->user_id, 36 ); ?>
							<div class="frmx-engaged-info">
								<span class="frmx-engaged-name"><?php echo esc_html( $user_data->display_name ); ?></span>
								<span class="frmx-engaged-stats">
									<?php echo esc_html( $user->topics ); ?> <?php esc_html_e( 'topics', 'forumax-pro' ); ?> • 
									<?php echo esc_html( $user->replies ); ?> <?php esc_html_e( 'replies', 'forumax-pro' ); ?>
								</span>
							</div>
							<span class="frmx-engaged-total"><?php echo esc_html( $user->total_posts ); ?></span>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
			<?php endif; ?>

			<!-- Subscriptions -->
			<section class="frmx-card frmx-subscriptions-card">
				<div class="frmx-card-header">
					<h2>
						<span class="dashicons dashicons-bell"></span>
						<?php esc_html_e( 'Subscriptions', 'forumax-pro' ); ?>
					</h2>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-subs-grid">
						<div class="frmx-sub-item">
							<span class="frmx-sub-icon">📝</span>
							<div class="frmx-sub-data">
								<span class="frmx-sub-value"><?php echo esc_html( number_format_i18n( $subscribed_topics ) ); ?></span>
								<span class="frmx-sub-label"><?php esc_html_e( 'Topics', 'forumax-pro' ); ?></span>
							</div>
						</div>
						<div class="frmx-sub-item">
							<span class="frmx-sub-icon">💬</span>
							<div class="frmx-sub-data">
								<span class="frmx-sub-value"><?php echo esc_html( number_format_i18n( $subscribed_forums ) ); ?></span>
								<span class="frmx-sub-label"><?php esc_html_e( 'Forums', 'forumax-pro' ); ?></span>
							</div>
						</div>
					</div>
					<div class="frmx-subs-total">
						<span><?php esc_html_e( 'Total', 'forumax-pro' ); ?></span>
						<strong><?php echo esc_html( number_format_i18n( $subscribed_topics + $subscribed_forums ) ); ?></strong>
					</div>
				</div>
			</section>
		</div>
	</div>

	<!-- Insights -->
	<?php if ( ! empty( $insights ) ) : ?>
	<section class="frmx-card frmx-engagement-insights-card">
		<div class="frmx-card-header frmx-gradient-header">
			<h2>
				<span class="dashicons dashicons-lightbulb"></span>
				<?php esc_html_e( 'Engagement Insights', 'forumax-pro' ); ?>
			</h2>
		</div>
		<div class="frmx-card-body">
			<div class="frmx-insights-grid">
				<?php foreach ( $insights as $insight ) : ?>
				<div class="frmx-insight-card frmx-insight-<?php echo esc_attr( $insight['type'] ); ?>">
					<span class="dashicons dashicons-<?php echo esc_attr( $insight['icon'] ); ?>"></span>
					<p><?php echo wp_kses_post( $insight['message'] ); ?></p>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>
</div>

<!-- Pass data to JavaScript -->
<script type="text/javascript">
	var forumaxChartData = {
		userGrowth: <?php echo wp_json_encode( $user_growth ); ?>,
		userSegments: {
			power: <?php echo esc_js( $user_segments['power'] ?? 0 ); ?>,
			regular: <?php echo esc_js( $user_segments['regular'] ?? 0 ); ?>,
			casual: <?php echo esc_js( $user_segments['casual'] ?? 0 ); ?>
		},
		labels: {
			power: '<?php esc_html_e( 'Power Users', 'forumax-pro' ); ?>',
			regular: '<?php esc_html_e( 'Regular Users', 'forumax-pro' ); ?>',
			casual: '<?php esc_html_e( 'Casual Users', 'forumax-pro' ); ?>',
			active: '<?php esc_html_e( 'Active Users', 'forumax-pro' ); ?>',
			newUsers: '<?php esc_html_e( 'New Users', 'forumax-pro' ); ?>'
		}
	};
</script>
