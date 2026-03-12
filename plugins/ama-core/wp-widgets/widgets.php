<?php
// Require widget files
require plugin_dir_path(__FILE__) . 'Recent_posts.php';
require plugin_dir_path(__FILE__) . 'About.php';
require plugin_dir_path(__FILE__) . 'Ama_newsletter.php';

// Register Widgets
add_action('widgets_init', function () {
	register_widget('AmaCore\WpWidgets\Recent_Posts');
	register_widget('AmaCore\WpWidgets\About');
	register_widget('AmaCore\WpWidgets\Ama_newsletter');
});
