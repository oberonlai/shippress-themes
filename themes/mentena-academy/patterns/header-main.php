<?php
/**
 * Title: Header: centred masthead
 * Slug: mentena-academy/header-main
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Sticky 68px white masthead: three links, wordmark, three links in one menu; Contact link and a green Enrol pill at right.
 */
?>
<!-- wp:group {"className":"ma-top","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ma-top"><!-- wp:group {"className":"ma-top__in","layout":{"type":"default"}} -->
<div class="wp-block-group ma-top__in"><!-- wp:paragraph {"className":"ma-wm ma-wm--m"} -->
<p class="ma-wm ma-wm--m"><a href="/"><?php echo esc_html( mentena_academy_t( 'wm' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:navigation {"overlayMenu":"mobile","hasIcon":false,"className":"ma-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:group {"className":"ma-top__cta","layout":{"type":"default"}} -->
<div class="wp-block-group ma-top__cta"><!-- wp:paragraph {"className":"ma-top__contact"} -->
<p class="ma-top__contact"><a href="/contact/"><?php echo esc_html( mentena_academy_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ma-btns"} -->
<div class="wp-block-buttons ma-btns"><!-- wp:button {"className":"ma-pill ma-pill--green ma-pill--sm"} -->
<div class="wp-block-button ma-pill ma-pill--green ma-pill--sm"><a class="wp-block-button__link wp-element-button" href="/enrol/"><?php echo esc_html( mentena_academy_t( 'nav_enrol' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
