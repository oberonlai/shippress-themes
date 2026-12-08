<?php
/**
 * Title: Template: notes list
 * Slug: ajiwai-pictures/tpl-home
 * Categories: ajiwai-pictures
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts list used by the posts page, archive, category and tag templates.
 */
?>
<!-- wp:group {"className":"aj-phead aj-phead--compact","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull aj-phead aj-phead--compact"><!-- wp:group {"className":"aj-strip","layout":{"type":"default"}} -->
<div class="wp-block-group aj-strip"><!-- wp:paragraph {"className":"aj-strip__x"} -->
<p class="aj-strip__x">&nbsp;</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group aj-phead__text"><!-- wp:paragraph {"className":"aj-label"} -->
<p class="aj-label">Notes</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"aj-h1 aj-h1--inner"} -->
<h1 class="wp-block-heading aj-h1 aj-h1--inner">Notes from the pass</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"aj-lede"} -->
<p class="aj-lede">Notes from the pass are short records from kitchen days and from the print room. The list is filed by date, then by category, then by title.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"aj-journal","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group aj-journal"><!-- wp:group {"className":"aj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group aj-wrap"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"aj-list"} -->
<div class="wp-block-query aj-list"><!-- wp:post-template -->
<!-- wp:group {"className":"aj-row aj-row--note","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--note"><!-- wp:post-date {"format":"d.m","className":"aj-row__n"} /--><!-- wp:post-terms {"term":"category","className":"aj-row__lab"} /--><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:post-title {"isLink":true,"level":2,"className":"aj-row__title"} /--><!-- wp:post-excerpt {"excerptLength":22,"className":"aj-row__note"} /--></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"aj-row__val"} -->
<p class="aj-row__val">Read →</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
