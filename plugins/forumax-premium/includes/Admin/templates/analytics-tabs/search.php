<?php
/**
 * Analytics Search Tab Template
 *
 * Enhanced search analytics with comprehensive metrics and actionable insights.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Extract data.
$top_searches        = $tab_data['top_searches'] ?? [];
$total_searches      = $tab_data['total_searches'] ?? 0;
$successful_searches = $tab_data['successful_searches'] ?? 0;
$success_rate        = $tab_data['success_rate'] ?? 0;
$unique_terms        = $tab_data['unique_terms'] ?? 0;
$no_results          = $tab_data['no_results'] ?? [];
$search_trends       = $tab_data['search_trends'] ?? [];
$peak_hours          = $tab_data['peak_hours'] ?? [];
$busiest_hour        = $tab_data['busiest_hour'] ?? 0;
$recent_searches     = $tab_data['recent_searches'] ?? [];
$avg_daily_searches  = $tab_data['avg_daily_searches'] ?? 0;
$user_searches       = $tab_data['user_searches'] ?? 0;
$guest_searches      = $tab_data['guest_searches'] ?? 0;
$word_cloud          = $tab_data['word_cloud'] ?? [];
$trending_searches   = $tab_data['trending_searches'] ?? [];
$insights            = $tab_data['insights'] ?? [];
$table_just_created  = $tab_data['table_just_created'] ?? false;

// Format busiest hour.
$busiest_hour_label = $busiest_hour > 0 ? date( 'g A', strtotime( "$busiest_hour:00" ) ) : '—';
?>

<div class="frmx-tab-content frmx-tab-search">
	<!-- Tab Header -->
	<header class="frmx-tab-header">
		<h1 class="frmx-tab-heading">
			<span class="dashicons dashicons-search"></span>
			<?php esc_html_e( 'Search', 'forumax-pro' ); ?>
		</h1>
		<p class="frmx-tab-description"><?php esc_html_e( 'Discover what users are searching for and optimize your content.', 'forumax-pro' ); ?></p>
	</header>

	<?php if ( $table_just_created ) : ?>
		<!-- First Time Setup Notice -->
		<div class="frmx-notice frmx-notice-info">
			<span class="dashicons dashicons-info"></span>
			<div class="frmx-notice-content">
				<strong><?php esc_html_e( 'Search Analytics Initialized', 'forumax-pro' ); ?></strong>
				<p><?php esc_html_e( 'The search analytics table has been created. Search data will be collected as users search in your forum. Check back later to see search patterns and trends.', 'forumax-pro' ); ?></p>
			</div>
		</div>
	<?php endif; ?>

	<!-- Enhanced Stats Cards -->
	<section class="frmx-search-stats-grid">
		<div class="frmx-stat-card frmx-stat-primary">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-search"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $total_searches ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Total Searches', 'forumax-pro' ); ?></span>
			</div>
			<div class="frmx-stat-trend">
				<span class="frmx-trend-value"><?php echo esc_html( $avg_daily_searches ); ?></span>
				<span class="frmx-trend-label"><?php esc_html_e( 'per day', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-success">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-yes-alt"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( $success_rate ); ?>%</span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Success Rate', 'forumax-pro' ); ?></span>
			</div>
			<div class="frmx-stat-meter">
				<div class="frmx-meter-fill <?php echo $success_rate >= 70 ? 'frmx-good' : ( $success_rate >= 50 ? 'frmx-ok' : 'frmx-low' ); ?>" style="width: <?php echo esc_attr( $success_rate ); ?>%;"></div>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-info">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-tag"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $unique_terms ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Unique Terms', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-warning">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-warning"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( count( $no_results ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Failed Queries', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-purple">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-clock"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( $busiest_hour_label ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Peak Hour', 'forumax-pro' ); ?></span>
			</div>
		</div>
	</section>

	<!-- Main Content Grid -->
	<div class="frmx-search-main-grid">
		<!-- Left Column -->
		<div class="frmx-search-left-col">
			<!-- Top Search Terms with Success Indicator -->
			<section class="frmx-card frmx-top-searches-enhanced">
				<div class="frmx-card-header">
					<h2>
						<span class="dashicons dashicons-star-filled"></span>
						<?php esc_html_e( 'Top Search Terms', 'forumax-pro' ); ?>
					</h2>
					<span class="frmx-card-count"><?php echo esc_html( count( $top_searches ) ); ?> <?php esc_html_e( 'terms', 'forumax-pro' ); ?></span>
				</div>
				<div class="frmx-card-body">
					<?php if ( ! empty( $top_searches ) ) :
						$max_count = ! empty( $top_searches[0]->count ) ? $top_searches[0]->count : 1;
					?>
						<div class="frmx-search-terms-enhanced">
							<?php foreach ( $top_searches as $index => $search ) :
								$progress = ( $search->count / $max_count ) * 100;
								$success_pct = $search->count > 0 ? round( ( $search->success_count / $search->count ) * 100 ) : 0;
								$success_class = $success_pct >= 80 ? 'frmx-success-high' : ( $success_pct >= 50 ? 'frmx-success-medium' : 'frmx-success-low' );
							?>
								<div class="frmx-search-term-row">
									<span class="frmx-term-rank <?php echo $index < 3 ? 'frmx-rank-top' : ''; ?>"><?php echo esc_html( $index + 1 ); ?></span>
									<div class="frmx-term-main">
										<div class="frmx-term-header">
											<span class="frmx-term-text"><?php echo esc_html( $search->search_term ); ?></span>
											<div class="frmx-term-badges">
												<span class="frmx-term-count"><?php echo esc_html( number_format_i18n( $search->count ) ); ?></span>
												<span class="frmx-term-success <?php echo esc_attr( $success_class ); ?>" title="<?php esc_attr_e( 'Success rate', 'forumax-pro' ); ?>">
													<?php echo esc_html( $success_pct ); ?>%
												</span>
											</div>
										</div>
										<div class="frmx-term-bar">
											<div class="frmx-term-progress" style="width: <?php echo esc_attr( $progress ); ?>%;"></div>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<div class="frmx-empty-state">
							<span class="dashicons dashicons-search"></span>
							<p><?php esc_html_e( 'No search data available yet. Search terms will appear here as users search in your forum.', 'forumax-pro' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<!-- Trending Searches -->
			<?php if ( ! empty( $trending_searches ) ) : ?>
			<section class="frmx-card frmx-trending-searches">
				<div class="frmx-card-header frmx-header-trending">
					<h2>
						<span class="dashicons dashicons-arrow-up-alt"></span>
						<?php esc_html_e( 'Trending Searches', 'forumax-pro' ); ?>
					</h2>
					<span class="frmx-header-hint"><?php esc_html_e( 'Growing in popularity', 'forumax-pro' ); ?></span>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-trending-list">
						<?php foreach ( $trending_searches as $search ) :
							$growth = (int) $search->growth;
							if ( $growth <= 0 ) continue;
						?>
							<div class="frmx-trending-item">
								<span class="frmx-trending-term"><?php echo esc_html( $search->search_term ); ?></span>
								<span class="frmx-trending-growth">
									<span class="dashicons dashicons-arrow-up-alt2"></span>
									+<?php echo esc_html( $growth ); ?>
								</span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
			<?php endif; ?>
		</div>

		<!-- Right Column -->
		<div class="frmx-search-right-col">
			<!-- Word Cloud Visualization -->
			<?php if ( ! empty( $word_cloud ) ) : ?>
			<section class="frmx-card frmx-word-cloud-card">
				<div class="frmx-card-header">
					<h2>
						<span class="dashicons dashicons-cloud"></span>
						<?php esc_html_e( 'Search Cloud', 'forumax-pro' ); ?>
					</h2>
				</div>
				<div class="frmx-card-body">
					<div class="frmx-word-cloud">
						<?php 
						$max_cloud = ! empty( $word_cloud[0]->count ) ? $word_cloud[0]->count : 1;
						$min_size = 12;
						$max_size = 32;
						shuffle( $word_cloud ); // Randomize for visual appeal
						foreach ( $word_cloud as $term ) :
							$ratio = $term->count / $max_cloud;
							$size = $min_size + ( $ratio * ( $max_size - $min_size ) );
							$opacity = 0.5 + ( $ratio * 0.5 );
						?>
							<span class="frmx-cloud-term" style="font-size: <?php echo esc_attr( round( $size ) ); ?>px; opacity: <?php echo esc_attr( $opacity ); ?>;" title="<?php echo esc_attr( $term->count . ' ' . __( 'searches', 'forumax-pro' ) ); ?>">
								<?php echo esc_html( $term->search_term ); ?>
							</span>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
			<?php endif; ?>

			<!-- Failed Searches -->
			<section class="frmx-card frmx-failed-searches-enhanced">
				<div class="frmx-card-header frmx-header-warning">
					<h2>
						<span class="dashicons dashicons-warning"></span>
						<?php esc_html_e( 'Content Opportunities', 'forumax-pro' ); ?>
					</h2>
					<span class="frmx-header-hint"><?php esc_html_e( 'Searches with no results', 'forumax-pro' ); ?></span>
				</div>
				<div class="frmx-card-body">
					<?php if ( ! empty( $no_results ) ) : ?>
						<div class="frmx-failed-grid">
							<?php foreach ( $no_results as $search ) : ?>
								<div class="frmx-failed-chip">
									<span class="frmx-failed-term"><?php echo esc_html( $search->search_term ); ?></span>
									<span class="frmx-failed-count"><?php echo esc_html( $search->count ); ?>×</span>
								</div>
							<?php endforeach; ?>
						</div>
						<div class="frmx-action-box">
							<span class="dashicons dashicons-lightbulb"></span>
							<p><?php esc_html_e( 'Create topics or documentation for these searches to improve user experience and reduce failed queries.', 'forumax-pro' ); ?></p>
						</div>
					<?php else : ?>
						<div class="frmx-success-state">
							<span class="dashicons dashicons-yes-alt"></span>
							<p><?php esc_html_e( 'Excellent! All searches are finding results.', 'forumax-pro' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</section>
		</div>
	</div>

	<!-- Charts Row -->
	<div class="frmx-search-charts-row">
		<!-- Search Trends Chart -->
		<section class="frmx-card frmx-search-trends-chart">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-chart-area"></span>
					<?php esc_html_e( 'Search Activity', 'forumax-pro' ); ?>
				</h2>
				<div class="frmx-chart-legend">
					<span class="frmx-legend-item frmx-legend-total">
						<span class="frmx-legend-dot"></span>
						<?php esc_html_e( 'Total', 'forumax-pro' ); ?>
					</span>
					<span class="frmx-legend-item frmx-legend-success">
						<span class="frmx-legend-dot"></span>
						<?php esc_html_e( 'Successful', 'forumax-pro' ); ?>
					</span>
				</div>
			</div>
			<div class="frmx-card-body">
				<?php if ( ! empty( $search_trends ) ) : ?>
					<canvas id="frmx-search-trends-chart" height="280"></canvas>
				<?php else : ?>
					<div class="frmx-empty-state-sm">
						<p><?php esc_html_e( 'Search trend data will appear here once users start searching.', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Peak Hours Chart -->
		<section class="frmx-card frmx-peak-hours-chart">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-clock"></span>
					<?php esc_html_e( 'Search Activity by Hour', 'forumax-pro' ); ?>
				</h2>
			</div>
			<div class="frmx-card-body">
				<?php if ( ! empty( $peak_hours ) ) : ?>
					<canvas id="frmx-peak-hours-chart" height="200"></canvas>
				<?php else : ?>
					<div class="frmx-empty-state-sm">
						<p><?php esc_html_e( 'Peak hour data will appear here once users start searching.', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</div>

	<!-- Insights Section -->
	<?php if ( ! empty( $insights ) ) : ?>
	<section class="frmx-card frmx-search-insights-enhanced">
		<div class="frmx-card-header frmx-gradient-header">
			<h2>
				<span class="dashicons dashicons-lightbulb"></span>
				<?php esc_html_e( 'Actionable Insights', 'forumax-pro' ); ?>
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

	<!-- Recent Searches -->
	<?php if ( ! empty( $recent_searches ) ) : ?>
	<section class="frmx-card frmx-recent-searches">
		<div class="frmx-card-header">
			<h2>
				<span class="dashicons dashicons-backup"></span>
				<?php esc_html_e( 'Recent Searches', 'forumax-pro' ); ?>
			</h2>
		</div>
		<div class="frmx-card-body">
			<div class="frmx-recent-searches-table">
				<div class="frmx-table-header">
					<span><?php esc_html_e( 'Search Term', 'forumax-pro' ); ?></span>
					<span><?php esc_html_e( 'Results', 'forumax-pro' ); ?></span>
					<span><?php esc_html_e( 'User', 'forumax-pro' ); ?></span>
					<span><?php esc_html_e( 'Time', 'forumax-pro' ); ?></span>
				</div>
				<?php foreach ( array_slice( $recent_searches, 0, 10 ) as $search ) :
					$user = $search->user_id ? get_userdata( $search->user_id ) : null;
				?>
					<div class="frmx-table-row">
						<span class="frmx-recent-term"><?php echo esc_html( $search->search_term ); ?></span>
						<span class="frmx-recent-results <?php echo $search->results_count > 0 ? 'frmx-has-results' : 'frmx-no-results'; ?>">
							<?php if ( $search->results_count > 0 ) : ?>
								<?php echo esc_html( $search->results_count ); ?> <?php esc_html_e( 'found', 'forumax-pro' ); ?>
							<?php else : ?>
								<?php esc_html_e( 'No results', 'forumax-pro' ); ?>
							<?php endif; ?>
						</span>
						<span class="frmx-recent-user">
							<?php if ( $user ) : ?>
								<img src="<?php echo esc_url( get_avatar_url( $user->ID, [ 'size' => 24 ] ) ); ?>" alt="" class="frmx-user-avatar">
								<?php echo esc_html( $user->display_name ); ?>
							<?php else : ?>
								<span class="dashicons dashicons-admin-users"></span>
								<?php esc_html_e( 'Guest', 'forumax-pro' ); ?>
							<?php endif; ?>
						</span>
						<span class="frmx-recent-time"><?php echo esc_html( human_time_diff( strtotime( $search->created_at ), current_time( 'timestamp' ) ) ); ?> <?php esc_html_e( 'ago', 'forumax-pro' ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>
</div>

<!-- Pass data to JavaScript -->
<script type="text/javascript">
	var forumaxSearchData = {
		searchTrends: <?php echo wp_json_encode( array_map( function( $t ) {
			return [ 
				'date' => $t->date, 
				'count' => (int) $t->count,
				'success' => (int) $t->success_count 
			];
		}, $search_trends ) ); ?>,
		peakHours: <?php echo wp_json_encode( array_map( function( $h ) {
			return [ 'hour' => (int) $h->hour, 'count' => (int) $h->count ];
		}, $peak_hours ) ); ?>,
		labels: {
			total: '<?php esc_html_e( 'Total Searches', 'forumax-pro' ); ?>',
			successful: '<?php esc_html_e( 'Successful', 'forumax-pro' ); ?>',
			searches: '<?php esc_html_e( 'Searches', 'forumax-pro' ); ?>'
		}
	};
</script>
