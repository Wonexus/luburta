<?php
/**
 * Luburta bootstrap snippet (file-based; loaded via the Code Snippets plugin).
 *
 * Benign, observable marker used to verify that file-based snippets load on the
 * site (SC-006 / task T019). Outputs an HTML comment in the document <head>.
 * Replace or extend with real bootstrap logic as the store is built.
 *
 * @package Luburta
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Prevent direct access.
}

add_action(
	'wp_head',
	function () {
		echo "\n<!-- luburta-bootstrap snippet loaded -->\n";
	},
	99
);
