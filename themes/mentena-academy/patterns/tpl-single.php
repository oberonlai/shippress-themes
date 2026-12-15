<?php
/**
 * Title: Template: journal entry
 * Slug: mentena-academy/tpl-single
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Entry header (category, title, date) and a 576px column.
 */
?>
<!-- wp:group {"tagName":"section","className":"ma-phead","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-phead"><!-- wp:group {"className":"ma-in","layout":{"type":"default"}} -->
<div class="wp-block-group ma-in"><!-- wp:post-terms {"term":"category","className":"ma-single__cat"} /-->
<!-- wp:post-title {"level":1,"fontSize":"xx-large","className":"ma-h1 ma-h1--page"} /-->
<!-- wp:post-date {"format":"j F Y","className":"ma-jrow__d"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","className":"ma-sec ma-sec--single","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-sec ma-sec--single"><!-- wp:group {"className":"ma-col","layout":{"type":"default"}} -->
<div class="wp-block-group ma-col"><!-- wp:post-featured-image {"aspectRatio":"16/9","className":"ma-single__img"} /-->
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","prefix":"Tags: ","className":"ma-single__tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
