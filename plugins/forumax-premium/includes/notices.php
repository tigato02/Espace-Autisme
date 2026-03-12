<?php
/**
 * Notice
 * Activate the Forumax
 *
 * @return void
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

include_once BBPCPRO_PATH . '/includes/Admin/core_installer.php';
new bbpCore_Install_Core( '' );

add_action( 'admin_notices', function() {

	$has_installed = get_plugins();
	$button_text   = isset( $has_installed['forumax/forumax.php'] ) ? __( 'Activate Now!', 'forumax-pro' ) : __( 'Install Now!', 'forumax-pro' );

	if ( ! class_exists( 'Forumax' ) ) :
		?>
		<div class="error notice is-dismissible bottom-10">
			<p>
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: 1: Forumax Pro, 2: Forumax */
						__( '<strong>%1$s</strong> requires the <strong>%2$s</strong> Free version plugin to be installed and activated. Please get the plugin now!', 'forumax-pro' ),
						esc_html__( 'Forumax Pro', 'forumax-pro' ),
						esc_html__( 'Forumax', 'forumax-pro' )
					)
				);
				?>
			</p>
			<p>
				<button id="forumax-install-core" class="button button-primary">
					<?php echo esc_html( $button_text ); ?>
				</button>
			</p>
		</div>
		<?php
	endif;

} );
