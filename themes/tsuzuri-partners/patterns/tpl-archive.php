<?php
/**
 * Title: Template: notes list
 * Slug: tsuzuri-partners/tpl-archive
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts page, category and tag archive as outline frames with raised thumbnails.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tp-ph tp-ph--solo","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tp-ph tp-ph--solo"><!-- wp:html -->
<span class="tp-ph__slab" aria-hidden="true"></span><p class="tp-ghost tp-ghost--head" aria-hidden="true">notes</p>
<!-- /wp:html --><!-- wp:group {"className":"tp-in tp-phead tp-ph__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tp-in tp-phead tp-ph__grid"><!-- wp:group {"className":"tp-ph__l","layout":{"type":"default"}} -->
<div class="wp-block-group tp-ph__l"><!-- wp:group {"className":"tp-memo tp-phead__memo","layout":{"type":"default"}} -->
<div class="wp-block-group tp-memo tp-phead__memo"><!-- wp:paragraph {"className":"tp-eyebrow"} -->
<p class="tp-eyebrow"><?php echo esc_html( tp_t( 'nav_notes' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"tp-h1"} -->
<h1 class="wp-block-heading tp-h1 has-xx-large-font-size"><?php echo esc_html( tp_t( 'notes_head' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tp-lede tp-ph__lede"} -->
<p class="tp-lede tp-ph__lede"><?php echo esc_html( tp_t( 'notes_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","className":"tp-in tp-listing","layout":{"type":"default"}} -->
<section class="wp-block-group tp-in tp-listing"><!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"tp-list-grid"} -->
<div class="wp-block-query tp-list-grid"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"tp-list-card","layout":{"type":"default"}} -->
<div class="wp-block-group tp-list-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /--><!-- wp:post-date {"format":"Y/m/d"} /--><!-- wp:post-title {"isLink":true,"level":2} /--><!-- wp:read-more {"content":"<?php echo esc_html( tp_t( 'notes_read' ) ); ?>","className":"tp-readmore"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --><!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( tp_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
