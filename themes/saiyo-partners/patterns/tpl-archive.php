<?php
/**
 * Title: Template: journal listing
 * Slug: saiyo-partners/tpl-archive
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Post card grid.
 */
?>
<!-- wp:group {"className":"sy-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-phead"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:paragraph {"className":"sy-label"} -->
<p class="sy-label"><?php echo esc_html( saiyo_partners_t( 'ta_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sy-h1 sy-h1--page"} -->
<h1 class="wp-block-heading sy-h1 sy-h1--page"><?php echo esc_html( saiyo_partners_t( 'ta_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-lead"} -->
<p class="sy-lead"><?php echo esc_html( saiyo_partners_t( 'ta_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-nbar","layout":{"type":"default"}} -->
<div class="wp-block-group sy-nbar"><!-- wp:paragraph {"className":"sy-chip sy-chip--line"} -->
<p class="sy-chip sy-chip--line"><?php echo esc_html( saiyo_partners_t( 'nx_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-nbar__t"} -->
<p class="sy-nbar__t"><a href="/newsletter/"><?php echo esc_html( saiyo_partners_t( 'nx_journal' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-bar__go"} -->
<p class="sy-bar__go"><a class="sy-disc" href="/newsletter/" aria-label="<?php echo saiyo_partners_a( 'nx_go' ); ?>">→</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-listing","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-listing"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"sy-q"} -->
<div class="wp-block-query sy-q"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"sy-post","layout":{"type":"default"}} -->
<div class="wp-block-group sy-post"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/5","className":"sy-post__img"} /-->
<!-- wp:post-date {"format":"j M Y","className":"sy-post__meta"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"sy-h4"} /-->
<!-- wp:post-excerpt {"excerptLength":24,"className":"sy-post__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
