<?php
/**
 * Title: Template: single post
 * Slug: koeage-academy/tpl-single
 * Categories: koeage-academy
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Pale panel with the post title and date, a featured image with a diagonal cut on its left edge, and a narrow text column.
 */
?>
<!-- wp:group {"tagName":"main","className":"ka-main","layout":{"type":"default"}} -->
<main class="wp-block-group ka-main"><!-- wp:group {"tagName":"section","align":"full","className":"ka-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-phead"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:post-title {"level":1,"className":"ka-h1"} /-->

<!-- wp:post-date {"className":"ka-jdate"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-prose","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-prose"><!-- wp:group {"className":"ka-wrap ka-prose__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-prose__in"><!-- wp:post-featured-image {"aspectRatio":"3/2","className":"ka-post__img"} /-->

<!-- wp:post-content {"layout":{"type":"default"}} /-->

<!-- wp:post-terms {"term":"post_tag","className":"ka-tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
