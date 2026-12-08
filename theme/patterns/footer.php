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

$albor_has_wc   = function_exists( 'wc_get_page_permalink' );
$albor_shop_url = $albor_has_wc ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$albor_privacy  = get_privacy_policy_url();
?>
<!-- wp:group {"align":"full","className":"albor-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"backgroundColor":"base-2","layout":{"type":"constrained","contentSize":"1440px"}} -->
<div class="wp-block-group alignfull albor-footer has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"className":"albor-footer__columns","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":5,"minimumColumnWidth":"12rem"}} -->
	<div class="wp-block-group albor-footer__columns">
		<!-- wp:group {"className":"albor-footer__brand","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group albor-footer__brand">
			<!-- wp:site-logo {"width":96} /-->
			<!-- wp:site-title {"level":0} /-->
			<!-- wp:site-tagline {"textColor":"contrast-2","fontSize":"small"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"fontSize":"small"} -->
			<h2 class="wp-block-heading has-small-font-size"><?php esc_html_e( 'Shop', 'albor' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php echo esc_attr_x( 'Shop', 'navigation landmark label', 'albor' ); ?>","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'All products', 'albor' ); ?>","url":"<?php echo esc_url( $albor_shop_url ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'New arrivals', 'albor' ); ?>","url":"<?php echo esc_url( add_query_arg( 'orderby', 'date', $albor_shop_url ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- /wp:navigation -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"fontSize":"small"} -->
			<h2 class="wp-block-heading has-small-font-size"><?php esc_html_e( 'Customer care', 'albor' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php echo esc_attr_x( 'Customer care', 'navigation landmark label', 'albor' ); ?>","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<?php if ( $albor_has_wc ) : ?>
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'My account', 'albor' ); ?>","url":"<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Cart', 'albor' ); ?>","url":"<?php echo esc_url( wc_get_page_permalink( 'cart' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<?php endif; ?>
				<?php if ( $albor_privacy ) : ?>
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Privacy policy', 'albor' ); ?>","url":"<?php echo esc_url( $albor_privacy ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<?php endif; ?>
			<!-- /wp:navigation -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"fontSize":"small"} -->
			<h2 class="wp-block-heading has-small-font-size"><?php esc_html_e( 'Contact', 'albor' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"small"} -->
			<p class="has-contrast-2-color has-text-color has-small-font-size"><?php esc_html_e( 'Add your email address, phone number or opening hours here.', 'albor' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:social-links {"className":"albor-footer__social is-style-logos-only","layout":{"type":"flex","flexWrap":"wrap"}} -->
			<ul class="wp-block-social-links albor-footer__social is-style-logos-only">
				<!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /-->
				<!-- wp:social-link {"url":"https://www.facebook.com/","service":"facebook"} /-->
				<!-- wp:social-link {"url":"https://www.pinterest.com/","service":"pinterest"} /-->
			</ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"albor-footer__newsletter","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group albor-footer__newsletter">
			<!-- wp:heading {"fontSize":"small"} -->
			<h2 class="wp-block-heading has-small-font-size"><?php esc_html_e( 'Newsletter', 'albor' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"small"} -->
			<p class="has-contrast-2-color has-text-color has-small-font-size"><?php esc_html_e( 'News about new arrivals and offers. Link this button to the sign-up page of your newsletter service.', 'albor' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Subscribe', 'albor' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"x-small","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
	<p class="has-contrast-2-color has-text-color has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--60)">
	<?php
	/* translators: 1: WordPress (linked), 2: WooCommerce (linked). */
	echo wp_kses_post( sprintf( __( 'Powered by %1$s & %2$s', 'albor' ), '<a href="https://wordpress.org">WordPress</a>', '<a href="https://woocommerce.com">WooCommerce</a>' ) );
	?>
	</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
