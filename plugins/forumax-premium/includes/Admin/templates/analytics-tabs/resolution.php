<?php
/**
 * Analytics Resolution Tab Template
 *
 * Enhanced resolution tracking with health score, insights, and performance metrics.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Extract data.
$stats              = $tab_data['stats'] ?? [];
$trend              = $tab_data['trend'] ?? [];
$awaiting_response  = $tab_data['awaiting_response'] ?? null;
$avg_response_time  = $tab_data['avg_response_time'] ?? __( 'N/A', 'forumax-pro' );
$by_forum           = $tab_data['by_forum'] ?? [];
$top_solvers        = $tab_data['top_solvers'] ?? [];
$time_breakdown     = $tab_data['time_breakdown'] ?? [];
$health_score       = $tab_data['health_score'] ?? [ 'score' => 0, 'grade' => 'D', 'label' => '', 'color' => 'warning' ];
$recently_resolved  = $tab_data['recently_resolved'] ?? null;
$insights           = $tab_data['insights'] ?? [];
?>

<div class="frmx-tab-content frmx-tab-resolution">
	<!-- Tab Header -->
	<header class="frmx-tab-header">
		<h1 class="frmx-tab-heading">
			<span class="dashicons dashicons-yes-alt"></span>
			<?php esc_html_e( 'Resolution', 'forumax-pro' ); ?>
		</h1>
		<p class="frmx-tab-description"><?php esc_html_e( 'Track how effectively topics are being resolved in your forum.', 'forumax-pro' ); ?></p>
	</header>

	<!-- Health Score & Key Stats -->
	<section class="frmx-resolution-hero">
		<!-- Health Score Card -->
		<div class="frmx-health-score-card frmx-health-<?php echo esc_attr( $health_score['color'] ); ?>">
			<div class="frmx-health-gauge">
				<svg viewBox="0 0 120 120" class="frmx-gauge-svg">
					<circle class="frmx-gauge-bg" cx="60" cy="60" r="54" fill="none" stroke-width="12"/>
					<circle class="frmx-gauge-fill" cx="60" cy="60" r="54" fill="none" stroke-width="12"
						stroke-dasharray="339.29" 
						stroke-dashoffset="<?php echo esc_attr( 339.29 - ( 339.29 * $health_score['score'] / 100 ) ); ?>"
						transform="rotate(-90 60 60)"/>
				</svg>
				<div class="frmx-health-center">
					<span class="frmx-health-grade"><?php echo esc_html( $health_score['grade'] ); ?></span>
					<span class="frmx-health-score"><?php echo esc_html( $health_score['score'] ); ?></span>
				</div>
			</div>
			<div class="frmx-health-info">
				<h3><?php esc_html_e( 'Forum Health', 'forumax-pro' ); ?></h3>
				<span class="frmx-health-label"><?php echo esc_html( $health_score['label'] ); ?></span>
			</div>
		</div>

		<!-- Key Metrics Grid -->
	<div class="frmx-resolution-stats-grid">
		<div class="frmx-stat-card frmx-stat-primary">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-yes-alt"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( ( $stats['solved_pct'] ?? 0 ) . '%' ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Resolution Rate', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-info">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-clock"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( $avg_response_time ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Avg Response', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-warning">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-editor-help"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $stats['no_replies'] ?? 0 ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Need Replies', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-success">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-unlock"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $stats['open'] ?? 0 ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Open Topics', 'forumax-pro' ); ?></span>
			</div>
		</div>
	</div>
	</section>

	<!-- Main Content Grid -->
	<div class="frmx-resolution-main-grid">
		<!-- Left Column -->
		<div class="frmx-resolution-left">

			<!-- Resolution Trend -->
			<section class="frmx-card frmx-resolution-trend-card">
				<div class="frmx-card-header">
					<h2>
						<span class="dashicons dashicons-chart-area"></span>
						<?php esc_html_e( 'Resolution Activity', 'forumax-pro' ); ?>
					</h2>
					<div class="frmx-chart-legend">
						<span class="frmx-legend-item frmx-legend-solved">
							<span class="frmx-legend-dot"></span>
							<?php esc_html_e( 'Solved', 'forumax-pro' ); ?>
						</span>
						<span class="frmx-legend-item frmx-legend-new">
							<span class="frmx-legend-dot"></span>
							<?php esc_html_e( 'New Topics', 'forumax-pro' ); ?>
						</span>
					</div>
				</div>
				<div class="frmx-card-body">
					<?php if ( ! empty( $trend ) ) : ?>
						<canvas id="frmx-resolution-trend-chart" height="280"></canvas>
					<?php else : ?>
						<div class="frmx-empty-state-sm">
							<p><?php esc_html_e( 'Not enough data to show trend.', 'forumax-pro' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<!-- Topics Awaiting Response -->
			<section class="frmx-card frmx-awaiting-response-card">
				<div class="frmx-card-header frmx-header-warning">
					<h2>
						<span class="dashicons dashicons-warning"></span>
						<?php esc_html_e( 'Topics Needing Attention', 'forumax-pro' ); ?>
					</h2>
					<span class="frmx-header-count"><?php echo esc_html( number_format_i18n( $stats['no_replies'] ?? 0 ) ); ?></span>
				</div>
				<div class="frmx-card-body">
					<?php if ( $awaiting_response && $awaiting_response->have_posts() ) : ?>
						<div class="frmx-awaiting-list-enhanced">
							<?php while ( $awaiting_response->have_posts() ) : $awaiting_response->the_post(); 
								$topic_id = get_the_ID();
								$waiting_hours = ( current_time( 'timestamp' ) - get_the_time( 'U' ) ) / 3600;
								$urgency = 'low';
								if ( $waiting_hours > 72 ) {
									$urgency = 'critical';
								} elseif ( $waiting_hours > 24 ) {
									$urgency = 'high';
								} elseif ( $waiting_hours > 6 ) {
									$urgency = 'medium';
								}
							?>
								<div class="frmx-awaiting-item-enhanced frmx-urgency-<?php echo esc_attr( $urgency ); ?>">
									<div class="frmx-urgency-indicator"></div>
									<div class="frmx-awaiting-content">
										<a href="<?php echo esc_url( get_permalink() ); ?>" target="_blank" class="frmx-awaiting-title">
											<?php the_title(); ?>
										</a>
										<div class="frmx-awaiting-meta">
											<?php echo get_avatar( get_the_author_meta( 'ID' ), 20 ); ?>
											<span><?php the_author(); ?></span>
											<span class="frmx-separator">•</span>
											<span><?php echo esc_html( get_the_title( bbp_get_topic_forum_id( $topic_id ) ) ); ?></span>
										</div>
									</div>
									<div class="frmx-awaiting-action">
										<span class="frmx-waiting-time">
											<?php echo esc_html( human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) ) ); ?>
										</span>
										<a href="<?php echo esc_url( get_permalink() ); ?>" target="_blank" class="frmx-btn-respond">
											<?php esc_html_e( 'Reply', 'forumax-pro' ); ?>
										</a>
									</div>
								</div>
							<?php endwhile; wp_reset_postdata(); ?>
						</div>
					<?php else : ?>
						<div class="frmx-empty-state-success">
							<span class="frmx-success-icon">🎉</span>
							<h3><?php esc_html_e( 'All Caught Up!', 'forumax-pro' ); ?></h3>
							<p><?php esc_html_e( 'Every topic has at least one response. Great job!', 'forumax-pro' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</section>
		</div>

		<!-- Right Sidebar -->
		<div class="frmx-resolution-sidebar">
			<!-- Topic Status Overview -->
			<section class="frmx-card frmx-status-distribution-sidebar">
				<div class="frmx-card-header">
					<h2>
						<span class="dashicons dashicons-chart-pie"></span>
						<?php esc_html_e( 'Topic Status', 'forumax-pro' ); ?>
					</h2>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-status-chart-sidebar">
						<canvas id="frmx-resolution-chart" height="180"></canvas>
					</div>
					<div class="frmx-status-legend-sidebar">
						<?php $open_pct = ( $stats['total'] ?? 0 ) > 0 ? round( ( ( $stats['open'] ?? 0 ) / $stats['total'] ) * 100, 1 ) : 0; ?>
						<div class="frmx-legend-row frmx-legend-solved">
							<span class="frmx-legend-dot"></span>
							<span class="frmx-legend-label"><?php esc_html_e( 'Solved', 'forumax-pro' ); ?></span>
							<span class="frmx-legend-value"><?php echo esc_html( $stats['solved_pct'] ?? 0 ); ?>%</span>
						</div>
						<div class="frmx-legend-row frmx-legend-open">
							<span class="frmx-legend-dot"></span>
							<span class="frmx-legend-label"><?php esc_html_e( 'Open', 'forumax-pro' ); ?></span>
							<span class="frmx-legend-value"><?php echo esc_html( $open_pct ); ?>%</span>
						</div>
						<div class="frmx-legend-row frmx-legend-closed">
							<span class="frmx-legend-dot"></span>
							<span class="frmx-legend-label"><?php esc_html_e( 'Closed', 'forumax-pro' ); ?></span>
							<span class="frmx-legend-value"><?php echo esc_html( $stats['closed_pct'] ?? 0 ); ?>%</span>
						</div>
						<div class="frmx-legend-row frmx-legend-noreply">
							<span class="frmx-legend-dot"></span>
							<span class="frmx-legend-label"><?php esc_html_e( 'No Replies', 'forumax-pro' ); ?></span>
							<span class="frmx-legend-value"><?php echo esc_html( $stats['no_reply_pct'] ?? 0 ); ?>%</span>
						</div>
					</div>
				</div>
			</section>

			<!-- Resolution Time Breakdown -->
			<?php if ( ! empty( $time_breakdown['counts'] ) && $time_breakdown['total'] > 0 ) : ?>
			<section class="frmx-card frmx-time-breakdown">
				<div class="frmx-card-header">
					<h2>
						<span class="dashicons dashicons-performance"></span>
						<?php esc_html_e( 'Resolution Speed', 'forumax-pro' ); ?>
					</h2>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-time-breakdown-list">
						<div class="frmx-time-item frmx-time-fast">
							<div class="frmx-time-icon">⚡</div>
							<div class="frmx-time-info">
								<span class="frmx-time-label"><?php esc_html_e( 'Within 1 Hour', 'forumax-pro' ); ?></span>
								<span class="frmx-time-count"><?php echo esc_html( $time_breakdown['counts']['within_1h'] ); ?></span>
							</div>
							<span class="frmx-time-pct"><?php echo esc_html( $time_breakdown['percentages']['within_1h'] ); ?>%</span>
						</div>
						<div class="frmx-time-item frmx-time-good">
							<div class="frmx-time-icon">✓</div>
							<div class="frmx-time-info">
								<span class="frmx-time-label"><?php esc_html_e( 'Within 24 Hours', 'forumax-pro' ); ?></span>
								<span class="frmx-time-count"><?php echo esc_html( $time_breakdown['counts']['within_24h'] ); ?></span>
							</div>
							<span class="frmx-time-pct"><?php echo esc_html( $time_breakdown['percentages']['within_24h'] ); ?>%</span>
						</div>
						<div class="frmx-time-item frmx-time-ok">
							<div class="frmx-time-icon">📅</div>
							<div class="frmx-time-info">
								<span class="frmx-time-label"><?php esc_html_e( 'Within a Week', 'forumax-pro' ); ?></span>
								<span class="frmx-time-count"><?php echo esc_html( $time_breakdown['counts']['within_week'] ); ?></span>
							</div>
							<span class="frmx-time-pct"><?php echo esc_html( $time_breakdown['percentages']['within_week'] ); ?>%</span>
						</div>
						<div class="frmx-time-item frmx-time-slow">
							<div class="frmx-time-icon">🐢</div>
							<div class="frmx-time-info">
								<span class="frmx-time-label"><?php esc_html_e( 'Over a Week', 'forumax-pro' ); ?></span>
								<span class="frmx-time-count"><?php echo esc_html( $time_breakdown['counts']['over_week'] ); ?></span>
							</div>
							<span class="frmx-time-pct"><?php echo esc_html( $time_breakdown['percentages']['over_week'] ); ?>%</span>
						</div>
					</div>
				</div>
			</section>
			<?php endif; ?>

			<!-- Top Problem Solvers -->
			<?php if ( ! empty( $top_solvers ) ) : ?>
			<section class="frmx-card frmx-top-solvers">
				<div class="frmx-card-header frmx-header-success">
					<h2>
						<span class="dashicons dashicons-superhero-alt"></span>
						<?php esc_html_e( 'Top Problem Solvers', 'forumax-pro' ); ?>
					</h2>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-solvers-list">
						<?php foreach ( $top_solvers as $index => $solver ) :
							$user = get_userdata( $solver->post_author );
							if ( ! $user ) continue;
						?>
						<div class="frmx-solver-item">
							<span class="frmx-solver-rank <?php echo $index < 3 ? 'frmx-rank-top' : ''; ?>">
								<?php echo $index === 0 ? '🏆' : ( $index === 1 ? '🥈' : ( $index === 2 ? '🥉' : esc_html( $index + 1 ) ) ); ?>
							</span>
							<?php echo get_avatar( $solver->post_author, 36 ); ?>
							<span class="frmx-solver-name"><?php echo esc_html( $user->display_name ); ?></span>
							<span class="frmx-solver-count">
								<span class="dashicons dashicons-yes-alt"></span>
								<?php echo esc_html( $solver->solved_count ); ?>
							</span>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
			<?php endif; ?>

			<!-- Resolution by Forum -->
			<?php if ( ! empty( $by_forum ) ) : ?>
			<section class="frmx-card frmx-resolution-by-forum">
				<div class="frmx-card-header">
					<h2>
						<span class="dashicons dashicons-category"></span>
						<?php esc_html_e( 'By Forum', 'forumax-pro' ); ?>
					</h2>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-forum-list-enhanced">
						<?php foreach ( array_slice( $by_forum, 0, 6 ) as $forum ) : ?>
						<div class="frmx-forum-item-enhanced">
							<div class="frmx-forum-header">
								<span class="frmx-forum-title"><?php echo esc_html( $forum['title'] ); ?></span>
								<span class="frmx-forum-rate <?php echo $forum['resolution_pct'] >= 50 ? 'frmx-rate-good' : 'frmx-rate-low'; ?>">
									<?php echo esc_html( $forum['resolution_pct'] ); ?>%
								</span>
							</div>
							<div class="frmx-forum-bar">
								<div class="frmx-forum-fill <?php echo $forum['resolution_pct'] >= 50 ? 'frmx-fill-good' : 'frmx-fill-low'; ?>" 
									style="width: <?php echo esc_attr( $forum['resolution_pct'] ); ?>%;"></div>
							</div>
							<span class="frmx-forum-stats"><?php echo esc_html( $forum['solved'] ); ?>/<?php echo esc_html( $forum['total'] ); ?> <?php esc_html_e( 'solved', 'forumax-pro' ); ?></span>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
			<?php endif; ?>
		</div>
	</div>

	<!-- Insights -->
	<?php if ( ! empty( $insights ) ) : ?>
	<section class="frmx-card frmx-resolution-insights">
		<div class="frmx-card-header frmx-gradient-header">
			<h2>
				<span class="dashicons dashicons-lightbulb"></span>
				<?php esc_html_e( 'Resolution Insights', 'forumax-pro' ); ?>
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
		resolution: {
			solved: <?php echo esc_js( $stats['solved'] ?? 0 ); ?>,
			closed: <?php echo esc_js( $stats['closed'] ?? 0 ); ?>,
			open: <?php echo esc_js( $stats['open'] ?? 0 ); ?>,
			noReplies: <?php echo esc_js( $stats['no_replies'] ?? 0 ); ?>
		},
		resolutionTrend: <?php echo wp_json_encode( $trend ); ?>,
		labels: {
			solved: '<?php esc_html_e( 'Solved', 'forumax-pro' ); ?>',
			newTopics: '<?php esc_html_e( 'New Topics', 'forumax-pro' ); ?>'
		}
	};
</script>
