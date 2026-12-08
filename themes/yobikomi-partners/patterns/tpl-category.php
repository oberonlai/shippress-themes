<?php
/**
 * Title: Template: category archive
 * Slug: yobikomi-partners/tpl-category
 * Categories: yobikomi-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Category archive: heading and the posts.
 */
?>
<!-- wp:group {"className":"yp-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull yp-pagehead"><!-- wp:group {"className":"yp-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group yp-pagehead__text"><!-- wp:paragraph {"className":"yp-micro yp-micro--ink"} -->
<p class="yp-micro yp-micro--ink">Category</p>
<!-- /wp:paragraph --><!-- wp:query-title {"type":"archive","showPrefix":false,"level":1,"className":"yp-h1"} /--><!-- wp:paragraph {"className":"yp-lead"} -->
<p class="yp-lead">One part of the show cycle. Each note is written by someone who has worked the floor.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"yp-journal","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group yp-journal"><!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"yp-cards"} -->
<div class="wp-block-query yp-cards"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"yp-note","layout":{"type":"default"}} -->
<div class="wp-block-group yp-note"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"yp-note__img"} /-->
<!-- wp:group {"className":"yp-note__body","layout":{"type":"default"}} -->
<div class="wp-block-group yp-note__body"><!-- wp:group {"className":"yp-note__meta","layout":{"type":"default"}} -->
<div class="wp-block-group yp-note__meta"><!-- wp:post-terms {"term":"category","className":"yp-micro"} /-->
<!-- wp:post-date {"format":"<?php echo esc_attr( yobikomi_partners_t( 'date_fmt' ) ); ?>","className":"yp-micro"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"level":2,"className":"yp-note__title"} /-->
<!-- wp:post-excerpt {"excerptLength":24,"className":"yp-body yp-body--slate"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
