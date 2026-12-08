<?php
/**
 * Title: Template: single
 * Slug: yobikomi-partners/tpl-single
 * Categories: yobikomi-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single post.
 */
?>
<!-- wp:group {"className":"yp-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull yp-pagehead"><!-- wp:group {"className":"yp-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group yp-pagehead__text"><!-- wp:post-terms {"term":"category","className":"yp-micro yp-micro--ink"} /-->
<!-- wp:post-title {"level":1,"className":"yp-h1"} /-->
<!-- wp:post-date {"format":"<?php echo esc_attr( yobikomi_partners_t( 'date_fmt' ) ); ?>","className":"yp-lead"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"yp-page yp-article","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group yp-page yp-article"><!-- wp:post-featured-image {"aspectRatio":"3/2","className":"yp-article__img"} /-->
<!-- wp:post-content {"className":"yp-post__body","layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"yp-tags"} /--></section>
<!-- /wp:group -->
