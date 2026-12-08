<?php
/**
 * Title: Client header (centred)
 * Description: Reuses the Base announcement bar and the albor-sticky block style around a centred brand header.
 * Slug: albor-client-starter/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package AlborClientStarter
 */

?>
<!-- wp:pattern {"slug":"albor/announcement-bar"} /-->
<!-- wp:group {"align":"full","className":"albor-header is-style-albor-sticky","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|30"}}},"layout":{"type":"constrained","contentSize":"1440px"}} -->
<div class="wp-block-group alignfull albor-header is-style-albor-sticky" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30)">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group">
		<!-- wp:search {"label":"<?php echo esc_attr__( 'Search products', 'albor-client-starter' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'albor-client-starter' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"query":{"post_type":"product"},"className":"albor-header__search"} /-->
		<!-- wp:site-title {"level":0,"textAlign":"center"} /-->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon"} /-->
			<!-- wp:woocommerce/mini-cart /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"base","overlayTextColor":"contrast","ariaLabel":"<?php echo esc_attr_x( 'Main', 'navigation landmark label', 'albor-client-starter' ); ?>","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} /-->
</div>
<!-- /wp:group -->
