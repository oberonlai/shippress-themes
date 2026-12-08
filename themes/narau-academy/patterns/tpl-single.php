<?php
/**
 * Title: Template: single note
 * Slug: narau-academy/tpl-single
 * Categories: narau-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: A single note: title, date, category and the content.
 */
?>
<!-- wp:group {"className":"na-phead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull na-phead"><!-- wp:group {"className":"na-in","layout":{"type":"default"}} -->
<div class="wp-block-group na-in"><!-- wp:post-terms {"term":"category","className":"na-chip-pill"} /--><!-- wp:post-title {"level":1,"className":"na-h1 na-h1--inner"} /--><!-- wp:post-date {"format":"j F Y","className":"na-lede"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"na-sec na-article","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull na-sec na-article"><!-- wp:group {"className":"na-in na-in--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group na-in na-in--narrow"><!-- wp:post-featured-image {"className":"na-article__img"} /--><!-- wp:post-content {"layout":{"type":"constrained"}} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
