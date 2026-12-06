<?php
/**
 * Title: Client hero (split)
 * Slug: albor-client-starter/hero
 * Categories: banner
 * Description: Two-column editorial hero with eyebrow, display heading and call to action.
 *
 * @package AlborClientStarter
 */

?>
<!-- wp:columns {"align":"full","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"0"},"margin":{"top":"0"}}}} -->
<div class="wp-block-columns alignfull are-vertically-aligned-center" style="margin-top:0">
	<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-column is-vertically-aligned-center" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--60)">
		<!-- wp:paragraph {"className":"client-hero__eyebrow","textColor":"accent","fontSize":"x-small"} -->
		<p class="client-hero__eyebrow has-accent-color has-text-color has-x-small-font-size"><?php esc_html_e( 'The autumn edit', 'albor-client-starter' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":1} -->
		<h1 class="wp-block-heading"><?php esc_html_e( 'Quiet luxury, made by hand', 'albor-client-starter' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"contrast-2"} -->
		<p class="has-contrast-2-color has-text-color"><?php esc_html_e( 'This hero is a client-specific pattern from the child theme. ALBOR Base is untouched.', 'albor-client-starter' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Discover the collection', 'albor-client-starter' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:column -->
	<!-- wp:column {"verticalAlignment":"stretch","style":{"dimensions":{"minHeight":"60vh"}},"backgroundColor":"base-2"} -->
	<div class="wp-block-column is-vertically-aligned-stretch has-base-2-background-color has-background" style="min-height:60vh"></div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
