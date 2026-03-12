<?php
/**
 * Analytics Main Template
 *
 * Main layout with sidebar navigation for analytics tabs.
 * This page is only accessible to users on the Promax plan.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Variables passed from Analytics class
// $tabs, $current_tab, $period, $tab_data
?>

<div class="wrap frmx-analytics-wrap">
	<div class="frmx-analytics frmx-analytics-tabbed">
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
					<p><?php echo esc_html( $tabs[ $current_tab ]['description'] ); ?></p>
				</div>
			</div>
			<div class="frmx-analytics-header-right">
				<div class="frmx-period-selector">
					<select id="frmx-analytics-period">
						<option value="7days" <?php selected( $period, '7days' ); ?>><?php esc_html_e( 'Last 7 Days', 'forumax-pro' ); ?></option>
						<option value="30days" <?php selected( $period, '30days' ); ?>><?php esc_html_e( 'Last 30 Days', 'forumax-pro' ); ?></option>
						<option value="90days" <?php selected( $period, '90days' ); ?>><?php esc_html_e( 'Last 90 Days', 'forumax-pro' ); ?></option>
						<option value="year" <?php selected( $period, 'year' ); ?>><?php esc_html_e( 'Last Year', 'forumax-pro' ); ?></option>
					</select>
				</div>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=forumax' ) ); ?>"
					class="frmx-btn frmx-btn-secondary">
					<span class="dashicons dashicons-arrow-left-alt"></span>
					<?php esc_html_e( 'Dashboard', 'forumax-pro' ); ?>
				</a>
			</div>
		</header>

		<!-- Main Content with Sidebar -->
		<div class="frmx-analytics-layout">
			<!-- Sidebar Navigation -->
			<aside class="frmx-analytics-nav">
				<nav class="frmx-nav-tabs">
					<?php foreach ( $tabs as $tab_id => $tab ) : ?>
						<a href="<?php echo esc_url( add_query_arg( [ 'tab' => $tab_id, 'period' => $period ], admin_url( 'admin.php?page=forumax-analytics' ) ) ); ?>"
							class="frmx-nav-tab <?php echo $current_tab === $tab_id ? 'is-active' : ''; ?>">
							<span class="dashicons <?php echo esc_attr( $tab['icon'] ); ?>"></span>
							<span class="frmx-tab-title"><?php echo esc_html( $tab['title'] ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>

				<!-- Quick Stats Sidebar Widget -->
				<div class="frmx-nav-widget">
					<h4><?php esc_html_e( 'Quick Stats', 'forumax-pro' ); ?></h4>
					<?php 
					$quick_stats = isset( $tab_data['stats'] ) ? $tab_data['stats'] : [];
					if ( empty( $quick_stats ) && $current_tab === 'overview' ) {
						$quick_stats = $tab_data['stats'] ?? [];
					}
					?>
					<div class="frmx-quick-stats">
						<div class="frmx-quick-stat">
							<span class="frmx-qs-value"><?php echo esc_html( number_format_i18n( $quick_stats['total_topics'] ?? 0 ) ); ?></span>
							<span class="frmx-qs-label"><?php esc_html_e( 'Topics', 'forumax-pro' ); ?></span>
						</div>
						<div class="frmx-quick-stat">
							<span class="frmx-qs-value"><?php echo esc_html( number_format_i18n( $quick_stats['total_replies'] ?? 0 ) ); ?></span>
							<span class="frmx-qs-label"><?php esc_html_e( 'Replies', 'forumax-pro' ); ?></span>
						</div>
						<div class="frmx-quick-stat">
							<span class="frmx-qs-value"><?php echo esc_html( ( $quick_stats['resolution_rate'] ?? 0 ) . '%' ); ?></span>
							<span class="frmx-qs-label"><?php esc_html_e( 'Resolved', 'forumax-pro' ); ?></span>
						</div>
					</div>
				</div>
			</aside>

			<!-- Tab Content -->
			<main class="frmx-analytics-content-area">
				<?php
				// Include the appropriate tab template
				$tab_template = BBPCPRO_PATH . '/includes/Admin/templates/analytics-tabs/' . $current_tab . '.php';
				if ( file_exists( $tab_template ) ) {
					include $tab_template;
				} else {
					// Fallback to overview if tab template doesn't exist
					include BBPCPRO_PATH . '/includes/Admin/templates/analytics-tabs/overview.php';
				}
				?>
			</main>
		</div>
	</div>
</div>
