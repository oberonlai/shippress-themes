<?php
/**
 * Title: Header: white top row and cobalt anchor menu bar
 * Slug: kaitsugi-academy/header-main
 * Categories: kaitsugi-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Sticky header: 56px white top row with mark, wordmark, next table and one booking button; 44px #0C419A menu bar with anchor links and carets.
 */
?>
<!-- wp:group {"align":"full","className":"ka-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ka-header"><!-- wp:group {"className":"ka-in ka-header__top","layout":{"type":"default"}} -->
<div class="wp-block-group ka-in ka-header__top"><!-- wp:group {"className":"ka-brand","layout":{"type":"default"}} -->
<div class="wp-block-group ka-brand"><!-- wp:group {"className":"ka-mark","layout":{"type":"default"}} -->
<div class="wp-block-group ka-mark"></div>
<!-- /wp:group -->
<!-- wp:site-title {"level":0,"className":"ka-brand__t"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ka-header__r","layout":{"type":"default"}} -->
<div class="wp-block-group ka-header__r"><!-- wp:paragraph {"className":"ka-header__next"} -->
<p class="ka-header__next"><?php echo esc_html( kaitsugi_academy_t( 'hdr_next' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"ka-btns"} -->
<div class="wp-block-buttons ka-btns"><!-- wp:button {"className":"ka-btn ka-btn--cobalt ka-header__cta"} -->
<div class="wp-block-button ka-btn ka-btn--cobalt ka-header__cta"><a class="wp-block-button__link wp-element-button" href="/#book"><?php echo esc_html( kaitsugi_academy_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ka-menubar","layout":{"type":"default"}} -->
<div class="wp-block-group ka-menubar"><!-- wp:group {"className":"ka-in ka-menubar__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-in ka-menubar__in"><!-- wp:navigation {"overlayMenu":"never","className":"ka-nav","layout":{"type":"flex","orientation":"horizontal"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
