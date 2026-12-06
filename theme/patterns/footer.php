<?php
/**
 * Title: Footer
 * Slug: albor/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package Albor
 */

?>
<!-- wp:group {"align":"full","className":"albor-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"backgroundColor":"base-2","layout":{"type":"constrained","contentSize":"1440px"}} -->
<div class="wp-block-group alignfull albor-footer has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:site-title {"level":0} /-->
			<!-- wp:site-tagline {"textColor":"contrast-2","fontSize":"small"} /-->
		</div>
		<!-- /wp:group -->
		<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php echo esc_attr_x( 'Footer', 'navigation landmark label', 'albor' ); ?>"} /-->
	</div>
	<!-- /wp:group -->
	<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"x-small","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<p class="has-contrast-2-color has-text-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--50)">
	<?php
	/* translators: 1: WordPress (linked), 2: WooCommerce (linked). */
	echo wp_kses_post( sprintf( __( 'Powered by %1$s & %2$s', 'albor' ), '<a href="https://wordpress.org">WordPress</a>', '<a href="https://woocommerce.com">WooCommerce</a>' ) );
	?>
	</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
