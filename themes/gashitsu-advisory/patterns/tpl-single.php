<?php
/**
 * Title: Template: single post
 * Slug: gashitsu-advisory/tpl-single
 * Categories: gashitsu-advisory
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single post with a framed featured image and a narrow reading column.
 */
?>
<!-- wp:group {"tagName":"main","className":"gs-main gs-single","layout":{"type":"default"}} -->
<main class="wp-block-group gs-main gs-single"><!-- wp:group {"className":"gs-single__head","layout":{"type":"default"}} -->
<div class="wp-block-group gs-single__head"><!-- wp:post-terms {"term":"category","className":"gs-chip"} /-->
<!-- wp:post-title {"level":1,"className":"gs-single__h"} /-->
<!-- wp:post-date {"className":"gs-single__d"} /--></div>
<!-- /wp:group -->
<!-- wp:post-featured-image {"className":"gs-single__img"} /-->
<!-- wp:group {"className":"gs-single__body","layout":{"type":"default"}} -->
<div class="wp-block-group gs-single__body"><!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"gs-tags-list"} /--></div>
<!-- /wp:group --></main>
<!-- /wp:group -->
