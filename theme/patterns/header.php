<?php
/**
 * Title: Header
 * Slug: albor/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package Albor
 */

?>
<!-- wp:group {"align":"full","className":"albor-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"layout":{"type":"constrained","contentSize":"1440px"}} -->
<div class="wp-block-group alignfull albor-header" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group">
		<!-- wp:site-title {"level":0} /-->
		<!-- wp:navigation {"overlayMenu":"mobile","ariaLabel":"<?php echo esc_attr_x( 'Main', 'navigation landmark label', 'albor' ); ?>","layout":{"type":"flex","justifyContent":"center"}} /-->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:search {"label":"<?php echo esc_attr__( 'Search products', 'albor' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'albor' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"query":{"post_type":"product"},"className":"albor-header__search"} /-->
			<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon"} /-->
			<!-- wp:woocommerce/mini-cart /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
