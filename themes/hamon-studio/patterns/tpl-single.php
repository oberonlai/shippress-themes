<?php
/**
 * Title: Single post
 * Slug: hamon-studio/tpl-single
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Inserter: no
 * Description: Post title, a framed featured image, the text in a 680 column and the booking bar.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-pagehead hm-post__head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-pagehead hm-post__head"><!-- wp:group {"className":"hm-wrap hm-wrap--prose","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--prose"><!-- wp:post-terms {"term":"category","className":"hm-eyebrow hm-eyebrow--dark"} /-->

<!-- wp:post-title {"level":1,"className":"hm-pagetitle"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-prose hm-post__body","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-prose hm-post__body"><!-- wp:group {"className":"hm-wrap hm-wrap--prose","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--prose"><!-- wp:group {"className":"hm-frame hm-frame--post","layout":{"type":"default"}} -->
<div class="wp-block-group hm-frame hm-frame--post"><!-- wp:group {"className":"hm-frame__rebate","layout":{"type":"default"}} -->
<div class="wp-block-group hm-frame__rebate"><!-- wp:post-terms {"term":"category","className":"hm-frame__no"} /-->

<!-- wp:post-date {"className":"hm-frame__sub"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"3/2","className":"hm-frame__img hm-grain"} /--></div>
<!-- /wp:group -->

<!-- wp:post-content {"layout":{"type":"default"}} /-->

<!-- wp:post-terms {"term":"post_tag","separator":" · ","className":"hm-post__tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"hamon-studio/booking-bar"} /-->
