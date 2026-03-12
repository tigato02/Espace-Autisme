<?php
/**
 * Analytics Template
 *
 * Displays comprehensive forum analytics with charts and metrics.
 * This page is only accessible to users on the Promax plan.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Forumax_Pro\Admin\Analytics;

// Get analytics data
$analytics_data = Analytics::get_analytics_data( '30days' );
$overview       = $analytics_data['overview'];
$trends         = $analytics_data['activity_trends'];
$engagement     = $analytics_data['user_engagement'];
$top_topics     = $analytics_data['top_topics'];
$top_forums     = $analytics_data['top_forums'];
$contributors   = $analytics_data['top_contributors'];
$resolution     = $analytics_data['resolution_stats'];
?>

<div class="wrap frmx-analytics-wrap">
	<div class="frmx-analytics">
		<!-- Analytics Header -->
		<header class="frmx-analytics-header">
			<div class="frmx-analytics-header-left">
				<div class="frmx-analytics-logo">
					<img src="<?php echo esc_url( FORUMAX_IMG . 'logo.svg' ); ?>"
						alt="<?php esc_attr_e( 'Forumax Logo', 'forumax-pro' ); ?>">
				</div>
				<div class="frmx-analytics-header-text">
					<h1>
						<?php esc_html_e( 'Analytics', 'forumax-pro' ); ?>
						<span class="frmx-promax-badge"><?php esc_html_e( 'Promax', 'forumax-pro' ); ?></span>
					</h1>
					<p><?php esc_html_e( 'Track your forum performance with actionable insights', 'forumax-pro' ); ?></p>
				</div>
			</div>
			<div class="frmx-analytics-header-right">
				<div class="frmx-period-selector">
					<select id="frmx-analytics-period">
						<option value="7days"><?php esc_html_e( 'Last 7 Days', 'forumax-pro' ); ?></option>
						<option value="30days" selected><?php esc_html_e( 'Last 30 Days', 'forumax-pro' ); ?></option>
						<option value="90days"><?php esc_html_e( 'Last 90 Days', 'forumax-pro' ); ?></option>
						<option value="year"><?php esc_html_e( 'Last Year', 'forumax-pro' ); ?></option>
					</select>
				</div>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=forumax' ) ); ?>"
					class="frmx-btn frmx-btn-secondary">
					<span class="dashicons dashicons-arrow-left-alt"></span>
					<?php esc_html_e( 'Dashboard', 'forumax-pro' ); ?>
				</a>
			</div>
		</header>

		<!-- Overview Cards -->
		<section class="frmx-analytics-overview">
			<div class="frmx-overview-grid">
				<!-- Total Forums -->
				<div class="frmx-overview-card frmx-card-forums">
					<div class="frmx-card-icon">
						<span class="dashicons dashicons-buddicons-forums"></span>
					</div>
					<div class="frmx-card-content">
						<span class="frmx-card-value"><?php echo esc_html( number_format_i18n( $overview['total_forums'] ) ); ?></span>
						<span class="frmx-card-label"><?php esc_html_e( 'Total Forums', 'forumax-pro' ); ?></span>
					</div>
				</div>

				<!-- Total Topics -->
				<div class="frmx-overview-card frmx-card-topics">
					<div class="frmx-card-icon">
						<span class="dashicons dashicons-buddicons-topics"></span>
					</div>
					<div class="frmx-card-content">
						<span class="frmx-card-value"><?php echo esc_html( number_format_i18n( $overview['total_topics'] ) ); ?></span>
						<span class="frmx-card-label"><?php esc_html_e( 'Total Topics', 'forumax-pro' ); ?></span>
					</div>
				</div>

				<!-- Total Replies -->
				<div class="frmx-overview-card frmx-card-replies">
					<div class="frmx-card-icon">
						<span class="dashicons dashicons-buddicons-replies"></span>
					</div>
					<div class="frmx-card-content">
						<span class="frmx-card-value"><?php echo esc_html( number_format_i18n( $overview['total_replies'] ) ); ?></span>
						<span class="frmx-card-label"><?php esc_html_e( 'Total Replies', 'forumax-pro' ); ?></span>
					</div>
				</div>

				<!-- Total Users -->
				<div class="frmx-overview-card frmx-card-users">
					<div class="frmx-card-icon">
						<span class="dashicons dashicons-groups"></span>
					</div>
					<div class="frmx-card-content">
						<span class="frmx-card-value"><?php echo esc_html( number_format_i18n( $overview['total_users'] ) ); ?></span>
						<span class="frmx-card-label"><?php esc_html_e( 'Total Users', 'forumax-pro' ); ?></span>
					</div>
				</div>

				<!-- Solved Topics -->
				<div class="frmx-overview-card frmx-card-solved">
					<div class="frmx-card-icon">
						<span class="dashicons dashicons-yes-alt"></span>
					</div>
					<div class="frmx-card-content">
						<span class="frmx-card-value"><?php echo esc_html( number_format_i18n( $overview['solved_topics'] ) ); ?></span>
						<span class="frmx-card-label"><?php esc_html_e( 'Solved Topics', 'forumax-pro' ); ?></span>
					</div>
					<span class="frmx-card-badge frmx-badge-success">
						<?php echo esc_html( $overview['resolution_rate'] ); ?>%
					</span>
				</div>

				<!-- Avg Replies per Topic -->
				<div class="frmx-overview-card frmx-card-avg">
					<div class="frmx-card-icon">
						<span class="dashicons dashicons-chart-bar"></span>
					</div>
					<div class="frmx-card-content">
						<span class="frmx-card-value"><?php echo esc_html( $overview['avg_replies'] ); ?></span>
						<span class="frmx-card-label"><?php esc_html_e( 'Avg Replies/Topic', 'forumax-pro' ); ?></span>
					</div>
				</div>
			</div>
		</section>

		<!-- Main Analytics Content -->
		<div class="frmx-analytics-content">
			<!-- Left Column -->
			<div class="frmx-analytics-main">
				<!-- Activity Trends Chart -->
				<section class="frmx-card frmx-activity-chart">
					<div class="frmx-card-header">
						<h2>
							<span class="dashicons dashicons-chart-line"></span>
							<?php esc_html_e( 'Activity Trends', 'forumax-pro' ); ?>
						</h2>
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
					<div class="frmx-card-body">
						<canvas id="frmx-activity-chart" height="300"></canvas>
					</div>
				</section>

				<!-- Resolution Status -->
				<section class="frmx-card frmx-resolution-stats">
					<div class="frmx-card-header">
						<h2>
							<span class="dashicons dashicons-editor-help"></span>
							<?php esc_html_e( 'Topic Resolution Status', 'forumax-pro' ); ?>
						</h2>
					</div>
					<div class="frmx-card-body">
						<div class="frmx-resolution-grid">
							<div class="frmx-resolution-chart">
								<canvas id="frmx-resolution-chart" height="200"></canvas>
							</div>
							<div class="frmx-resolution-details">
								<div class="frmx-resolution-item frmx-item-solved">
									<span class="frmx-resolution-dot"></span>
									<span class="frmx-resolution-label"><?php esc_html_e( 'Solved', 'forumax-pro' ); ?></span>
									<span class="frmx-resolution-value"><?php echo esc_html( $resolution['solved'] ); ?></span>
									<span class="frmx-resolution-pct"><?php echo esc_html( $resolution['solved_pct'] ); ?>%</span>
								</div>
								<div class="frmx-resolution-item frmx-item-closed">
									<span class="frmx-resolution-dot"></span>
									<span class="frmx-resolution-label"><?php esc_html_e( 'Closed', 'forumax-pro' ); ?></span>
									<span class="frmx-resolution-value"><?php echo esc_html( $resolution['closed'] ); ?></span>
									<span class="frmx-resolution-pct"><?php echo esc_html( $resolution['closed_pct'] ); ?>%</span>
								</div>
								<div class="frmx-resolution-item frmx-item-open">
									<span class="frmx-resolution-dot"></span>
									<span class="frmx-resolution-label"><?php esc_html_e( 'Open', 'forumax-pro' ); ?></span>
									<span class="frmx-resolution-value"><?php echo esc_html( $resolution['open'] ); ?></span>
									<span class="frmx-resolution-pct"><?php echo esc_html( round( ( $resolution['open'] / max( $resolution['total'], 1 ) ) * 100, 1 ) ); ?>%</span>
								</div>
								<div class="frmx-resolution-item frmx-item-noreply">
									<span class="frmx-resolution-dot"></span>
									<span class="frmx-resolution-label"><?php esc_html_e( 'No Replies', 'forumax-pro' ); ?></span>
									<span class="frmx-resolution-value"><?php echo esc_html( $resolution['no_replies'] ); ?></span>
									<span class="frmx-resolution-pct"><?php echo esc_html( $resolution['no_reply_pct'] ); ?>%</span>
								</div>
							</div>
						</div>
					</div>
				</section>

				<!-- Top Topics -->
				<section class="frmx-card frmx-top-topics">
					<div class="frmx-card-header">
						<h2>
							<span class="dashicons dashicons-star-filled"></span>
							<?php esc_html_e( 'Top Topics by Engagement', 'forumax-pro' ); ?>
						</h2>
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=topic' ) ); ?>" class="frmx-view-all">
							<?php esc_html_e( 'View All', 'forumax-pro' ); ?>
						</a>
					</div>
					<div class="frmx-card-body">
						<?php if ( ! empty( $top_topics ) ) : ?>
							<div class="frmx-topics-table">
								<div class="frmx-table-header">
									<span class="frmx-col-rank">#</span>
									<span class="frmx-col-topic"><?php esc_html_e( 'Topic', 'forumax-pro' ); ?></span>
									<span class="frmx-col-forum"><?php esc_html_e( 'Forum', 'forumax-pro' ); ?></span>
									<span class="frmx-col-replies"><?php esc_html_e( 'Replies', 'forumax-pro' ); ?></span>
									<span class="frmx-col-views"><?php esc_html_e( 'Views', 'forumax-pro' ); ?></span>
								</div>
								<?php foreach ( $top_topics as $index => $topic ) : ?>
									<div class="frmx-table-row">
										<span class="frmx-col-rank frmx-rank-<?php echo esc_attr( $index + 1 ); ?>"><?php echo esc_html( $index + 1 ); ?></span>
										<div class="frmx-col-topic">
											<a href="<?php echo esc_url( $topic['permalink'] ); ?>" target="_blank" class="frmx-topic-title">
												<?php echo esc_html( wp_trim_words( $topic['title'], 8, '...' ) ); ?>
											</a>
											<span class="frmx-topic-author">
												<?php echo esc_html( sprintf( __( 'by %s', 'forumax-pro' ), $topic['author'] ) ); ?>
											</span>
										</div>
										<span class="frmx-col-forum"><?php echo esc_html( $topic['forum_title'] ); ?></span>
										<span class="frmx-col-replies">
											<span class="dashicons dashicons-admin-comments"></span>
											<?php echo esc_html( number_format_i18n( $topic['reply_count'] ) ); ?>
										</span>
										<span class="frmx-col-views">
											<span class="dashicons dashicons-visibility"></span>
											<?php echo esc_html( number_format_i18n( $topic['view_count'] ) ); ?>
										</span>
									</div>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<div class="frmx-empty-state">
								<span class="dashicons dashicons-format-chat"></span>
								<p><?php esc_html_e( 'No topics found with engagement data.', 'forumax-pro' ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</section>

				<!-- Top Forums -->
				<section class="frmx-card frmx-top-forums">
					<div class="frmx-card-header">
						<h2>
							<span class="dashicons dashicons-category"></span>
							<?php esc_html_e( 'Top Forums by Activity', 'forumax-pro' ); ?>
						</h2>
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=forum' ) ); ?>" class="frmx-view-all">
							<?php esc_html_e( 'View All', 'forumax-pro' ); ?>
						</a>
					</div>
					<div class="frmx-card-body">
						<?php if ( ! empty( $top_forums ) ) : ?>
							<div class="frmx-forums-list">
								<?php foreach ( $top_forums as $index => $forum ) : 
									$max_topics = ! empty( $top_forums[0]['topic_count'] ) ? $top_forums[0]['topic_count'] : 1;
									$progress   = ( $forum['topic_count'] / $max_topics ) * 100;
								?>
									<div class="frmx-forum-item">
										<div class="frmx-forum-info">
											<span class="frmx-forum-rank"><?php echo esc_html( $index + 1 ); ?></span>
											<a href="<?php echo esc_url( $forum['permalink'] ); ?>" target="_blank" class="frmx-forum-title">
												<?php echo esc_html( $forum['title'] ); ?>
											</a>
										</div>
										<div class="frmx-forum-stats">
											<span class="frmx-stat-topics" title="<?php esc_attr_e( 'Topics', 'forumax-pro' ); ?>">
												<span class="dashicons dashicons-buddicons-topics"></span>
												<?php echo esc_html( number_format_i18n( $forum['topic_count'] ) ); ?>
											</span>
											<span class="frmx-stat-replies" title="<?php esc_attr_e( 'Replies', 'forumax-pro' ); ?>">
												<span class="dashicons dashicons-buddicons-replies"></span>
												<?php echo esc_html( number_format_i18n( $forum['reply_count'] ) ); ?>
											</span>
										</div>
										<div class="frmx-forum-progress">
											<div class="frmx-progress-bar" style="width: <?php echo esc_attr( $progress ); ?>%;"></div>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<div class="frmx-empty-state">
								<span class="dashicons dashicons-category"></span>
								<p><?php esc_html_e( 'No forums found.', 'forumax-pro' ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</section>
			</div>

			<!-- Right Column / Sidebar -->
			<div class="frmx-analytics-sidebar">
				<!-- User Engagement -->
				<section class="frmx-card frmx-user-engagement">
					<div class="frmx-card-header">
						<h2>
							<span class="dashicons dashicons-chart-pie"></span>
							<?php esc_html_e( 'User Engagement', 'forumax-pro' ); ?>
						</h2>
					</div>
					<div class="frmx-card-body">
						<div class="frmx-engagement-grid">
							<div class="frmx-engagement-item">
								<div class="frmx-engagement-icon frmx-icon-active">
									<span class="dashicons dashicons-admin-users"></span>
								</div>
								<div class="frmx-engagement-data">
									<span class="frmx-engagement-value"><?php echo esc_html( number_format_i18n( $engagement['active_users'] ) ); ?></span>
									<span class="frmx-engagement-label"><?php esc_html_e( 'Active Users (30d)', 'forumax-pro' ); ?></span>
								</div>
							</div>
							<div class="frmx-engagement-item">
								<div class="frmx-engagement-icon frmx-icon-new">
									<span class="dashicons dashicons-admin-users"></span>
								</div>
								<div class="frmx-engagement-data">
									<span class="frmx-engagement-value"><?php echo esc_html( number_format_i18n( $engagement['new_users'] ) ); ?></span>
									<span class="frmx-engagement-label"><?php esc_html_e( 'New Users (30d)', 'forumax-pro' ); ?></span>
								</div>
							</div>
							<div class="frmx-engagement-item">
								<div class="frmx-engagement-icon frmx-icon-posts">
									<span class="dashicons dashicons-edit"></span>
								</div>
								<div class="frmx-engagement-data">
									<span class="frmx-engagement-value"><?php echo esc_html( $engagement['avg_posts_per_user'] ); ?></span>
									<span class="frmx-engagement-label"><?php esc_html_e( 'Avg Posts/User', 'forumax-pro' ); ?></span>
								</div>
							</div>
							<div class="frmx-engagement-item">
								<div class="frmx-engagement-icon frmx-icon-return">
									<span class="dashicons dashicons-update"></span>
								</div>
								<div class="frmx-engagement-data">
									<span class="frmx-engagement-value"><?php echo esc_html( number_format_i18n( $engagement['returning_users'] ) ); ?></span>
									<span class="frmx-engagement-label"><?php esc_html_e( 'Returning Users', 'forumax-pro' ); ?></span>
								</div>
							</div>
						</div>
					</div>
				</section>

				<!-- Top Contributors -->
				<section class="frmx-card frmx-top-contributors">
					<div class="frmx-card-header">
						<h2>
							<span class="dashicons dashicons-superhero"></span>
							<?php esc_html_e( 'Top Contributors', 'forumax-pro' ); ?>
						</h2>
					</div>
					<div class="frmx-card-body">
						<?php if ( ! empty( $contributors ) ) : ?>
							<ul class="frmx-contributors-list">
								<?php foreach ( $contributors as $index => $contributor ) : ?>
									<li class="frmx-contributor-item">
										<span class="frmx-contributor-rank frmx-rank-<?php echo esc_attr( $index + 1 ); ?>">
											<?php if ( $index === 0 ) : ?>
												<span class="dashicons dashicons-awards"></span>
											<?php else : ?>
												<?php echo esc_html( $index + 1 ); ?>
											<?php endif; ?>
										</span>
										<img src="<?php echo esc_url( $contributor['avatar'] ); ?>" 
											alt="<?php echo esc_attr( $contributor['name'] ); ?>"
											class="frmx-contributor-avatar">
										<div class="frmx-contributor-info">
											<a href="<?php echo esc_url( $contributor['profile_url'] ); ?>" 
												target="_blank" 
												class="frmx-contributor-name">
												<?php echo esc_html( $contributor['name'] ); ?>
											</a>
											<div class="frmx-contributor-stats">
												<span title="<?php esc_attr_e( 'Topics', 'forumax-pro' ); ?>">
													<span class="dashicons dashicons-buddicons-topics"></span>
													<?php echo esc_html( $contributor['topic_count'] ); ?>
												</span>
												<span title="<?php esc_attr_e( 'Replies', 'forumax-pro' ); ?>">
													<span class="dashicons dashicons-buddicons-replies"></span>
													<?php echo esc_html( $contributor['reply_count'] ); ?>
												</span>
											</div>
										</div>
										<span class="frmx-contributor-total"><?php echo esc_html( $contributor['total_posts'] ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php else : ?>
							<div class="frmx-empty-state">
								<span class="dashicons dashicons-groups"></span>
								<p><?php esc_html_e( 'No contributors found.', 'forumax-pro' ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</section>

				<!-- Quick Insights -->
				<section class="frmx-card frmx-quick-insights">
					<div class="frmx-card-header frmx-gradient-header">
						<h2>
							<span class="dashicons dashicons-lightbulb"></span>
							<?php esc_html_e( 'Quick Insights', 'forumax-pro' ); ?>
						</h2>
					</div>
					<div class="frmx-card-body">
						<ul class="frmx-insights-list">
							<?php if ( $resolution['no_reply_pct'] > 20 ) : ?>
								<li class="frmx-insight-item frmx-insight-warning">
									<span class="dashicons dashicons-warning"></span>
									<span class="frmx-insight-text">
										<?php 
										printf(
											esc_html__( '%s%% of topics have no replies. Consider engaging more with unanswered questions.', 'forumax-pro' ),
											esc_html( $resolution['no_reply_pct'] )
										); 
										?>
									</span>
								</li>
							<?php endif; ?>

							<?php if ( $overview['resolution_rate'] > 50 ) : ?>
								<li class="frmx-insight-item frmx-insight-success">
									<span class="dashicons dashicons-yes-alt"></span>
									<span class="frmx-insight-text">
										<?php 
										printf(
											esc_html__( 'Great job! %s%% resolution rate shows strong community support.', 'forumax-pro' ),
											esc_html( $overview['resolution_rate'] )
										); 
										?>
									</span>
								</li>
							<?php endif; ?>

							<?php if ( $engagement['active_users'] > 10 ) : ?>
								<li class="frmx-insight-item frmx-insight-info">
									<span class="dashicons dashicons-chart-line"></span>
									<span class="frmx-insight-text">
										<?php 
										printf(
											esc_html__( '%s users actively participated in the last 30 days.', 'forumax-pro' ),
											esc_html( number_format_i18n( $engagement['active_users'] ) )
										); 
										?>
									</span>
								</li>
							<?php endif; ?>

							<?php if ( $overview['avg_replies'] < 2 ) : ?>
								<li class="frmx-insight-item frmx-insight-notice">
									<span class="dashicons dashicons-info"></span>
									<span class="frmx-insight-text">
										<?php esc_html_e( 'Average replies per topic is low. Consider promoting discussions or sending engagement reminders.', 'forumax-pro' ); ?>
									</span>
								</li>
							<?php endif; ?>

							<?php if ( empty( $top_topics ) && empty( $resolution['no_reply_pct'] ) && $overview['avg_replies'] >= 2 && $overview['resolution_rate'] <= 50 ) : ?>
								<li class="frmx-insight-item frmx-insight-info">
									<span class="dashicons dashicons-thumbs-up"></span>
									<span class="frmx-insight-text">
										<?php esc_html_e( 'Your forum is running smoothly. Keep up the great work!', 'forumax-pro' ); ?>
									</span>
								</li>
							<?php endif; ?>
						</ul>
					</div>
				</section>
			</div>
		</div>
	</div>
</div>

<!-- Pass data to JavaScript -->
<script type="text/javascript">
	var forumaxChartData = {
		activity: <?php echo wp_json_encode( $trends ); ?>,
		resolution: {
			solved: <?php echo esc_js( $resolution['solved'] ); ?>,
			closed: <?php echo esc_js( $resolution['closed'] ); ?>,
			open: <?php echo esc_js( $resolution['open'] ); ?>,
			noReplies: <?php echo esc_js( $resolution['no_replies'] ); ?>
		}
	};
</script>
