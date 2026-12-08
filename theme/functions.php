<?php
/**
 * ALBOR Base theme bootstrap.
 *
 * Child themes: see docs/architecture/customization-contract.md. Parent assets always load from the
 * parent directory (never resolved through the child), so a child adds its own stylesheet with
 * 'albor' as a dependency instead of shadowing parent files.
 *
 * @package Albor
 */

defined( 'ABSPATH' ) || exit;

define( 'ALBOR_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

/**
 * Theme setup.
 */
function albor_setup() {
	load_theme_textdomain( 'albor', get_parent_theme_file_path( 'languages' ) );
	add_editor_style( get_parent_theme_file_uri( 'assets/css/albor.css' ) );
}
add_action( 'after_setup_theme', 'albor_setup' );

/**
 * Base front-end stylesheet. Handle 'albor' is part of the public contract.
 */
function albor_enqueue_assets() {
	wp_enqueue_style(
		'albor',
		get_parent_theme_file_uri( 'assets/css/albor.css' ),
		array(),
		ALBOR_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'albor_enqueue_assets' );

/**
 * Opt-in sticky header. Applied to the header's Group block in the Site Editor (Styles panel);
 * albor.css makes the enclosing template part sticky. Class `is-style-albor-sticky` is in the contract.
 */
function albor_register_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'albor-sticky',
			'label' => __( 'Sticky header', 'albor' ),
		)
	);
}
add_action( 'init', 'albor_register_block_styles' );

/**
 * ALBOR headers place the account and mini-cart blocks explicitly. WooCommerce would otherwise
 * auto-insert duplicates after core/navigation via the Block Hooks API, because it cannot see
 * blocks that live inside a referenced pattern.
 *
 * @param string[] $hooked_blocks Hooked block names.
 * @param string   $position      Relative position.
 * @param string   $anchor_block  Anchor block name.
 * @return string[]
 */
function albor_skip_woocommerce_header_hooks( $hooked_blocks, $position, $anchor_block ) {
	if ( 'core/navigation' !== $anchor_block ) {
		return $hooked_blocks;
	}
	return array_values( array_diff( $hooked_blocks, array( 'woocommerce/customer-account', 'woocommerce/mini-cart' ) ) );
}
add_filter( 'hooked_block_types', 'albor_skip_woocommerce_header_hooks', 20, 3 );
