<?php
/**
 * Title: Template: search
 * Slug: tsuzuri-partners/tpl-search
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Search results.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tp-ph tp-ph--solo tp-ph--plain","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tp-ph tp-ph--solo tp-ph--plain"><!-- wp:group {"className":"tp-in tp-phead tp-ph__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tp-in tp-phead tp-ph__grid"><!-- wp:group {"className":"tp-ph__l","layout":{"type":"default"}} -->
<div class="wp-block-group tp-ph__l"><!-- wp:group {"className":"tp-memo tp-phead__memo","layout":{"type":"default"}} -->
<div class="wp-block-group tp-memo tp-phead__memo"><!-- wp:paragraph {"className":"tp-eyebrow"} -->
<p class="tp-eyebrow"><?php echo esc_html( tp_t( 'search_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"tp-h1"} -->
<h1 class="wp-block-heading tp-h1 has-xx-large-font-size"><?php echo esc_html( tp_t( 'search_h1' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","className":"tp-in tp-listing","layout":{"type":"default"}} -->
<section class="wp-block-group tp-in tp-listing"><!-- wp:search {"label":"Search","buttonText":"Search"} /--><!-- wp:query {"queryId":3,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","inherit":true},"className":"tp-list-grid"} -->
<div class="wp-block-query tp-list-grid"><!-- wp:post-template -->
<!-- wp:group {"className":"tp-list-card","layout":{"type":"default"}} -->
<div class="wp-block-group tp-list-card"><!-- wp:post-title {"isLink":true,"level":2} /--><!-- wp:post-excerpt /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --><!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( tp_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
