<?php
/**
 * WholesalePro Child theme functions.
 *
 * Loads the parent theme stylesheet first, then this child theme's
 * stylesheet, so our custom styles override the parent safely.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', 'wholesalepro_child_enqueue_styles' );

function wholesalepro_child_enqueue_styles() {
	wp_enqueue_style(
		'wholesalepro-parent-style',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);

	wp_enqueue_style(
		'wholesalepro-child-style',
		get_stylesheet_uri(),
		array( 'wholesalepro-parent-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
