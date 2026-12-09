<?php
/**
 * Title: Template: notes listing
 * Slug: mondou-academy/tpl-archive
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Violet field head and ruled rows of posts.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mo-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-pagehead"><!-- wp:group {"className":"mo-in mo-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-pagehead__in"><!-- wp:paragraph {"className":"mo-eyebrow"} -->
<p class="mo-eyebrow"><?php echo esc_html( mondou_academy_t( 'ph_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"x-large","className":"mo-btitle mo-btitle--page"} -->
<h1 class="wp-block-heading mo-btitle mo-btitle--page has-x-large-font-size"><?php echo esc_html( mondou_academy_t( 'news_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-bstrap"} -->
<p class="mo-bstrap"><?php echo esc_html( mondou_academy_t( 'news_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"mo-sec mo-sec--light mo-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-sec mo-sec--light mo-listing"><!-- wp:group {"className":"mo-in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"mo-qrows"} -->
<div class="wp-block-query mo-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"mo-row","layout":{"type":"default"}} -->
<div class="wp-block-group mo-row"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"mo-row__img"} /--><!-- wp:group {"className":"mo-row__txt","layout":{"type":"default"}} -->
<div class="wp-block-group mo-row__txt"><!-- wp:post-date {"format":"j M Y","className":"mo-cap mo-row__date"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"mo-row__t"} /-->
<!-- wp:post-excerpt {"excerptLength":26,"className":"mo-row__x"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( mondou_academy_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
