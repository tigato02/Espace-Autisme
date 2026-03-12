<?php
/**
 * Analytics Views Tab Template
 *
 * Displays comprehensive topic and forum view analytics.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Extract data
$most_viewed           = $tab_data['most_viewed'] ?? null;
$total_views           = $tab_data['total_views'] ?? 0;
$avg_views             = $tab_data['avg_views'] ?? 0;
$views_by_forum        = $tab_data['views_by_forum'] ?? array();
$this_week_views       = $tab_data['this_week_views'] ?? 0;
$views_growth          = $tab_data['views_growth'] ?? 0;
$trending_topics       = $tab_data['trending_topics'] ?? null;
$low_engagement_topics = $tab_data['low_engagement_topics'] ?? null;
$low_views_topics      = $tab_data['low_views_topics'] ?? null;
$top_topic             = $tab_data['top_topic'] ?? null;
$total_topics          = $tab_data['total_topics'] ?? 0;
$topics_with_views     = $tab_data['topics_with_views'] ?? 0;
$views_per_day         = $tab_data['views_per_day'] ?? 0;
$insights              = $tab_data['insights'] ?? array();

// Day abbreviations
$days = array( 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat' );
?>

<div class="frmx-tab-content frmx-tab-views">
	<!-- Tab Header -->
	<header class="frmx-tab-header">
		<h1 class="frmx-tab-heading">
			<span class="dashicons dashicons-visibility"></span>
			<?php esc_html_e( 'Views', 'forumax-pro' ); ?>
		</h1>
		<p class="frmx-tab-description"><?php esc_html_e( 'Analyze topic popularity and discover your most viewed content.', 'forumax-pro' ); ?></p>
	</header>

	<!-- Views Stats Cards -->
	<section class="frmx-views-stats-grid">
		<div class="frmx-stat-card frmx-stat-primary">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-visibility"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $total_views ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Total Views', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-info">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-calendar-alt"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $this_week_views ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'This Week', 'forumax-pro' ); ?></span>
			</div>
			<?php if ( $views_growth != 0 ) : ?>
			<div class="frmx-stat-badge <?php echo $views_growth > 0 ? 'frmx-badge-up' : 'frmx-badge-down'; ?>">
				<span class="dashicons dashicons-<?php echo $views_growth > 0 ? 'arrow-up-alt' : 'arrow-down-alt'; ?>"></span>
				<?php echo esc_html( abs( $views_growth ) ); ?>%
			</div>
			<?php endif; ?>
		</div>

		<div class="frmx-stat-card frmx-stat-success">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-chart-area"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( $avg_views ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Avg Views/Topic', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-warning">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-performance"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( $views_per_day ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Views/Day', 'forumax-pro' ); ?></span>
			</div>
		</div>

		<div class="frmx-stat-card frmx-stat-purple">
			<div class="frmx-stat-icon">
				<span class="dashicons dashicons-yes-alt"></span>
			</div>
			<div class="frmx-stat-content">
				<span class="frmx-stat-value"><?php echo esc_html( number_format_i18n( $topics_with_views ) ); ?></span>
				<span class="frmx-stat-label"><?php esc_html_e( 'Viewed Topics', 'forumax-pro' ); ?></span>
			</div>
		</div>
	</section>

	<!-- Quick Insights Bar -->
	<?php if ( ! empty( $insights ) ) : ?>
		<section class="frmx-insights-bar frmx-views-insights">
			<?php foreach ( $insights as $insight ) : ?>
				<div class="frmx-insight-pill frmx-insight-<?php echo esc_attr( $insight['type'] ); ?>">
					<span class="dashicons dashicons-<?php echo esc_attr( $insight['icon'] ); ?>"></span>
					<span class="frmx-insight-text"><?php echo esc_html( $insight['message'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</section>
	<?php endif; ?>

	<!-- Top Performer Highlight -->
	<?php if ( $top_topic && $top_topic['views'] > 0 ) : ?>
		<section class="frmx-top-performer-card">
			<div class="frmx-top-performer-badge">
				<span class="dashicons dashicons-star-filled"></span>
				<?php esc_html_e( 'Top Performer', 'forumax-pro' ); ?>
			</div>
			<div class="frmx-top-performer-content">
				<div class="frmx-top-performer-info">
					<h3 class="frmx-top-performer-title">
						<a href="<?php echo esc_url( $top_topic['url'] ); ?>" target="_blank">
							<?php echo esc_html( $top_topic['title'] ); ?>
						</a>
					</h3>
					<span class="frmx-top-performer-forum">
						<span class="dashicons dashicons-category"></span>
						<?php echo esc_html( $top_topic['forum'] ); ?>
					</span>
				</div>
				<div class="frmx-top-performer-stats">
					<div class="frmx-top-stat">
						<span class="frmx-top-stat-value"><?php echo esc_html( number_format_i18n( $top_topic['views'] ) ); ?></span>
						<span class="frmx-top-stat-label"><?php esc_html_e( 'Views', 'forumax-pro' ); ?></span>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Main Content Grid: Most Viewed Topics + Views Distribution Chart -->
	<div class="frmx-views-main-grid">
		<!-- Most Viewed Topics -->
		<section class="frmx-card frmx-most-viewed-card">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-star-filled"></span>
					<?php esc_html_e( 'Most Viewed Topics', 'forumax-pro' ); ?>
				</h2>
				<span class="frmx-badge"><?php esc_html_e( 'Top 15', 'forumax-pro' ); ?></span>
			</div>
			<div class="frmx-card-body">
				<?php if ( $most_viewed && $most_viewed->have_posts() ) : ?>
					<div class="frmx-views-table">
						<div class="frmx-table-header">
							<span class="frmx-col-rank">#</span>
							<span class="frmx-col-topic"><?php esc_html_e( 'Topic', 'forumax-pro' ); ?></span>
							<span class="frmx-col-views"><?php esc_html_e( 'Views', 'forumax-pro' ); ?></span>
							<span class="frmx-col-engagement"><?php esc_html_e( 'Engagement', 'forumax-pro' ); ?></span>
						</div>
						<?php
						$rank      = 1;
						$max_views = 0;
						// First pass to get max views
						while ( $most_viewed->have_posts() ) {
							$most_viewed->the_post();
							$view_count = (int) get_post_meta( get_the_ID(), '_btv_view_count', true );
							if ( $view_count > $max_views ) {
								$max_views = $view_count;
							}
						}
						$most_viewed->rewind_posts();

						while ( $most_viewed->have_posts() ) :
							$most_viewed->the_post();
							$topic_id    = get_the_ID();
							$view_count  = (int) get_post_meta( $topic_id, '_btv_view_count', true );
							$reply_count = (int) get_post_meta( $topic_id, '_bbp_reply_count', true );
							$progress    = $max_views > 0 ? ( $view_count / $max_views ) * 100 : 0;
							$forum_id    = bbp_get_topic_forum_id( $topic_id );
							?>
							<div class="frmx-table-row">
								<span class="frmx-col-rank frmx-rank-<?php echo esc_attr( $rank ); ?>">
									<?php if ( $rank <= 3 ) : ?>
										<span class="frmx-rank-medal"><?php echo $rank === 1 ? '🥇' : ( $rank === 2 ? '🥈' : '🥉' ); ?></span>
									<?php else : ?>
										<?php echo esc_html( $rank ); ?>
									<?php endif; ?>
								</span>
								<div class="frmx-col-topic">
									<a href="<?php echo esc_url( get_permalink() ); ?>" target="_blank" class="frmx-topic-title">
										<?php echo esc_html( wp_trim_words( get_the_title(), 8, '...' ) ); ?>
									</a>
									<div class="frmx-topic-meta">
										<span class="frmx-topic-forum"><?php echo esc_html( get_the_title( $forum_id ) ); ?></span>
										<span class="frmx-topic-author">
											<?php echo get_avatar( get_the_author_meta( 'ID' ), 16 ); ?>
											<?php the_author(); ?>
										</span>
									</div>
								</div>
								<div class="frmx-col-views">
									<span class="frmx-view-count"><?php echo esc_html( number_format_i18n( $view_count ) ); ?></span>
									<div class="frmx-view-bar">
										<div class="frmx-view-progress" style="width: <?php echo esc_attr( $progress ); ?>%;"></div>
									</div>
								</div>
								<span class="frmx-col-engagement">
									<span class="frmx-engagement-item" title="<?php esc_attr_e( 'Replies', 'forumax-pro' ); ?>">
										<span class="dashicons dashicons-admin-comments"></span>
										<?php echo esc_html( number_format_i18n( $reply_count ) ); ?>
									</span>
								</span>
							</div>
							<?php
							++$rank;
endwhile;
						wp_reset_postdata();
						?>
					</div>
				<?php else : ?>
					<div class="frmx-empty-state">
						<span class="dashicons dashicons-visibility"></span>
						<p><?php esc_html_e( 'No view data available yet. Views will be tracked as users visit topics.', 'forumax-pro' ); ?></p>
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=topic' ) ); ?>" class="button button-secondary" style="margin-top: 16px;">
							<?php esc_html_e( 'View Topics', 'forumax-pro' ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Views Distribution Chart (moved here beside Most Viewed Topics) -->
		<section class="frmx-card frmx-views-chart-section">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-chart-bar"></span>
					<?php esc_html_e( 'Views Distribution by Forum', 'forumax-pro' ); ?>
				</h2>
			</div>
			<div class="frmx-card-body">
				<div class="frmx-chart-container">
					<canvas id="frmx-views-chart" height="300"></canvas>
				</div>
			</div>
		</section>
	</div>

	<!-- Secondary Content Grid: Trending + Engagement Opportunities -->
	<div class="frmx-views-secondary-grid frmx-views-secondary-grid-2col">
		<!-- Trending Topics -->
		<section class="frmx-card frmx-trending-card">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-chart-line"></span>
					<?php esc_html_e( 'Trending This Week', 'forumax-pro' ); ?>
				</h2>
				<span class="frmx-badge frmx-badge-success"><?php esc_html_e( 'Hot', 'forumax-pro' ); ?></span>
			</div>
			<div class="frmx-card-body">
				<?php if ( $trending_topics && $trending_topics->have_posts() ) : ?>
					<div class="frmx-trending-list">
						<?php
						$trend_rank = 1;
						while ( $trending_topics->have_posts() ) :
							$trending_topics->the_post();
							$topic_id   = get_the_ID();
							$view_count = (int) get_post_meta( $topic_id, '_btv_view_count', true );
							$post_date  = get_the_date( 'M j' );
							?>
							<div class="frmx-trending-item">
								<span class="frmx-trending-rank"><?php echo esc_html( $trend_rank ); ?></span>
								<div class="frmx-trending-content">
									<a href="<?php echo esc_url( get_permalink() ); ?>" target="_blank" class="frmx-trending-title">
										<?php echo esc_html( wp_trim_words( get_the_title(), 6, '...' ) ); ?>
									</a>
									<span class="frmx-trending-date"><?php echo esc_html( $post_date ); ?></span>
								</div>
								<div class="frmx-trending-views">
									<span class="dashicons dashicons-visibility"></span>
									<?php echo esc_html( number_format_i18n( $view_count ) ); ?>
								</div>
							</div>
							<?php
							++$trend_rank;
endwhile;
						wp_reset_postdata();
						?>
					</div>
				<?php else : ?>
					<div class="frmx-empty-state-sm">
						<span class="dashicons dashicons-chart-line"></span>
						<p><?php esc_html_e( 'No trending topics this week yet.', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- High Views, Low Engagement -->
		<section class="frmx-card frmx-opportunity-card">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-lightbulb"></span>
					<?php esc_html_e( 'Engagement Opportunities', 'forumax-pro' ); ?>
				</h2>
				<span class="frmx-badge frmx-badge-info"><?php esc_html_e( 'Optimize', 'forumax-pro' ); ?></span>
			</div>
			<div class="frmx-card-body">
				<?php if ( $low_engagement_topics && $low_engagement_topics->have_posts() ) : ?>
					<p class="frmx-opportunity-desc">
						<?php esc_html_e( 'These topics are getting views but need more replies:', 'forumax-pro' ); ?>
					</p>
					<div class="frmx-opportunity-list">
						<?php
						while ( $low_engagement_topics->have_posts() ) :
							$low_engagement_topics->the_post();
							$topic_id    = get_the_ID();
							$view_count  = (int) get_post_meta( $topic_id, '_btv_view_count', true );
							$reply_count = (int) get_post_meta( $topic_id, '_bbp_reply_count', true );
							?>
							<div class="frmx-opportunity-item">
								<div class="frmx-opportunity-content">
									<a href="<?php echo esc_url( get_permalink() ); ?>" target="_blank" class="frmx-opportunity-title">
										<?php echo esc_html( wp_trim_words( get_the_title(), 6, '...' ) ); ?>
									</a>
								</div>
								<div class="frmx-opportunity-stats">
									<span class="frmx-opp-stat frmx-opp-views">
										<span class="dashicons dashicons-visibility"></span>
										<?php echo esc_html( number_format_i18n( $view_count ) ); ?>
									</span>
									<span class="frmx-opp-stat frmx-opp-replies">
										<span class="dashicons dashicons-admin-comments"></span>
										<?php echo esc_html( $reply_count ); ?>
									</span>
								</div>
							</div>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				<?php else : ?>
					<div class="frmx-empty-state-sm frmx-empty-success">
						<span class="dashicons dashicons-thumbs-up"></span>
						<p><?php esc_html_e( 'Your topics have healthy engagement levels!', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</div>

	<!-- Bottom Grid: Views by Forum + Need Attention (moved to bottom) -->
	<div class="frmx-views-bottom-grid">
		<!-- Views by Forum -->
		<section class="frmx-card frmx-views-by-forum-card">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-category"></span>
					<?php esc_html_e( 'Views by Forum', 'forumax-pro' ); ?>
				</h2>
			</div>
			<div class="frmx-card-body">
				<?php
				if ( ! empty( $views_by_forum ) ) :
					$max_views = ! empty( $views_by_forum[0]['views'] ) ? $views_by_forum[0]['views'] : 1;
					?>
					<div class="frmx-forum-views-list">
						<?php
						foreach ( $views_by_forum as $index => $forum ) :
							$progress = $max_views > 0 ? ( $forum['views'] / $max_views ) * 100 : 0;
							?>
							<div class="frmx-forum-view-item">
								<div class="frmx-forum-rank"><?php echo esc_html( $index + 1 ); ?></div>
								<div class="frmx-forum-info">
									<span class="frmx-forum-title"><?php echo esc_html( $forum['title'] ); ?></span>
									<div class="frmx-forum-meta-row">
										<span class="frmx-forum-meta">
											<span class="dashicons dashicons-format-chat"></span>
											<?php echo esc_html( $forum['topics'] ); ?> <?php esc_html_e( 'topics', 'forumax-pro' ); ?>
										</span>
										<?php if ( isset( $forum['avg_views_per_topic'] ) ) : ?>
											<span class="frmx-forum-meta frmx-forum-avg">
												<span class="dashicons dashicons-chart-bar"></span>
												<?php echo esc_html( $forum['avg_views_per_topic'] ); ?> <?php esc_html_e( 'avg', 'forumax-pro' ); ?>
											</span>
										<?php endif; ?>
									</div>
								</div>
								<div class="frmx-forum-view-data">
									<span class="frmx-view-count"><?php echo esc_html( number_format_i18n( $forum['views'] ) ); ?></span>
									<div class="frmx-view-bar">
										<div class="frmx-view-progress" style="width: <?php echo esc_attr( $progress ); ?>%;"></div>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div class="frmx-empty-state-sm">
						<p><?php esc_html_e( 'No forum view data available.', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Topics Needing Attention -->
		<section class="frmx-card frmx-attention-card">
			<div class="frmx-card-header">
				<h2>
					<span class="dashicons dashicons-warning"></span>
					<?php esc_html_e( 'Need Attention', 'forumax-pro' ); ?>
				</h2>
				<span class="frmx-badge frmx-badge-warning"><?php esc_html_e( 'Low Views', 'forumax-pro' ); ?></span>
			</div>
			<div class="frmx-card-body">
				<?php if ( $low_views_topics && $low_views_topics->have_posts() ) : ?>
					<div class="frmx-attention-list">
						<?php
						while ( $low_views_topics->have_posts() ) :
							$low_views_topics->the_post();
							$topic_id   = get_the_ID();
							$view_count = (int) get_post_meta( $topic_id, '_btv_view_count', true );
							$age        = human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) );
							?>
							<div class="frmx-attention-item">
								<div class="frmx-attention-content">
									<a href="<?php echo esc_url( get_permalink() ); ?>" target="_blank" class="frmx-attention-title">
										<?php echo esc_html( wp_trim_words( get_the_title(), 6, '...' ) ); ?>
									</a>
									<span class="frmx-attention-age"><?php echo esc_html( $age ); ?> <?php esc_html_e( 'ago', 'forumax-pro' ); ?></span>
								</div>
								<div class="frmx-attention-views">
									<span class="frmx-view-badge frmx-view-low">
										<?php echo esc_html( $view_count ); ?> <?php esc_html_e( 'views', 'forumax-pro' ); ?>
									</span>
								</div>
							</div>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</div>
					<p class="frmx-attention-tip">
						<span class="dashicons dashicons-lightbulb"></span>
						<?php esc_html_e( 'Consider promoting these topics or improving their titles for better visibility.', 'forumax-pro' ); ?>
					</p>
				<?php else : ?>
					<div class="frmx-empty-state-sm frmx-empty-success">
						<span class="dashicons dashicons-yes-alt"></span>
						<p><?php esc_html_e( 'Great! All recent topics are getting good views.', 'forumax-pro' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</div>

	<!-- Views Summary Footer -->
	<section class="frmx-views-summary-footer">
		<div class="frmx-summary-item">
			<span class="frmx-summary-icon">
				<span class="dashicons dashicons-format-chat"></span>
			</span>
			<div class="frmx-summary-data">
				<span class="frmx-summary-value"><?php echo esc_html( number_format_i18n( $total_topics ) ); ?></span>
				<span class="frmx-summary-label"><?php esc_html_e( 'Total Topics', 'forumax-pro' ); ?></span>
			</div>
		</div>
		<div class="frmx-summary-item">
			<span class="frmx-summary-icon">
				<span class="dashicons dashicons-visibility"></span>
			</span>
			<div class="frmx-summary-data">
				<span class="frmx-summary-value"><?php echo esc_html( number_format_i18n( $topics_with_views ) ); ?></span>
				<span class="frmx-summary-label"><?php esc_html_e( 'Topics With Views', 'forumax-pro' ); ?></span>
			</div>
		</div>
		<div class="frmx-summary-item">
			<span class="frmx-summary-icon">
				<span class="dashicons dashicons-chart-area"></span>
			</span>
			<div class="frmx-summary-data">
				<span class="frmx-summary-value"><?php echo esc_html( $avg_views ); ?></span>
				<span class="frmx-summary-label"><?php esc_html_e( 'Avg Views/Topic', 'forumax-pro' ); ?></span>
			</div>
		</div>
		<div class="frmx-summary-item">
			<span class="frmx-summary-icon">
				<span class="dashicons dashicons-performance"></span>
			</span>
			<div class="frmx-summary-data">
				<span class="frmx-summary-value"><?php echo esc_html( $views_per_day ); ?></span>
				<span class="frmx-summary-label"><?php esc_html_e( 'Daily View Rate', 'forumax-pro' ); ?></span>
			</div>
		</div>
	</section>
</div>

<!-- Pass data to JavaScript -->
<script type="text/javascript">
	if ( typeof forumaxChartData === 'undefined' ) {
		var forumaxChartData = {};
	}
	forumaxChartData.viewsByForum = <?php echo wp_json_encode( array_slice( $views_by_forum, 0, 10 ) ); ?>;
</script>
