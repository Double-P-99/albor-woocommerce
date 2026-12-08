<?php
/**
 * ALBOR Client Starter bootstrap.
 *
 * @package AlborClientStarter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Client stylesheet loads after the parent's 'albor' handle.
 */
function albor_client_starter_enqueue_assets() {
	wp_enqueue_style(
		'albor-client-starter',
		get_stylesheet_directory_uri() . '/assets/css/client.css',
		array( 'albor' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'albor_client_starter_enqueue_assets' );

/**
 * Child theme translations.
 */
function albor_client_starter_setup() {
	load_child_theme_textdomain( 'albor-client-starter', get_stylesheet_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'albor_client_starter_setup' );
