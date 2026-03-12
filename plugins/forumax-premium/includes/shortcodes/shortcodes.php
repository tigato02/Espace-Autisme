<?php
/**
 * bbPress Profile Link Shortcode
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'forumax_profile_link', function( $content ) {
	if ( function_exists( 'forumax_is_premium' ) && forumax_is_premium() ) {
		$content = bbp_get_user_profile_url( bbp_get_current_user_id() );
	}
	return $content;
} );
