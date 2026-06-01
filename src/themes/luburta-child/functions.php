<?php
/**
 * Luburta Child theme functions.
 *
 * Enqueues the Astra parent and child stylesheets. Keep customization here
 * (and in file-based snippets under /src/snippets) so parent/core updates stay safe.
 *
 * @package Luburta
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Prevent direct access.
}

add_action( 'wp_enqueue_scripts', 'luburta_child_enqueue_styles', 15 );

/**
 * Enqueue the parent (Astra) and child theme stylesheets.
 *
 * @return void
 */
function luburta_child_enqueue_styles() {
	wp_enqueue_style(
		'astra-parent-style',
		get_template_directory_uri() . '/style.css',
		array(),
		(string) wp_get_theme( 'astra' )->get( 'Version' )
	);

	wp_enqueue_style(
		'luburta-child-style',
		get_stylesheet_uri(),
		array( 'astra-parent-style' ),
		(string) wp_get_theme()->get( 'Version' )
	);
}
