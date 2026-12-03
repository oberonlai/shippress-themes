<?php
/**
 * Title: Template: tpl-single
 * Slug: kikitori-cohort/tpl-single
 * Categories: kikitori-cohort
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Single post: category, title, date, framed photo, text column and related rows.
 */
?>
<!-- wp:group {"tagName":"main","className":"kc-main","layout":{"type":"default"}} -->
<main class="wp-block-group kc-main"><!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide"><!-- wp:post-terms {"term":"category","className":"kc-eyebrow"} /-->

<!-- wp:post-title {"level":1,"className":"kc-h1 kc-h1--page"} /-->

<!-- wp:post-date {"className":"kc-pdate"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-prose","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-prose"><!-- wp:group {"className":"kc-narrow","layout":{"type":"default"}} -->
<div class="wp-block-group kc-narrow"><!-- wp:post-featured-image {"aspectRatio":"3/2","className":"kc-post__img"} /-->

<!-- wp:post-content {"layout":{"type":"default"}} /-->

<!-- wp:post-terms {"term":"post_tag","className":"kc-tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
