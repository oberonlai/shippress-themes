<?php
/**
 * Title: Template: single
 * Slug: ajiwai-pictures/tpl-single
 * Categories: ajiwai-pictures
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single post.
 */
?>
<!-- wp:group {"className":"aj-phead aj-phead--post","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull aj-phead aj-phead--post"><!-- wp:group {"className":"aj-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group aj-phead__text"><!-- wp:post-terms {"term":"category","className":"aj-label"} /--><!-- wp:post-title {"level":1,"className":"aj-h1 aj-h1--inner"} /--><!-- wp:post-date {"format":"<?php echo esc_attr( ajiwai_pictures_t( 'date_fmt' ) ); ?>","className":"aj-cap"} /--></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-rebate aj-rebate--single","layout":{"type":"default"}} -->
<div class="wp-block-group aj-rebate aj-rebate--single"><!-- wp:post-featured-image {"aspectRatio":"4/5","className":"aj-single__img"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"aj-page aj-article","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group aj-page aj-article"><!-- wp:post-content {"className":"aj-post__body","layout":{"type":"default"}} /--><!-- wp:post-terms {"term":"post_tag","className":"aj-tags"} /--></section>
<!-- /wp:group -->
