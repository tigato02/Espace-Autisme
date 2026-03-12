<?php
Redux::set_section( 'ama_opt', array(
	'title'  => esc_html__( 'Social links', 'ama' ),
	'id'     => 'opt_social_links',
	'icon'   => 'dashicons dashicons-share',
	'fields' => array(

		array(
			'id'      => 'facebook',
			'type'    => 'text',
			'title'   => esc_html__( 'Facebook', 'ama' ),
			'default' => '#'
		),

		array(
			'id'      => 'twitter',
			'type'    => 'text',
			'title'   => esc_html__( 'Twitter', 'ama' ),
			'default' => '#'
		),

		array(
			'id'    => 'instagram',
			'type'  => 'text',
			'title' => esc_html__( 'Instagram', 'ama' ),
		),

		array(
			'id'      => 'linkedin',
			'type'    => 'text',
			'title'   => esc_html__( 'LinkedIn', 'ama' ),
			'default' => '#'
		),

		array(
			'id'    => 'youtube',
			'type'  => 'text',
			'title' => esc_html__( 'Youtube', 'ama' ),
		),

		array(
			'id'    => 'dribbble',
			'type'  => 'text',
			'title' => esc_html__( 'Dribbble', 'ama' ),
		),

		array(
			'id'    => 'github',
			'type'  => 'text',
			'title' => esc_html__( 'GitHub', 'ama' ),
		),

	),
) );