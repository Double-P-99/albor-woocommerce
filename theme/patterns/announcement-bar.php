<?php
/**
 * Title: Announcement bar
 * Slug: albor/announcement-bar
 * Categories: header, banner
 * Keywords: announcement, promotion, notice
 * Description: Full-width strip for a short store message. Delete it from the header in the Site Editor if you do not need it.
 *
 * @package Albor
 */

?>
<!-- wp:group {"align":"full","className":"albor-announcement","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"backgroundColor":"contrast","textColor":"base","fontSize":"x-small","layout":{"type":"constrained","contentSize":"1440px"}} -->
<div class="wp-block-group alignfull albor-announcement has-base-color has-contrast-background-color has-text-color has-background has-x-small-font-size" style="padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)">
	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center"><?php esc_html_e( 'New arrivals are in.', 'albor' ); ?> <a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Shop now', 'albor' ); ?></a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
