<?php
/**
 * Initialize the theme.
 *
 * @package prequel
 * @author  Brian Gardner
 * @license GPL-3.0-or-later
 * @link    https://briangardner.com/prequel/
 */

/**
 * Initialize theme setup.
 */
function prequel_setup() {
	// Add editor style sheet.
	add_editor_style( 'style.css' );

	// Disable core block patterns.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'prequel_setup' );

/**
 * Enqueue theme style sheet.
 */
function prequel_enqueue_style_sheet() {
	wp_enqueue_style(
		'prequel',
		get_parent_theme_file_uri( 'style.css' ),
		[],
		wp_get_theme( get_template() )->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'prequel_enqueue_style_sheet' );
