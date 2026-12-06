<?php
/**
 * Title: Header: wordmark, menu and reserve link
 * Slug: enshu-academy/header-main
 * Categories: enshu-academy
 * Keywords: incident response, tabletop, fintech, course
 * Viewport Width: 1440
 * Inserter: no
 * Description: One top bar: two-weight wordmark, the single menu and a right cell with the reserve link.
 */
?>
<!-- wp:group {"align":"full","className":"ea-header__bar","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ea-header__bar"><!-- wp:paragraph {"className":"ea-wordmark"} -->
<p class="ea-wordmark"><a href="<?php echo enshu_academy_url( '/' ); ?>"><span class="ea-wm1">Enshu</span> <span class="ea-wm2">Academy</span></a></p>
<!-- /wp:paragraph -->

<!-- wp:navigation {"overlayMenu":"mobile","className":"ea-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /-->

<!-- wp:group {"className":"ea-header__cell","layout":{"type":"default"}} -->
<div class="wp-block-group ea-header__cell"><!-- wp:paragraph {"className":"ea-header__cta"} -->
<p class="ea-header__cta"><a href="<?php echo enshu_academy_url( '/reserve/' ); ?>"><?php echo esc_html( enshu_academy_t( 'hdr_reserve' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
