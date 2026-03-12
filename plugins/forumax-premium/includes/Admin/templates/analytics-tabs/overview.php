<?php
/**
 * Analytics Overview Tab Template
 *
 * Enhanced overview with polished UI/UX and better visual hierarchy.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Extract data.
$stats        = $tab_data['stats'] ?? [];
$trends       = $tab_data['trends'] ?? [];
$resolution   = $tab_data['resolution'] ?? [];
$top_topics   = $tab_data['top_topics'] ?? [];
$top_forums   = $tab_data['top_forums'] ?? [];
$contributors = $tab_data['contributors'] ?? [];
$engagement   = $tab_data['engagement'] ?? [];

// Calculate some additional metrics.
$total_posts = ( $stats['total_topics'] ?? 0 ) + ( $stats['total_replies'] ?? 0 );
?>

<div class="frmx-tab-content frmx-tab-overview">
	<!-- Tab Header -->
	<header class="frmx-tab-header">
		<h1 class="frmx-tab-heading">
			<span class="dashicons dashicons-dashboard"></span>
			<?php esc_html_e( 'Overview', 'forumax-pro' ); ?>
		</h1>
		<p class="frmx-tab-description"><?php esc_html_e( 'Get a snapshot of your forum\'s performance at a glance.', 'forumax-pro' ); ?></p>
	</header>

	<!-- Stats Overview -->
	<section class="frmx-overview-stats-grid">
		<!-- Total Forums -->
		<div class="frmx-stat-card frmx-stat-primary">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-buddicons-forums"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $stats['total_forums'] ?? 0 ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Forums', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<!-- Total Topics -->
		<div class="frmx-stat-card frmx-stat-info">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-buddicons-topics"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $stats['total_topics'] ?? 0 ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Topics', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<!-- Total Replies -->
		<div class="frmx-stat-card frmx-stat-success">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-buddicons-replies"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $stats['total_replies'] ?? 0 ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Replies', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<!-- Total Users -->
		<div class="frmx-stat-card frmx-stat-warning">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-groups"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $stats['total_users'] ?? 0 ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Users', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<!-- Resolution Rate -->
		<div class="frmx-stat-card frmx-stat-purple">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-yes-alt"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( ( $stats['resolution_rate'] ?? 0 ) . '%' ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Resolved', 'forumax-pro' ); ?></span>
			</div>
		</div>
	</section>

	<!-- Charts Section -->
	<div class="frmx-overview-charts">
		<!-- Activity Trends Chart -->
		<section class="frmx-card frmx-activity-trends-card">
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
				<canvas id="frmx-activity-chart" height="250"></canvas>
			</div>
		</section>

		<!-- Resolution Status -->
		<section class="frmx-card frmx-resolution-status-card">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-chart-pie"></span>
					<?php esc_html_e( 'Resolution Status', 'forumax-pro' ); ?>
				</h2>
			</div>
			<div class="frmx-card-body">
				<div class="frmx-resolution-visual">
					<div class="frmx-resolution-chart-wrap">
						<canvas id="frmx-resolution-chart" height="180"></canvas>
					</div>
					<div class="frmx-resolution-legend">
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=topic&frmx_filter=solved' ) ); ?>" class="frmx-legend-item-row frmx-row-solved frmx-legend-link">
							<span class="frmx-legend-dot"></span>
							<span class="frmx-legend-label"><?php esc_html_e( 'Solved', 'forumax-pro' ); ?></span>
							<span class="frmx-legend-value"><?php echo esc_html( number_format_i18n( $resolution['solved'] ?? 0 ) ); ?></span>
						</a>
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=topic&post_status=publish' ) ); ?>" class="frmx-legend-item-row frmx-row-open frmx-legend-link">
							<span class="frmx-legend-dot"></span>
							<span class="frmx-legend-label"><?php esc_html_e( 'Open', 'forumax-pro' ); ?></span>
							<span class="frmx-legend-value"><?php echo esc_html( number_format_i18n( $resolution['open'] ?? 0 ) ); ?></span>
						</a>
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=topic&post_status=closed' ) ); ?>" class="frmx-legend-item-row frmx-row-closed frmx-legend-link">
							<span class="frmx-legend-dot"></span>
							<span class="frmx-legend-label"><?php esc_html_e( 'Closed', 'forumax-pro' ); ?></span>
							<span class="frmx-legend-value"><?php echo esc_html( number_format_i18n( $resolution['closed'] ?? 0 ) ); ?></span>
						</a>
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=topic&frmx_filter=no_replies' ) ); ?>" class="frmx-legend-item-row frmx-row-noreply frmx-legend-link">
							<span class="frmx-legend-dot"></span>
							<span class="frmx-legend-label"><?php esc_html_e( 'No Replies', 'forumax-pro' ); ?></span>
							<span class="frmx-legend-value"><?php echo esc_html( number_format_i18n( $resolution['no_replies'] ?? 0 ) ); ?></span>
						</a>
					</div>
				</div>
			</div>
		</section>
	</div>

	<!-- Lists Section -->
	<div class="frmx-overview-lists">
		<!-- Top Topics -->
		<section class="frmx-card frmx-top-list-card">
			<div class="frmx-card-header frmx-header-gold">
				<h2>
					<span class="dashicons dashicons-star-filled"></span>
					<?php esc_html_e( 'Popular Topics', 'forumax-pro' ); ?>
				</h2>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=forumax-analytics&tab=views' ) ); ?>" class="frmx-view-all-btn">
					<?php esc_html_e( 'View All', 'forumax-pro' ); ?>
					<span class="dashicons dashicons-arrow-right-alt2"></span>
				</a>
			</div>
			<div class="frmx-card-body">
				<?php if ( ! empty( $top_topics ) ) : ?>
					<div class="frmx-ranked-list">
						<?php foreach ( $top_topics as $index => $topic ) : ?>
							<div class="frmx-ranked-item">
								<span class="frmx-rank <?php echo $index < 3 ? 'frmx-rank-top' : ''; ?>">
									<?php echo $index === 0 ? '🥇' : ( $index === 1 ? '🥈' : ( $index === 2 ? '🥉' : esc_html( $index + 1 ) ) ); ?>
								</span>
								<div class="frmx-item-content">
									<a href="<?php echo esc_url( $topic['permalink'] ); ?>" target="_blank" class="frmx-item-title">
										<?php echo esc_html( wp_trim_words( $topic['title'], 8, '...' ) ); ?>
									</a>
									<span class="frmx-item-meta"><?php echo esc_html( $topic['reply_count'] ); ?> <?php esc_html_e( 'replies', 'forumax-pro' ); ?></span>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div class="frmx-empty-state-sm">
						<span class="dashicons dashicons-format-chat"></span>
						<p><?php esc_html_e( 'No topics yet. Create your first topic!', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Top Forums -->
		<section class="frmx-card frmx-top-list-card">
			<div class="frmx-card-header frmx-header-purple">
				<h2>
					<span class="dashicons dashicons-category"></span>
					<?php esc_html_e( 'Active Forums', 'forumax-pro' ); ?>
				</h2>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=forumax-analytics&tab=views' ) ); ?>" class="frmx-view-all-btn">
					<?php esc_html_e( 'View All', 'forumax-pro' ); ?>
					<span class="dashicons dashicons-arrow-right-alt2"></span>
				</a>
			</div>
			<div class="frmx-card-body">
				<?php if ( ! empty( $top_forums ) ) : ?>
					<div class="frmx-ranked-list">
						<?php foreach ( $top_forums as $index => $forum ) : ?>
							<div class="frmx-ranked-item">
								<span class="frmx-rank <?php echo $index < 3 ? 'frmx-rank-top' : ''; ?>">
									<?php echo $index === 0 ? '🥇' : ( $index === 1 ? '🥈' : ( $index === 2 ? '🥉' : esc_html( $index + 1 ) ) ); ?>
								</span>
								<div class="frmx-item-content">
									<a href="<?php echo esc_url( $forum['permalink'] ); ?>" target="_blank" class="frmx-item-title">
										<?php echo esc_html( $forum['title'] ); ?>
									</a>
									<span class="frmx-item-meta"><?php echo esc_html( $forum['topic_count'] ); ?> <?php esc_html_e( 'topics', 'forumax-pro' ); ?></span>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div class="frmx-empty-state-sm">
						<span class="dashicons dashicons-category"></span>
						<p><?php esc_html_e( 'No forums found.', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Top Contributors -->
		<section class="frmx-card frmx-top-list-card">
			<div class="frmx-card-header frmx-header-green">
				<h2>
					<span class="dashicons dashicons-superhero-alt"></span>
					<?php esc_html_e( 'Top Contributors', 'forumax-pro' ); ?>
				</h2>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=forumax-analytics&tab=contributors' ) ); ?>" class="frmx-view-all-btn">
					<?php esc_html_e( 'View All', 'forumax-pro' ); ?>
					<span class="dashicons dashicons-arrow-right-alt2"></span>
				</a>
			</div>
			<div class="frmx-card-body">
				<?php if ( ! empty( $contributors ) ) : ?>
					<div class="frmx-contributors-grid">
						<?php foreach ( $contributors as $index => $contributor ) : ?>
							<div class="frmx-contributor-card <?php echo $index === 0 ? 'frmx-contributor-champion' : ''; ?>">
								<?php if ( $index === 0 ) : ?>
									<span class="frmx-champion-crown">👑</span>
								<?php endif; ?>
								<span class="frmx-contributor-medal">
									<?php echo $index === 0 ? '🥇' : ( $index === 1 ? '🥈' : ( $index === 2 ? '🥉' : '' ) ); ?>
								</span>
								<img src="<?php echo esc_url( $contributor['avatar'] ); ?>" 
									alt="<?php echo esc_attr( $contributor['name'] ); ?>"
									class="frmx-contributor-avatar">
								<span class="frmx-contributor-name"><?php echo esc_html( $contributor['name'] ); ?></span>
								<span class="frmx-contributor-posts"><?php echo esc_html( $contributor['total_posts'] ); ?> <?php esc_html_e( 'posts', 'forumax-pro' ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div class="frmx-empty-state-sm">
						<span class="dashicons dashicons-admin-users"></span>
						<p><?php esc_html_e( 'No contributors yet.', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</div>

	<!-- Engagement Summary -->
	<section class="frmx-card frmx-engagement-summary-card">
		<div class="frmx-card-header frmx-gradient-header">
			<h2>
				<span class="dashicons dashicons-chart-pie"></span>
				<?php esc_html_e( 'User Engagement', 'forumax-pro' ); ?>
				<span class="frmx-header-badge"><?php esc_html_e( 'Last 30 Days', 'forumax-pro' ); ?></span>
			</h2>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=forumax-analytics&tab=engagement' ) ); ?>" class="frmx-view-all-btn frmx-btn-white">
				<?php esc_html_e( 'View Details', 'forumax-pro' ); ?>
				<span class="dashicons dashicons-arrow-right-alt2"></span>
			</a>
		</div>
		<div class="frmx-card-body">
			<div class="frmx-engagement-cards">
				<div class="frmx-engage-card frmx-card-active">
					<div class="frmx-engage-icon">
						<span class="dashicons dashicons-admin-users"></span>
					</div>
					<div class="frmx-engage-data">
						<span class="frmx-engage-value"><?php echo esc_html( number_format_i18n( $engagement['active_users'] ?? 0 ) ); ?></span>
						<span class="frmx-engage-label"><?php esc_html_e( 'Active Users', 'forumax-pro' ); ?></span>
					</div>
				</div>
				<div class="frmx-engage-card frmx-card-new">
					<div class="frmx-engage-icon">
						<span class="dashicons dashicons-plus-alt2"></span>
					</div>
					<div class="frmx-engage-data">
						<span class="frmx-engage-value"><?php echo esc_html( number_format_i18n( $engagement['new_users'] ?? 0 ) ); ?></span>
						<span class="frmx-engage-label"><?php esc_html_e( 'New Users', 'forumax-pro' ); ?></span>
					</div>
				</div>
				<div class="frmx-engage-card frmx-card-avg">
					<div class="frmx-engage-icon">
						<span class="dashicons dashicons-edit"></span>
					</div>
					<div class="frmx-engage-data">
						<span class="frmx-engage-value"><?php echo esc_html( $engagement['avg_posts_per_user'] ?? 0 ); ?></span>
						<span class="frmx-engage-label"><?php esc_html_e( 'Avg Posts/User', 'forumax-pro' ); ?></span>
					</div>
				</div>
				<div class="frmx-engage-card frmx-card-returning">
					<div class="frmx-engage-icon">
						<span class="dashicons dashicons-update"></span>
					</div>
					<div class="frmx-engage-data">
						<span class="frmx-engage-value"><?php echo esc_html( number_format_i18n( $engagement['returning_users'] ?? 0 ) ); ?></span>
						<span class="frmx-engage-label"><?php esc_html_e( 'Returning Users', 'forumax-pro' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>

<!-- Pass data to JavaScript -->
<script type="text/javascript">
	var forumaxChartData = {
		activity: <?php echo wp_json_encode( $trends ); ?>,
		resolution: {
			solved: <?php echo esc_js( $resolution['solved'] ?? 0 ); ?>,
			closed: <?php echo esc_js( $resolution['closed'] ?? 0 ); ?>,
			open: <?php echo esc_js( $resolution['open'] ?? 0 ); ?>,
			noReplies: <?php echo esc_js( $resolution['no_replies'] ?? 0 ); ?>
		}
	};
</script>
