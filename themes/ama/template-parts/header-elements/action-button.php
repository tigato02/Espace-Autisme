<?php
$opt = get_option( 'ama_opt' );

$is_dark_switcher = $opt['is_dark_switcher'] ?? '';
$action_btn_link  = function_exists( 'get_field' ) ? get_field( 'action_btn_link' ) : '';
$is_menu_btn      = function_exists( 'get_field' ) ? get_field( 'is_menu_btn' ) : '';
$is_menu_btn_opt  = $opt['is_menu_btn'] ?? '';
$is_menu_btn      = $is_menu_btn ?? $is_menu_btn_opt;

// Button Title
$btn_title = '';
if ( ! empty( $action_btn_link['title'] ) ) {
	$btn_title = $action_btn_link['title'];
} else {
	$btn_title = ! empty( $opt['menu_btn_label'] ) ? $opt['menu_btn_label'] : '';
}

// Button URL
$btn_url = '#';
if ( ! empty( $action_btn_link['url'] ) ) {
	$btn_url = $action_btn_link['url'];
} else {
	$btn_url = ! empty( $opt['menu_btn_url'] ) ? $opt['menu_btn_url'] : '';
}

// Button Target
$btn_target = '';
if ( ! empty( $action_btn_link['target'] ) ) {
	$btn_target = "target='{$action_btn_link['target']}'";
} else {
	$btn_target = ! empty( $opt['menu_btn_target'] ) ? "target='{$opt['menu_btn_target']}'" : '';
}

$button_style = function_exists( 'get_field' ) ? get_field( 'button_style' ) : '';
$btn_type     = '';

if ( ! empty( $button_style ) ) {
	$btn_type = ( $button_style == 'outline' ) ? 'tp_btn' : '';
} elseif ( $button_style == '' ) {
	$btn_type = 'tp_btn';
}

if ( ( $is_menu_btn == '1' && !empty($btn_title) ) || $is_dark_switcher == '1' ) :
	?>
	<div class="right-nav">
		<?php
		if ( $is_menu_btn == '1' && ! empty( $btn_title ) ) {

			$nav_link = <<<NAVLINK
             <a class="nav_btn tp_btn" href="{$btn_url}" {$btn_target}> {$btn_title} </a>
            NAVLINK;

			echo wp_kses( $nav_link, ama_allowed_html() );
		}

		if ( $is_dark_switcher == '1' ) {
            wp_enqueue_style( 'ama-dark-mode' );
            wp_enqueue_script( 'ama-dark-mode' );
			?>
			<div class="px-2 js-darkmode-btn" title="<?php esc_attr_e( 'Toggle dark mode', 'ama' ); ?>">
				<label for="something" class="tab-btn tab-btns">
					<i class="las la-moon"></i>
				</label>
				<label for="something" class="tab-btn">
					<i class="las la-sun"></i>
				</label>
				<label id="ball" class=" ball" for="something"></label>
				<input type="checkbox" name="something" id="something" class="dark_mode_switcher">
			</div>
		    <?php
        }
		?>
	</div>
	<?php
endif;
