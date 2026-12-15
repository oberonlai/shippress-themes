<?php
/**
 * Title: Template: single post
 * Slug: saiyo-partners/tpl-single
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Post head with the next bar, featured image left, text right.
 */
?>
<!-- wp:group {"className":"sy-phead sy-phead--post","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-phead sy-phead--post"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:post-terms {"term":"category","className":"sy-label"} /-->
<!-- wp:post-title {"level":1,"className":"sy-h1 sy-h1--page"} /-->
<!-- wp:post-date {"format":"j F Y","className":"sy-lead"} /--></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-nbar","layout":{"type":"default"}} -->
<div class="wp-block-group sy-nbar"><!-- wp:paragraph {"className":"sy-chip sy-chip--line"} -->
<p class="sy-chip sy-chip--line"><?php echo esc_html( saiyo_partners_t( 'nx_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-nbar__t"} -->
<p class="sy-nbar__t"><a href="/journal/"><?php echo esc_html( saiyo_partners_t( 'nx_article' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-bar__go"} -->
<p class="sy-bar__go"><a class="sy-disc" href="/journal/" aria-label="<?php echo saiyo_partners_a( 'nx_go' ); ?>">→</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-article","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-article"><!-- wp:group {"className":"sy-in sy-article__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-article__in"><!-- wp:group {"className":"sy-article__fig","layout":{"type":"default"}} -->
<div class="wp-block-group sy-article__fig"><!-- wp:group {"className":"sy-article__disc","layout":{"type":"default"}} -->
<div class="wp-block-group sy-article__disc"></div>
<!-- /wp:group --><!-- wp:post-featured-image {"aspectRatio":"4/5","className":"sy-frame"} /--></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-article__txt","layout":{"type":"default"}} -->
<div class="wp-block-group sy-article__txt"><!-- wp:post-content {"layout":{"type":"default"}} /--><!-- wp:paragraph {"className":"sy-link"} -->
<p class="sy-link"><a href="/journal/"><?php echo esc_html( saiyo_partners_t( 'post_back' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
