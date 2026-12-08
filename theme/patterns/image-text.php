<?php
/**
 * Title: Image with text
 * Slug: albor/image-text
 * Categories: media, text
 * Keywords: media, image, text, story
 * Description: An image beside a heading, text and a call to action. Add your own image and switch the image side from the toolbar.
 *
 * @package Albor
 */

?>
<!-- wp:media-text {"align":"wide","mediaPosition":"left","mediaWidth":50,"verticalAlignment":"center","backgroundColor":"base-2"} -->
<div class="wp-block-media-text alignwide is-stacked-on-mobile is-vertically-aligned-center has-base-2-background-color has-background"><figure class="wp-block-media-text__media"></figure><div class="wp-block-media-text__content">
	<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Our story', 'albor' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"contrast-2"} -->
		<p class="has-contrast-2-color has-text-color"><?php esc_html_e( 'Pair an image with a short story about your products, your process or the people behind them.', 'albor' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Learn more', 'albor' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:media-text -->
