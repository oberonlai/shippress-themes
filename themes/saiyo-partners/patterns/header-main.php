<?php
/**
 * Title: Header: split nav, wordmark centred, vermilion pill
 * Slug: saiyo-partners/header-main
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: 80px header with a hairline: three links, the wordmark, three links and a solid vermilion pill.
 */
?>
<!-- wp:group {"align":"full","className":"sy-head","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sy-head"><!-- wp:group {"className":"sy-head__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-head__in"><!-- wp:group {"className":"sy-head__mid","layout":{"type":"default"}} -->
<div class="wp-block-group sy-head__mid"><!-- wp:paragraph {"className":"sy-head__mark"} -->
<p class="sy-head__mark"><a href="/"><?php echo esc_html( saiyo_partners_t( 'wm' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:navigation {"overlayMenu":"mobile","hasIcon":true,"className":"sy-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /--></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"sy-pill"} -->
<p class="sy-pill"><a href="/contact/"><?php echo esc_html( saiyo_partners_t( 'cta_t' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
