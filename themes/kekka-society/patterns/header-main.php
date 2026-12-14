<?php
/**
 * Title: Header: split menu, wordmark and utility cells
 * Slug: kekka-society/header-main
 * Categories: kekka-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: White 72px bar: three links, the wordmark with a mini seal at the centre, two links, then flush navy Member sign-in over coral Apply to join cells. One menu; overlay below 1100px.
 */
?>
<!-- wp:group {"anchor":"top","align":"full","className":"kk-header","layout":{"type":"default"}} -->
<div id="top" class="wp-block-group alignfull kk-header"><!-- wp:group {"className":"kk-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-header__in"><!-- wp:group {"className":"kk-brand","layout":{"type":"default"}} -->
<div class="wp-block-group kk-brand"><!-- wp:html -->
<svg class="kk-mini" viewBox="0 0 28 28" aria-hidden="true" focusable="false"><circle cx="14" cy="14" r="12.5"/><circle cx="14" cy="14" r="8" class="kk-mini__in"/><path d="M9 17 L13 13 L16 15 L20 10"/></svg>
<!-- /wp:html --><!-- wp:site-title {"level":0,"className":"kk-brand__t"} /--></div>
<!-- /wp:group --><!-- wp:navigation {"overlayMenu":"always","className":"kk-nav"} /--><!-- wp:html -->
<span class="kk-lang"><?php echo esc_html( kekka_society_t( 'lang_en' ) ); ?></span><div class="kk-cells"><a class="kk-cell kk-cell--in" href="/contact/#members"><?php echo esc_html( kekka_society_t( 'cell_signin' ) ); ?></a><a class="kk-cell kk-cell--apply" href="/apply/"><?php echo esc_html( kekka_society_t( 'cta_apply' ) ); ?></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
