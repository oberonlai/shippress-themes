<?php
/**
 * Title: Header: centred wordmark, centred nav, ink bar
 * Slug: kessan-editor/header-main
 * Categories: kessan-editor
 * Inserter: no
 * Viewport Width: 1440
 * Description: White header with a centred wordmark and a centred menu, then a slim grey bar carrying the booking line.
 */
?>
<!-- wp:group {"align":"full","className":"ke-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ke-header"><!-- wp:group {"className":"ke-in ke-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group ke-in ke-header__in"><!-- wp:group {"className":"ke-brand","layout":{"type":"default"}} -->
<div class="wp-block-group ke-brand"><!-- wp:html -->
<svg class="ke-brand__pencil" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M4 20l1-4L16 5l3 3L8 19z M14 7l3 3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
<!-- /wp:html --><!-- wp:site-title {"level":0,"className":"ke-brand__t"} /--></div>
<!-- /wp:group --><!-- wp:html -->
<span class="ke-lang" aria-label="Language">EN</span>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","className":"ke-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /--></div>
<!-- /wp:group --><!-- wp:group {"align":"full","className":"ke-bar","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ke-bar"><!-- wp:group {"className":"ke-in ke-bar__in","layout":{"type":"default"}} -->
<div class="wp-block-group ke-in ke-bar__in"><!-- wp:paragraph {"className":"ke-bar__l"} -->
<p class="ke-bar__l"><?php echo esc_html( kessan_editor_t( 'bar_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ke-bar__r"} -->
<p class="ke-bar__r"><a href="/booking/#calendar"><?php echo esc_html( kessan_editor_t( 'bar_r' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
