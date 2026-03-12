<?php
/**
 * Analytics Contributors Tab Template
 *
 * Enhanced contributor statistics with badges, trends, and insights.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Extract data.
$top_contributors      = $tab_data['top_contributors'] ?? [];
$total_contributors    = $tab_data['total_contributors'] ?? 0;
$period_contributors   = $tab_data['period_contributors'] ?? 0;
$period_posts          = $tab_data['period_posts'] ?? 0;
$avg_posts             = $tab_data['avg_posts'] ?? 0;
$new_contributors      = $tab_data['new_contributors'] ?? [];
$activity_distribution = $tab_data['activity_distribution'] ?? [];
$most_helpful          = $tab_data['most_helpful'] ?? [];
$most_active_period    = $tab_data['most_active_period'] ?? [];

$reply_leaders         = $tab_data['reply_leaders'] ?? [];
$contribution_trend    = $tab_data['contribution_trend'] ?? [];
$growth_rate           = $tab_data['growth_rate'] ?? 0;
$badges                = $tab_data['badges'] ?? [];
$insights              = $tab_data['insights'] ?? [];
?>

<div class="frmx-tab-content frmx-tab-contributors">
	<!-- Tab Header -->
	<header class="frmx-tab-header">
		<h1 class="frmx-tab-heading">
			<span class="dashicons dashicons-groups"></span>
			<?php esc_html_e( 'Contributors', 'forumax-pro' ); ?>
		</h1>
		<p class="frmx-tab-description"><?php esc_html_e( 'Recognize top contributors and track community growth.', 'forumax-pro' ); ?></p>
	</header>

	<!-- Stats Overview -->
	<section class="frmx-contributors-stats-grid">
		<div class="frmx-stat-card frmx-stat-primary">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-groups"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $total_contributors ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Total Contributors', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-success">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-plus-alt2"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( count( $new_contributors ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'New Contributors', 'forumax-pro' ); ?></span>
			</div>
			<?php if ( $growth_rate != 0 ) : ?>
			<div class="frmx-stat-badge <?php echo $growth_rate > 0 ? 'frmx-badge-up' : 'frmx-badge-down'; ?>">
				<span class="dashicons dashicons-<?php echo $growth_rate > 0 ? 'arrow-up-alt' : 'arrow-down-alt'; ?>"></span>
				<?php echo esc_html( abs( $growth_rate ) ); ?>%
			</div>
			<?php endif; ?>
		</div>

		<div class="frmx-stat-card frmx-stat-info">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-admin-users"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $period_contributors ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Active This Period', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-warning">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-edit"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( $avg_posts ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Avg Posts/Contributor', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-purple">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-heart"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( count( $most_helpful ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Problem Solvers', 'forumax-pro' ); ?></span>
			</div>
		</div>
	</section>

	<!-- Top 3 Featured Contributors -->
	<?php if ( count( $top_contributors ) >= 3 ) : ?>
	<section class="frmx-featured-contributors">
		<div class="frmx-section-header">
			<h2>
				<span class="dashicons dashicons-awards"></span>
				<?php esc_html_e( 'Top Contributors', 'forumax-pro' ); ?>
			</h2>
		</div>
		<div class="frmx-podium">
			<!-- Second Place -->
			<div class="frmx-podium-item frmx-podium-2">
				<div class="frmx-podium-card">
					<span class="frmx-podium-medal">🥈</span>
					<img src="<?php echo esc_url( $top_contributors[1]['avatar'] ); ?>" alt="" class="frmx-podium-avatar">
					<h3 class="frmx-podium-name"><?php echo esc_html( $top_contributors[1]['name'] ); ?></h3>
					<div class="frmx-podium-stats">
						<span class="frmx-podium-total"><?php echo esc_html( number_format_i18n( $top_contributors[1]['total_posts'] ) ); ?></span>
						<span class="frmx-podium-label"><?php esc_html_e( 'posts', 'forumax-pro' ); ?></span>
					</div>
					<?php if ( ! empty( $badges[ $top_contributors[1]['id'] ] ) ) : ?>
					<div class="frmx-podium-badges">
						<?php foreach ( array_slice( $badges[ $top_contributors[1]['id'] ], 0, 2 ) as $badge ) : ?>
							<span class="frmx-badge frmx-badge-<?php echo esc_attr( $badge['color'] ); ?>" title="<?php echo esc_attr( $badge['label'] ); ?>">
								<?php echo esc_html( $badge['icon'] ); ?>
							</span>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
				<div class="frmx-podium-stand frmx-stand-2"></div>
			</div>

			<!-- First Place -->
			<div class="frmx-podium-item frmx-podium-1">
				<div class="frmx-podium-card frmx-card-champion">
					<span class="frmx-champion-crown">👑</span>
					<span class="frmx-podium-medal">🥇</span>
					<img src="<?php echo esc_url( $top_contributors[0]['avatar'] ); ?>" alt="" class="frmx-podium-avatar frmx-avatar-champion">
					<h3 class="frmx-podium-name"><?php echo esc_html( $top_contributors[0]['name'] ); ?></h3>
					<div class="frmx-podium-stats">
						<span class="frmx-podium-total"><?php echo esc_html( number_format_i18n( $top_contributors[0]['total_posts'] ) ); ?></span>
						<span class="frmx-podium-label"><?php esc_html_e( 'posts', 'forumax-pro' ); ?></span>
					</div>
					<div class="frmx-podium-breakdown">
						<span><span class="dashicons dashicons-buddicons-topics"></span> <?php echo esc_html( $top_contributors[0]['topic_count'] ); ?></span>
						<span><span class="dashicons dashicons-buddicons-replies"></span> <?php echo esc_html( $top_contributors[0]['reply_count'] ); ?></span>
						<?php if ( $top_contributors[0]['solved_count'] > 0 ) : ?>
						<span><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html( $top_contributors[0]['solved_count'] ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $badges[ $top_contributors[0]['id'] ] ) ) : ?>
					<div class="frmx-podium-badges">
						<?php foreach ( $badges[ $top_contributors[0]['id'] ] as $badge ) : ?>
							<span class="frmx-badge frmx-badge-<?php echo esc_attr( $badge['color'] ); ?>" title="<?php echo esc_attr( $badge['label'] ); ?>">
								<?php echo esc_html( $badge['icon'] ); ?>
							</span>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
				<div class="frmx-podium-stand frmx-stand-1"></div>
			</div>

			<!-- Third Place -->
			<div class="frmx-podium-item frmx-podium-3">
				<div class="frmx-podium-card">
					<span class="frmx-podium-medal">🥉</span>
					<img src="<?php echo esc_url( $top_contributors[2]['avatar'] ); ?>" alt="" class="frmx-podium-avatar">
					<h3 class="frmx-podium-name"><?php echo esc_html( $top_contributors[2]['name'] ); ?></h3>
					<div class="frmx-podium-stats">
						<span class="frmx-podium-total"><?php echo esc_html( number_format_i18n( $top_contributors[2]['total_posts'] ) ); ?></span>
						<span class="frmx-podium-label"><?php esc_html_e( 'posts', 'forumax-pro' ); ?></span>
					</div>
					<?php if ( ! empty( $badges[ $top_contributors[2]['id'] ] ) ) : ?>
					<div class="frmx-podium-badges">
						<?php foreach ( array_slice( $badges[ $top_contributors[2]['id'] ], 0, 2 ) as $badge ) : ?>
							<span class="frmx-badge frmx-badge-<?php echo esc_attr( $badge['color'] ); ?>" title="<?php echo esc_attr( $badge['label'] ); ?>">
								<?php echo esc_html( $badge['icon'] ); ?>
							</span>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
				<div class="frmx-podium-stand frmx-stand-3"></div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- Leaderboard & Distribution Grid -->
	<div class="frmx-contributors-main-grid">
		<!-- Full Leaderboard -->
		<section class="frmx-card frmx-leaderboard-enhanced">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-list-view"></span>
					<?php esc_html_e( 'Full Leaderboard', 'forumax-pro' ); ?>
				</h2>
				<span class="frmx-card-count"><?php echo esc_html( count( $top_contributors ) ); ?> <?php esc_html_e( 'contributors', 'forumax-pro' ); ?></span>
			</div>
			<div class="frmx-card-body">
				<?php if ( ! empty( $top_contributors ) ) : ?>
				<div class="frmx-leaderboard-table-enhanced">
					<div class="frmx-table-header">
						<span class="frmx-col-rank">#</span>
						<span class="frmx-col-user"><?php esc_html_e( 'Contributor', 'forumax-pro' ); ?></span>
						<span class="frmx-col-topics"><?php esc_html_e( 'Topics', 'forumax-pro' ); ?></span>
						<span class="frmx-col-replies"><?php esc_html_e( 'Replies', 'forumax-pro' ); ?></span>
						<span class="frmx-col-solved"><?php esc_html_e( 'Solved', 'forumax-pro' ); ?></span>
						<span class="frmx-col-total"><?php esc_html_e( 'Total', 'forumax-pro' ); ?></span>
					</div>
					<?php foreach ( array_slice( $top_contributors, 3 ) as $index => $contributor ) : ?>
					<div class="frmx-table-row">
						<span class="frmx-col-rank"><?php echo esc_html( $index + 4 ); ?></span>
						<div class="frmx-col-user">
							<img src="<?php echo esc_url( $contributor['avatar'] ); ?>" alt="" class="frmx-user-avatar-sm">
							<a href="<?php echo esc_url( $contributor['profile_url'] ); ?>" target="_blank" class="frmx-user-link">
								<?php echo esc_html( $contributor['name'] ); ?>
							</a>
							<?php if ( ! empty( $badges[ $contributor['id'] ] ) ) : ?>
								<?php foreach ( array_slice( $badges[ $contributor['id'] ], 0, 2 ) as $badge ) : ?>
									<span class="frmx-mini-badge" title="<?php echo esc_attr( $badge['label'] ); ?>"><?php echo esc_html( $badge['icon'] ); ?></span>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
						<span class="frmx-col-topics"><?php echo esc_html( number_format_i18n( $contributor['topic_count'] ) ); ?></span>
						<span class="frmx-col-replies"><?php echo esc_html( number_format_i18n( $contributor['reply_count'] ) ); ?></span>
						<span class="frmx-col-solved"><?php echo esc_html( number_format_i18n( $contributor['solved_count'] ) ); ?></span>
						<span class="frmx-col-total frmx-highlight"><?php echo esc_html( number_format_i18n( $contributor['total_posts'] ) ); ?></span>
					</div>
					<?php endforeach; ?>
				</div>
				<?php else : ?>
				<div class="frmx-empty-state">
					<span class="dashicons dashicons-groups"></span>
					<p><?php esc_html_e( 'No contributor data available yet.', 'forumax-pro' ); ?></p>
				</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Right Sidebar -->
		<div class="frmx-contributors-sidebar">
			<!-- Newest Members -->
			<?php if ( ! empty( $new_contributors ) ) : ?>
			<section class="frmx-card frmx-newest-members">
				<div class="frmx-card-header frmx-header-new">
					<h2>
						<span class="dashicons dashicons-welcome-add-page"></span>
						<?php esc_html_e( 'Newest Members', 'forumax-pro' ); ?>
					</h2>
					<span class="frmx-header-hint"><?php esc_html_e( 'Recently joined', 'forumax-pro' ); ?></span>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-new-members-list">
						<?php foreach ( $new_contributors as $member ) :
							$user = get_userdata( $member->post_author );
							if ( ! $user ) continue;
							$registered = strtotime( $user->user_registered );
						?>
						<div class="frmx-new-member-item">
							<?php echo get_avatar( $member->post_author, 40 ); ?>
							<div class="frmx-new-member-info">
								<span class="frmx-new-member-name"><?php echo esc_html( $user->display_name ); ?></span>
								<span class="frmx-new-member-date">
									<span class="dashicons dashicons-calendar-alt"></span>
									<?php printf( esc_html__( 'Joined %s ago', 'forumax-pro' ), human_time_diff( $registered, current_time( 'timestamp' ) ) ); ?>
								</span>
							</div>
							<span class="frmx-new-member-badge">👋</span>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
			<?php endif; ?>

			<!-- Most Helpful -->
			<?php if ( ! empty( $most_helpful ) ) : ?>
			<section class="frmx-card frmx-most-helpful-enhanced">
				<div class="frmx-card-header frmx-header-helpful">
					<h2>
						<span class="dashicons dashicons-heart"></span>
						<?php esc_html_e( 'Problem Solvers', 'forumax-pro' ); ?>
					</h2>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-helpful-list-enhanced">
						<?php foreach ( $most_helpful as $index => $helper ) :
							$user = get_userdata( $helper->post_author );
							if ( ! $user ) continue;
						?>
						<div class="frmx-helpful-item-enhanced">
							<span class="frmx-helpful-rank <?php echo $index < 3 ? 'frmx-rank-top' : ''; ?>"><?php echo esc_html( $index + 1 ); ?></span>
							<?php echo get_avatar( $helper->post_author, 36 ); ?>
							<span class="frmx-helpful-name"><?php echo esc_html( $user->display_name ); ?></span>
							<span class="frmx-helpful-solved">
								<span class="dashicons dashicons-yes-alt"></span>
								<?php echo esc_html( $helper->solved_count ); ?>
							</span>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
			<?php endif; ?>
		</div>
	</div>

	<!-- Charts Row -->
	<div class="frmx-contributors-charts-row">
		<!-- Contribution Trend -->
		<section class="frmx-card frmx-contribution-trend">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-chart-area"></span>
					<?php esc_html_e( 'Contribution Activity', 'forumax-pro' ); ?>
				</h2>
				<div class="frmx-chart-legend">
					<span class="frmx-legend-item frmx-legend-contributors">
						<span class="frmx-legend-dot"></span>
						<?php esc_html_e( 'Contributors', 'forumax-pro' ); ?>
					</span>
					<span class="frmx-legend-item frmx-legend-posts">
						<span class="frmx-legend-dot"></span>
						<?php esc_html_e( 'Posts', 'forumax-pro' ); ?>
					</span>
				</div>
			</div>
			<div class="frmx-card-body">
				<?php if ( ! empty( $contribution_trend ) ) : ?>
					<canvas id="frmx-contribution-trend-chart" height="250"></canvas>
				<?php else : ?>
					<div class="frmx-empty-state">
						<span class="dashicons dashicons-chart-area"></span>
						<p><?php esc_html_e( 'No contribution activity data available for the selected period.', 'forumax-pro' ); ?></p>
						<p class="frmx-empty-hint"><?php esc_html_e( 'Activity will be tracked as users create topics and replies in your forum.', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Recent Contributors -->
		<section class="frmx-card frmx-welcome-new-members">
			<div class="frmx-card-header frmx-header-info">
				<h2>
					<span class="dashicons dashicons-admin-users"></span>
					<?php esc_html_e( 'Recent Contributors', 'forumax-pro' ); ?>
				</h2>
			</div>
			<div class="frmx-card-body">
				<?php if ( ! empty( $new_contributors ) ) : ?>
					<ul class="frmx-new-members-list">
						<?php foreach ( array_slice( $new_contributors, 0, 5 ) as $contributor ) : 
							$user_id = $contributor->post_author;
							$user    = get_userdata( $user_id );
							if ( ! $user ) continue;
							$registered = strtotime( $user->user_registered );
						?>
							<li class="frmx-new-item">
								<?php echo get_avatar( $user_id, 40 ); ?>
								<div class="frmx-new-info">
									<a href="<?php echo esc_url( get_edit_user_link( $user_id ) ); ?>" target="_blank" class="frmx-new-name">
										<?php echo esc_html( $user->display_name ); ?>
									</a>
									<span class="frmx-new-date">
										<?php printf( esc_html__( 'Joined %s ago', 'forumax-pro' ), human_time_diff( $registered, current_time( 'timestamp' ) ) ); ?>
									</span>
								</div>
								<span class="frmx-new-badge">👋</span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<div class="frmx-empty-state-sm">
						<p><?php esc_html_e( 'No new contributors in this period.', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</div>

	<!-- Insights -->
	<?php if ( ! empty( $insights ) ) : ?>
	<section class="frmx-card frmx-contributors-insights">
		<div class="frmx-card-header frmx-gradient-header">
			<h2>
				<span class="dashicons dashicons-lightbulb"></span>
				<?php esc_html_e( 'Community Insights', 'forumax-pro' ); ?>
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
	var forumaxContributorsData = {
		contributionTrend: <?php echo wp_json_encode( array_map( function( $t ) {
			return [ 
				'date' => $t->date, 
				'contributors' => (int) $t->contributors,
				'posts' => (int) $t->posts
			];
		}, $contribution_trend ) ); ?>,
		labels: {
			contributors: '<?php esc_html_e( 'Contributors', 'forumax-pro' ); ?>',
			posts: '<?php esc_html_e( 'Posts', 'forumax-pro' ); ?>'
		}
	};
</script>