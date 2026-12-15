<?php
/**
 * Title: Header: split nav
 * Slug: mihari-photograph/header-main
 * Categories: mihari-photograph
 * Inserter: no
 * Viewport Width: 1440
 * Description: Paper 64px bar with a 1px hairline foot: the menu left, the caps wordmark centred, one Enquire link right; overlay menu on small screens.
 */
?>
<!-- wp:group {"align":"full","className":"mp-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mp-header"><!-- wp:group {"className":"mp-in mp-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-header__in"><!-- wp:navigation {"overlayMenu":"mobile","className":"mp-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:group {"className":"mp-brand","layout":{"type":"default"}} -->
<div class="wp-block-group mp-brand"><!-- wp:site-title {"level":0,"className":"mp-brand__t"} /--></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-header__r","layout":{"type":"default"}} -->
<div class="wp-block-group mp-header__r"><!-- wp:paragraph {"className":"mp-enq"} -->
<p class="mp-enq"><a href="/contact/"><?php echo esc_html( mihari_photograph_t( 'cta_enquire' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
