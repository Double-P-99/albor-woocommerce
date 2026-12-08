<?php
/**
 * ALBOR demo store initialisation. Development tool — never shipped in the theme ZIP.
 *
 * Run: npm run demo:init   (wp eval-file inside the wp-env cli container)
 *
 * Safety:
 * - Refuses to run unless WP_ENVIRONMENT_TYPE is "local" or "development".
 * - Idempotent: products are keyed by SKU, terms/pages by slug. Existing items are skipped, never overwritten.
 * - All data is synthetic. Images are generated plain colour tiles (no third-party assets).
 *
 * @package Albor
 */

// phpcs:disable WordPress.WP.AlternativeFunctions -- CLI dev tool.

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( 'Run with WP-CLI.' );
}

if ( ! in_array( wp_get_environment_type(), array( 'local', 'development' ), true ) ) {
	WP_CLI::error( 'Refusing to seed demo data: environment type is "' . wp_get_environment_type() . '". Only local/development are allowed.' );
}

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'WooCommerce is not active.' );
}

require_once ABSPATH . 'wp-admin/includes/image.php';
wp_raise_memory_limit( 'image' );

/*
 * Ensure ALBOR Base or an ALBOR child theme is active. Right after `wp-env reset`, the activation in
 * `npm run env:start` can silently not stick (observed with wp-env 12.3.0), so the seed re-checks.
 */
if ( 'albor' !== get_template() ) {
	switch_theme( 'albor' );
	WP_CLI::log( 'Activated theme: albor' );
}

/* Store basics (local env only). */
update_option( 'blogname', 'ALBOR Demo' );
update_option( 'blogdescription', 'A synthetic demo store for theme development.' );
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_allow_tracking', 'no' );
update_option( 'woocommerce_show_marketplace_suggestions', 'no' );
update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true ) );
update_option( 'permalink_structure', '/%postname%/' );
WC_Install::create_pages();

/**
 * Create a page if its slug does not exist.
 *
 * @param string $slug    Slug.
 * @param string $title   Title.
 * @param string $content Block content.
 * @return int Page ID.
 */
function albor_demo_page( $slug, $title, $content ) {
	$existing = get_page_by_path( $slug );
	if ( $existing ) {
		return $existing->ID;
	}
	WP_CLI::log( "Page: $title" );
	return wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => $content,
		)
	);
}

albor_demo_page( 'about', 'About', "<!-- wp:paragraph -->\n<p>This is a sample About page for the ALBOR demo store. All content is placeholder text.</p>\n<!-- /wp:paragraph -->" );
albor_demo_page( 'contact', 'Contact', "<!-- wp:paragraph -->\n<p>This is a sample Contact page. Replace it with your store's contact details.</p>\n<!-- /wp:paragraph -->" );

/**
 * Get or create a product category.
 *
 * @param string $name Name.
 * @return int Term ID.
 */
function albor_demo_cat( $name ) {
	$term = term_exists( $name, 'product_cat' );
	if ( ! $term ) {
		$term = wp_insert_term( $name, 'product_cat' );
	}
	return (int) $term['term_id'];
}

/**
 * Get or create a global attribute with terms. Returns taxonomy name.
 *
 * @param string   $name  Attribute label.
 * @param string[] $terms Term names.
 * @return string
 */
function albor_demo_attribute( $name, $terms ) {
	$slug     = sanitize_title( $name );
	$taxonomy = wc_attribute_taxonomy_name( $slug );
	if ( ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
		wc_create_attribute(
			array(
				'name' => $name,
				'slug' => $slug,
			)
		);
	}
	if ( ! taxonomy_exists( $taxonomy ) ) {
		register_taxonomy( $taxonomy, 'product' );
	}
	foreach ( $terms as $term ) {
		if ( ! term_exists( $term, $taxonomy ) ) {
			wp_insert_term( $term, $taxonomy );
		}
	}
	return $taxonomy;
}

/**
 * Generate a plain colour JPEG and attach it to the media library.
 *
 * @param string $slug File slug.
 * @param string $hex  Colour like "d8d2c8".
 * @return int Attachment ID, 0 if GD is unavailable.
 */
function albor_demo_image( $slug, $hex ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return 0;
	}
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'name'        => "albor-demo-$slug",
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	// Reuse only if the file still exists: recreating wp-env containers can drop uploads but keep the DB.
	if ( $found && file_exists( (string) get_attached_file( $found[0] ) ) ) {
		return $found[0];
	}
	$existing_id       = $found ? $found[0] : 0;
	$img               = imagecreatetruecolor( 800, 1000 );
	list( $r, $g, $b ) = sscanf( $hex, '%02x%02x%02x' );
	imagefill( $img, 0, 0, imagecolorallocate( $img, $r, $g, $b ) );
	$upload = wp_upload_dir();
	$file   = trailingslashit( $upload['path'] ) . "albor-demo-$slug.jpg";
	imagejpeg( $img, $file, 85 );
	imagedestroy( $img );
	$id = wp_insert_attachment(
		array(
			'ID'             => $existing_id,
			'post_title'     => "albor-demo-$slug",
			'post_name'      => "albor-demo-$slug",
			'post_mime_type' => 'image/jpeg',
			'post_status'    => 'inherit',
		),
		$file
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
	update_post_meta( $id, '_wp_attachment_image_alt', '' ); // Decorative placeholder.
	return $id;
}

/**
 * Seed categories, attributes and products. Wrapped in a function to keep variables local.
 */
function albor_demo_products() {
	$albor_cats  = array(
		'apparel'     => albor_demo_cat( 'Apparel' ),
		'accessories' => albor_demo_cat( 'Accessories' ),
		'home'        => albor_demo_cat( 'Home' ),
	);
	$albor_size  = albor_demo_attribute( 'Size', array( 'S', 'M', 'L' ) );
	$albor_color = albor_demo_attribute( 'Color', array( 'Charcoal', 'Oat' ) );

	$albor_simple = array(
		array( 'ALB-001', 'Linen Overshirt', 'apparel', '120', '', 'instock', 'd8d2c8' ),
		array( 'ALB-002', 'Wool Scarf', 'accessories', '65', '49', 'instock', 'b9b2a6' ),
		array( 'ALB-003', 'Ceramic Vase', 'home', '48', '', 'instock', 'e6e1d8' ),
		array( 'ALB-004', 'Leather Card Holder', 'accessories', '55', '', 'outofstock', '8c7b6b' ),
		array( 'ALB-005', 'Stoneware Mug', 'home', '24', '', 'instock', 'c9c3b8' ),
	);

	foreach ( $albor_simple as list( $sku, $name, $cat, $price, $sale, $stock, $hex ) ) {
		$image_id = albor_demo_image( strtolower( $sku ), $hex ); // Runs for existing products too: repairs missing files.
		if ( wc_get_product_id_by_sku( $sku ) ) {
			continue;
		}
		$product = new WC_Product_Simple();
		$product->set_props(
			array(
				'name'              => $name,
				'sku'               => $sku,
				'regular_price'     => $price,
				'sale_price'        => $sale,
				'stock_status'      => $stock,
				'category_ids'      => array( $albor_cats[ $cat ] ),
				'short_description' => 'Synthetic demo product.',
				'description'       => 'Placeholder description for the ALBOR demo store. This product does not exist.',
				'image_id'          => $image_id,
			)
		);
		$product->save();
		WP_CLI::log( "Simple product: $name" );
	}

	/* Variable products: [ sku, name, cat, taxonomy, terms, price, out-of-stock term, colour ]. */
	$albor_variable = array(
		array( 'ALB-101', 'Cotton Tee', 'apparel', $albor_size, array( 'S', 'M', 'L' ), '38', 'L', 'efece6' ),
		array( 'ALB-102', 'Merino Knit', 'apparel', $albor_color, array( 'Charcoal', 'Oat' ), '140', '', '6b6760' ),
	);

	foreach ( $albor_variable as list( $sku, $name, $cat, $taxonomy, $terms, $price, $oos, $hex ) ) {
		$image_id = albor_demo_image( strtolower( $sku ), $hex );
		if ( wc_get_product_id_by_sku( $sku ) ) {
			continue;
		}
		$term_ids  = array_map(
			function ( $t ) use ( $taxonomy ) {
				return get_term_by( 'name', $t, $taxonomy )->term_id;
			},
			$terms
		);
		$attribute = new WC_Product_Attribute();
		$attribute->set_id( wc_attribute_taxonomy_id_by_name( $taxonomy ) );
		$attribute->set_name( $taxonomy );
		$attribute->set_options( $term_ids );
		$attribute->set_visible( true );
		$attribute->set_variation( true );

		$product = new WC_Product_Variable();
		$product->set_props(
			array(
				'name'              => $name,
				'sku'               => $sku,
				'category_ids'      => array( $albor_cats[ $cat ] ),
				'attributes'        => array( $attribute ),
				'short_description' => 'Synthetic demo product with variations.',
				'description'       => 'Placeholder description for the ALBOR demo store. This product does not exist.',
				'image_id'          => $image_id,
			)
		);
		$parent_id = $product->save();
		wp_set_object_terms( $parent_id, $term_ids, $taxonomy );

		foreach ( $terms as $term ) {
			$variation = new WC_Product_Variation();
			$variation->set_props(
				array(
					'parent_id'     => $parent_id,
					'sku'           => $sku . '-' . sanitize_title( $term ),
					'regular_price' => $price,
					'stock_status'  => $term === $oos ? 'outofstock' : 'instock',
					'attributes'    => array( $taxonomy => get_term_by( 'name', $term, $taxonomy )->slug ),
				)
			);
			$variation->save();
		}
		WC_Product_Variable::sync( $parent_id );
		WP_CLI::log( "Variable product: $name" );
	}
}
albor_demo_products();

/**
 * Main navigation. The Navigation block falls back to the most recent wp_navigation post.
 * Includes one submenu (product categories) so E2E can cover dropdowns. Idempotent: the post is
 * created once, and the submenu is appended to an existing post that lacks one.
 */
function albor_demo_navigation() {
	$nav = get_posts(
		array(
			'post_type'   => 'wp_navigation',
			'name'        => 'albor-main',
			'post_status' => 'any',
			'numberposts' => 1,
		)
	);
	if ( $nav && str_contains( $nav[0]->post_content, 'wp:navigation-submenu' ) ) {
		return;
	}

	$link = '<!-- wp:navigation-link {"label":"%s","type":"%s","id":%d,"url":"%s","kind":"%s"} /-->';
	$sub  = '';
	foreach ( array( 'Apparel', 'Accessories', 'Home' ) as $name ) {
		$term = get_term_by( 'name', $name, 'product_cat' );
		$sub .= sprintf( $link, esc_attr( $term->name ), 'product_cat', $term->term_id, esc_url( get_term_link( $term ) ), 'taxonomy' );
	}
	$submenu = sprintf(
		'<!-- wp:navigation-submenu {"label":"Collections","url":"%s","kind":"custom"} -->%s<!-- /wp:navigation-submenu -->',
		esc_url( wc_get_page_permalink( 'shop' ) ),
		$sub
	);

	if ( $nav ) {
		wp_update_post(
			array(
				'ID'           => $nav[0]->ID,
				'post_content' => $nav[0]->post_content . $submenu,
			)
		);
		WP_CLI::log( 'Navigation: added Collections submenu' );
		return;
	}

	$links = '';
	foreach ( array( wc_get_page_id( 'shop' ), get_page_by_path( 'about' )->ID, get_page_by_path( 'contact' )->ID ) as $id ) {
		$links .= sprintf( $link, esc_attr( get_the_title( $id ) ), 'page', $id, esc_url( get_permalink( $id ) ), 'post-type' );
	}
	wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_name'    => 'albor-main',
			'post_title'   => 'Main',
			'post_content' => $links . $submenu,
		)
	);
	WP_CLI::log( 'Navigation: Main' );
}

albor_demo_navigation();

flush_rewrite_rules();
WP_CLI::success( 'ALBOR demo data ready.' );
