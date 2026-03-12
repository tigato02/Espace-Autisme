<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package ama
 */

$opt                         = get_option( 'ama_opt' );
$is_back_to_top_btn_switcher = $opt['is_back_to_top_btn_switcher'] ?? '1';

$footer_visibility                                  = function_exists( 'get_field' ) ? get_field( 'footer_visibility' ) : '1';
! isset( $footer_visibility ) && $footer_visibility = '1';

if ( $footer_visibility == '1' ) {
	$footer_visibility = function_exists( 'get_field' ) ? get_field( 'footer_visibility' ) : '1';
	$footer_visibility = $footer_visibility ?? '1';

	get_template_part( 'template-parts/footers/footer' );
}
?>

</div> <!-- Body Wrapper -->

<?php if ( $is_back_to_top_btn_switcher == '1' ) : ?>
	<a id="back-to-top" title="Back to Top"></a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
