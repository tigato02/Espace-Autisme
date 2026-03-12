<?php
/**
 * Analytics Locked Template
 *
 * Displays a presentation page for users who don't have the Promax plan.
 * Encourages them to upgrade to unlock Analytics features.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get upgrade URL
$upgrade_url = function_exists( 'bc_fs' ) ? bc_fs()->get_upgrade_url() : '#';
?>

<div class="wrap frmx-analytics-wrap frmx-analytics-locked">
	<div class="frmx-analytics">
		<!-- Header -->
		<header class="frmx-analytics-header frmx-locked-header">
			<div class="frmx-analytics-header-left">
				<div class="frmx-analytics-logo">
					<img src="<?php echo esc_url( FORUMAX_IMG . 'logo.svg' ); ?>"
						alt="<?php esc_attr_e( 'Forumax Logo', 'forumax-pro' ); ?>">
				</div>
				<div class="frmx-analytics-header-text">
					<h1>
						<?php esc_html_e( 'Analytics', 'forumax-pro' ); ?>
						<span class="frmx-locked-badge">
							<span class="dashicons dashicons-lock"></span>
							<?php esc_html_e( 'Promax', 'forumax-pro' ); ?>
						</span>
					</h1>
					<p><?php esc_html_e( 'Unlock powerful forum insights with the Promax plan', 'forumax-pro' ); ?></p>
				</div>
			</div>
		</header>

		<!-- Hero Section -->
		<section class="frmx-locked-hero">
			<div class="frmx-hero-content">
				<div class="frmx-hero-icon">
					<span class="dashicons dashicons-chart-area"></span>
				</div>
				<h2><?php esc_html_e( 'Discover Deep Forum Insights', 'forumax-pro' ); ?></h2>
				<p><?php esc_html_e( 'Track your forum performance, understand user engagement, and make data-driven decisions to grow your community.', 'forumax-pro' ); ?></p>
				<a href="<?php echo esc_url( $upgrade_url ); ?>" class="frmx-btn frmx-btn-upgrade-lg">
					<span class="dashicons dashicons-star-filled"></span>
					<?php esc_html_e( 'Upgrade to Promax', 'forumax-pro' ); ?>
				</a>
			</div>
		</section>

		<!-- Features Grid -->
		<section class="frmx-locked-features">
			<h3><?php esc_html_e( 'What You\'ll Unlock', 'forumax-pro' ); ?></h3>
			<div class="frmx-features-grid">
				<!-- Feature 1 -->
				<div class="frmx-feature-card">
					<div class="frmx-feature-icon frmx-icon-overview">
						<span class="dashicons dashicons-visibility"></span>
					</div>
					<h4><?php esc_html_e( 'Overview Dashboard', 'forumax-pro' ); ?></h4>
					<p><?php esc_html_e( 'Get a complete snapshot of your forum activity including total forums, topics, replies, users, and solved issues.', 'forumax-pro' ); ?></p>
				</div>

				<!-- Feature 2 -->
				<div class="frmx-feature-card">
					<div class="frmx-feature-icon frmx-icon-trends">
						<span class="dashicons dashicons-chart-line"></span>
					</div>
					<h4><?php esc_html_e( 'Activity Trends', 'forumax-pro' ); ?></h4>
					<p><?php esc_html_e( 'Visualize topic and reply trends over time with interactive charts. Identify peak activity periods.', 'forumax-pro' ); ?></p>
				</div>

				<!-- Feature 3 -->
				<div class="frmx-feature-card">
					<div class="frmx-feature-icon frmx-icon-resolution">
						<span class="dashicons dashicons-yes-alt"></span>
					</div>
					<h4><?php esc_html_e( 'Resolution Tracking', 'forumax-pro' ); ?></h4>
					<p><?php esc_html_e( 'Monitor solution rates, unanswered topics, and closed discussions to ensure quality support.', 'forumax-pro' ); ?></p>
				</div>

				<!-- Feature 4 -->
				<div class="frmx-feature-card">
					<div class="frmx-feature-icon frmx-icon-engagement">
						<span class="dashicons dashicons-groups"></span>
					</div>
					<h4><?php esc_html_e( 'User Engagement', 'forumax-pro' ); ?></h4>
					<p><?php esc_html_e( 'Track active users, new members, returning participants, and average posts per user.', 'forumax-pro' ); ?></p>
				</div>

				<!-- Feature 5 -->
				<div class="frmx-feature-card">
					<div class="frmx-feature-icon frmx-icon-topics">
						<span class="dashicons dashicons-star-filled"></span>
					</div>
					<h4><?php esc_html_e( 'Top Topics & Forums', 'forumax-pro' ); ?></h4>
					<p><?php esc_html_e( 'Identify your most engaging content and busiest forums to understand what resonates with your community.', 'forumax-pro' ); ?></p>
				</div>

				<!-- Feature 6 -->
				<div class="frmx-feature-card">
					<div class="frmx-feature-icon frmx-icon-contributors">
						<span class="dashicons dashicons-superhero"></span>
					</div>
					<h4><?php esc_html_e( 'Top Contributors', 'forumax-pro' ); ?></h4>
					<p><?php esc_html_e( 'Recognize your most active community members and reward their valuable contributions.', 'forumax-pro' ); ?></p>
				</div>
			</div>
		</section>

		<!-- Preview Section -->
		<section class="frmx-locked-preview">
			<div class="frmx-preview-content">
				<h3><?php esc_html_e( 'Sneak Peek', 'forumax-pro' ); ?></h3>
				<p><?php esc_html_e( 'Here\'s what the Analytics dashboard looks like:', 'forumax-pro' ); ?></p>
			</div>
			<div class="frmx-preview-image">
				<!-- Blurred preview cards to show what they're missing -->
				<div class="frmx-preview-cards">
					<div class="frmx-preview-stat">
						<span class="frmx-preview-label"><?php esc_html_e( 'Total Topics', 'forumax-pro' ); ?></span>
						<span class="frmx-preview-value">###</span>
					</div>
					<div class="frmx-preview-stat">
						<span class="frmx-preview-label"><?php esc_html_e( 'Resolution Rate', 'forumax-pro' ); ?></span>
						<span class="frmx-preview-value">##%</span>
					</div>
					<div class="frmx-preview-stat">
						<span class="frmx-preview-label"><?php esc_html_e( 'Active Users', 'forumax-pro' ); ?></span>
						<span class="frmx-preview-value">###</span>
					</div>
					<div class="frmx-preview-stat">
						<span class="frmx-preview-label"><?php esc_html_e( 'Avg Replies', 'forumax-pro' ); ?></span>
						<span class="frmx-preview-value">#.#</span>
					</div>
				</div>
				<div class="frmx-preview-chart">
					<div class="frmx-chart-bars">
						<?php for ( $i = 0; $i < 14; $i++ ) : ?>
							<div class="frmx-chart-bar" style="height: <?php echo esc_attr( rand( 20, 100 ) ); ?>%;"></div>
						<?php endfor; ?>
					</div>
				</div>
				<div class="frmx-preview-overlay">
					<span class="dashicons dashicons-lock"></span>
					<span><?php esc_html_e( 'Upgrade to View', 'forumax-pro' ); ?></span>
				</div>
			</div>
		</section>

		<!-- CTA Section -->
		<section class="frmx-locked-cta">
			<div class="frmx-cta-content">
				<h3><?php esc_html_e( 'Ready to Unlock Analytics?', 'forumax-pro' ); ?></h3>
				<p><?php esc_html_e( 'Upgrade to the Promax plan today and get access to powerful analytics, emoji reactions, real-time alerts, and more premium features.', 'forumax-pro' ); ?></p>
				<div class="frmx-cta-buttons">
					<a href="<?php echo esc_url( $upgrade_url ); ?>" class="frmx-btn frmx-btn-upgrade-lg">
						<span class="dashicons dashicons-star-filled"></span>
						<?php esc_html_e( 'Upgrade to Promax', 'forumax-pro' ); ?>
					</a>
					<a href="https://forumax.spider-themes.net/pricing/" target="_blank" class="frmx-btn frmx-btn-outline">
						<?php esc_html_e( 'Compare Plans', 'forumax-pro' ); ?>
					</a>
				</div>
			</div>
		</section>

		<!-- Other Promax Features -->
		<section class="frmx-locked-more-features">
			<h3><?php esc_html_e( 'More Promax Features', 'forumax-pro' ); ?></h3>
			<div class="frmx-more-features-grid">
				<div class="frmx-more-feature">
					<span class="dashicons dashicons-smiley"></span>
					<span><?php esc_html_e( 'Emoji Reactions', 'forumax-pro' ); ?></span>
				</div>
				<div class="frmx-more-feature">
					<span class="dashicons dashicons-bell"></span>
					<span><?php esc_html_e( 'Real-Time Alerts', 'forumax-pro' ); ?></span>
				</div>
				<div class="frmx-more-feature">
					<span class="dashicons dashicons-format-chat"></span>
					<span><?php esc_html_e( 'Private Chat', 'forumax-pro' ); ?></span>
				</div>
				<div class="frmx-more-feature">
					<span class="dashicons dashicons-admin-customizer"></span>
					<span><?php esc_html_e( 'Advanced Styling', 'forumax-pro' ); ?></span>
				</div>
			</div>
		</section>
	</div>
</div>
