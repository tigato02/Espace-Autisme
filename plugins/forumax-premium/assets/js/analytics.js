/**
 * Forumax Analytics JavaScript
 *
 * Handles chart initialization for all analytics tabs.
 *
 * @package Forumax_Pro
 * @since   2.0.0
 */

(function ($) {
	'use strict';

	$(document).ready(function () {
		ForumaxAnalytics.init();
	});

	var ForumaxAnalytics = {
		colors: {
			primary: '#6831c1',
			primaryLight: 'rgba(104, 49, 193, 0.1)',
			secondary: '#3b82f6',
			secondaryLight: 'rgba(59, 130, 246, 0.1)',
			success: '#10b981',
			warning: '#f59e0b',
			danger: '#ef4444',
			muted: '#6b7280',
			border: '#e5e7eb',
		},

		init: function () {
			if (typeof Chart === 'undefined') return;

			Chart.defaults.font.family = "'Inter', sans-serif";
			Chart.defaults.font.size = 12;
			Chart.defaults.color = this.colors.muted;

			this.initActivityChart();
			this.initResolutionChart();
			this.initHoursChart();
			this.initDaysChart();
			this.initViewsChart();
			this.initSearchTrendsChart();
			this.initDistributionChart();
			this.initUserGrowthChart();
			this.initResolutionTrendChart();
			this.initContributionTrendChart();
			this.initPeriodSelector();
		},

		initActivityChart: function () {
			var ctx = document.getElementById('frmx-activity-chart');
			if (!ctx || typeof forumaxChartData === 'undefined' || !forumaxChartData.activity) return;

			var data = forumaxChartData.activity;
			new Chart(ctx, {
				type: 'line',
				data: {
					labels: data.labels,
					datasets: [
						{
							label: 'Topics',
							data: data.topics,
							borderColor: this.colors.primary,
							backgroundColor: this.colors.primaryLight,
							borderWidth: 2,
							fill: true,
							tension: 0.4,
							pointRadius: 3,
							pointBackgroundColor: this.colors.primary,
						},
						{
							label: 'Replies',
							data: data.replies,
							borderColor: this.colors.secondary,
							backgroundColor: this.colors.secondaryLight,
							borderWidth: 2,
							fill: true,
							tension: 0.4,
							pointRadius: 3,
							pointBackgroundColor: this.colors.secondary,
						},
					],
				},
				options: this.getLineOptions(),
			});
		},

		initResolutionChart: function () {
			var ctx = document.getElementById('frmx-resolution-chart');
			if (!ctx || typeof forumaxChartData === 'undefined' || !forumaxChartData.resolution) return;

			var data = forumaxChartData.resolution;
			new Chart(ctx, {
				type: 'doughnut',
				data: {
					labels: ['Solved', 'Closed', 'Open', 'No Replies'],
					datasets: [{
						data: [data.solved, data.closed, data.open, data.noReplies],
						backgroundColor: [this.colors.success, this.colors.muted, this.colors.secondary, this.colors.warning],
						borderWidth: 0,
						hoverOffset: 8,
					}],
				},
				options: this.getDoughnutOptions(),
			});
		},

		initHoursChart: function () {
			var ctx = document.getElementById('frmx-hours-chart');
			if (!ctx || typeof forumaxChartData === 'undefined' || !forumaxChartData.peakHours) return;

			var hours = Array.from({ length: 24 }, (_, i) => i);
			var counts = hours.map(h => {
				var found = forumaxChartData.peakHours.find(p => p.hour === h);
				return found ? found.count : 0;
			});

			new Chart(ctx, {
				type: 'bar',
				data: {
					labels: hours.map(h => h + ':00'),
					datasets: [{
						label: 'Posts',
						data: counts,
						backgroundColor: this.colors.primary,
						borderRadius: 4,
					}],
				},
				options: this.getBarOptions(),
			});
		},

		initDaysChart: function () {
			var ctx = document.getElementById('frmx-days-chart');
			if (!ctx || typeof forumaxChartData === 'undefined' || !forumaxChartData.dayOfWeek) return;

			new Chart(ctx, {
				type: 'bar',
				data: {
					labels: forumaxChartData.dayOfWeek.map(d => d.day),
					datasets: [{
						label: 'Posts',
						data: forumaxChartData.dayOfWeek.map(d => d.count),
						backgroundColor: this.colors.secondary,
						borderRadius: 4,
					}],
				},
				options: this.getBarOptions(),
			});
		},

		initViewsChart: function () {
			var ctx = document.getElementById('frmx-views-chart');
			if (!ctx || typeof forumaxChartData === 'undefined' || !forumaxChartData.viewsByForum) return;

			new Chart(ctx, {
				type: 'bar',
				data: {
					labels: forumaxChartData.viewsByForum.map(f => f.title.substring(0, 15)),
					datasets: [{
						label: 'Views',
						data: forumaxChartData.viewsByForum.map(f => f.views),
						backgroundColor: this.colors.primary,
						borderRadius: 4,
					}],
				},
				options: { ...this.getBarOptions(), indexAxis: 'y' },
			});
		},

		initSearchTrendsChart: function () {
			var ctx = document.getElementById('frmx-search-trends-chart');
			if (!ctx || typeof forumaxChartData === 'undefined' || !forumaxChartData.searchTrends) return;

			new Chart(ctx, {
				type: 'line',
				data: {
					labels: forumaxChartData.searchTrends.map(t => t.date),
					datasets: [{
						label: 'Searches',
						data: forumaxChartData.searchTrends.map(t => t.count),
						borderColor: this.colors.secondary,
						backgroundColor: this.colors.secondaryLight,
						borderWidth: 2,
						fill: true,
						tension: 0.4,
					}],
				},
				options: this.getLineOptions(),
			});
		},

		initDistributionChart: function () {
			var ctx = document.getElementById('frmx-distribution-chart');
			if (!ctx || typeof forumaxChartData === 'undefined' || !forumaxChartData.activityDistribution) return;

			var colors = [this.colors.primary, this.colors.secondary, this.colors.success, this.colors.warning, this.colors.danger];
			new Chart(ctx, {
				type: 'doughnut',
				data: {
					labels: forumaxChartData.activityDistribution.map(t => t.tier),
					datasets: [{
						data: forumaxChartData.activityDistribution.map(t => t.count),
						backgroundColor: colors,
						borderWidth: 0,
					}],
				},
				options: this.getDoughnutOptions(),
			});
		},

		initUserGrowthChart: function () {
			var ctx = document.getElementById('frmx-user-growth-chart');
			if (!ctx || typeof forumaxChartData === 'undefined' || !forumaxChartData.userGrowth) return;

			new Chart(ctx, {
				type: 'line',
				data: {
					labels: forumaxChartData.userGrowth.map(d => d.date),
					datasets: [
						{
							label: 'Active Users',
							data: forumaxChartData.userGrowth.map(d => d.active_users),
							borderColor: this.colors.primary,
							backgroundColor: this.colors.primaryLight,
							borderWidth: 2,
							fill: true,
							tension: 0.4,
						},
						{
							label: 'New Users',
							data: forumaxChartData.userGrowth.map(d => d.new_users),
							borderColor: this.colors.success,
							backgroundColor: 'rgba(16, 185, 129, 0.1)',
							borderWidth: 2,
							fill: true,
							tension: 0.4,
						},
					],
				},
				options: this.getLineOptions(),
			});
		},

		initResolutionTrendChart: function () {
			var ctx = document.getElementById('frmx-resolution-trend-chart');
			if (!ctx || typeof forumaxChartData === 'undefined' || !forumaxChartData.resolutionTrend) return;

			new Chart(ctx, {
				type: 'bar',
				data: {
					labels: forumaxChartData.resolutionTrend.map(d => d.date),
					datasets: [{
						label: 'Solved',
						data: forumaxChartData.resolutionTrend.map(d => d.solved),
						backgroundColor: this.colors.success,
						borderRadius: 4,
					}],
				},
				options: this.getBarOptions(),
			});
		},

		initContributionTrendChart: function () {
			var ctx = document.getElementById('frmx-contribution-trend-chart');
			if (!ctx || typeof forumaxContributorsData === 'undefined' || !forumaxContributorsData.contributionTrend) return;

			var data = forumaxContributorsData.contributionTrend;
			
			new Chart(ctx, {
				type: 'line',
				data: {
					labels: data.map(d => d.date),
					datasets: [
						{
							label: forumaxContributorsData.labels.contributors,
							data: data.map(d => d.contributors),
							borderColor: this.colors.primary,
							backgroundColor: this.colors.primaryLight,
							borderWidth: 2,
							fill: true,
							tension: 0.4,
						},
						{
							label: forumaxContributorsData.labels.posts,
							data: data.map(d => d.posts),
							borderColor: this.colors.success,
							backgroundColor: 'rgba(16, 185, 129, 0.1)',
							borderWidth: 2,
							fill: true,
							tension: 0.4,
						}
					],
				},
				options: this.getLineOptions(),
			});
		},

		getLineOptions: function () {
			return {
				responsive: true,
				maintainAspectRatio: false,
				interaction: { mode: 'index', intersect: false },
				plugins: { legend: { display: false }, tooltip: this.getTooltipOptions() },
				scales: {
					x: { grid: { display: false }, ticks: { maxRotation: 0, maxTicksLimit: 10 } },
					y: { beginAtZero: true, grid: { color: this.colors.border, drawBorder: false }, ticks: { stepSize: 1, precision: 0 } },
				},
			};
		},

		getBarOptions: function () {
			return {
				responsive: true,
				maintainAspectRatio: true,
				aspectRatio: 2,
				plugins: { legend: { display: false }, tooltip: this.getTooltipOptions() },
				scales: {
					x: { grid: { display: false } },
					y: { beginAtZero: true, grid: { color: this.colors.border, drawBorder: false } },
				},
			};
		},

		getDoughnutOptions: function () {
			return {
				responsive: true,
				maintainAspectRatio: false,
				cutout: '65%',
				plugins: { legend: { display: false }, tooltip: this.getTooltipOptions() },
			};
		},

		getTooltipOptions: function () {
			return {
				backgroundColor: '#1e1e2f',
				titleFont: { size: 13, weight: 600 },
				bodyFont: { size: 12 },
				padding: 12,
				cornerRadius: 8,
			};
		},

		initPeriodSelector: function () {
			$('#frmx-analytics-period').on('change', function () {
				var url = new URL(window.location.href);
				url.searchParams.set('period', $(this).val());
				window.location.href = url.toString();
			});
		},
	};

	window.ForumaxAnalytics = ForumaxAnalytics;
})(jQuery);
