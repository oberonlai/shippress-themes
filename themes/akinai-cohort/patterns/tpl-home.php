<?php
/**
 * Title: Template: journal list
 * Slug: akinai-cohort/tpl-home
 * Categories: akinai-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts list used by the posts page, archive, category and tag templates.
 */
?>
<!-- wp:group {"className":"ak-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull ak-pagehead"><!-- wp:group {"className":"ak-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group ak-pagehead__text"><!-- wp:paragraph {"className":"ak-label"} -->
<p class="ak-label">Journal</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ak-h1 ak-h1--inner"} -->
<h1 class="wp-block-heading ak-h1 ak-h1--inner">Notes from the Rail Room</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ak-lead"} -->
<p class="ak-lead">Dates, line reads and notes from the order desk, newest first.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ak-journal","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group ak-journal"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ak-rows"} -->
<div class="wp-block-query ak-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"ak-row","layout":{"type":"default"}} -->
<div class="wp-block-group ak-row"><!-- wp:post-date {"format":"j F Y","className":"ak-row__date"} /-->
<!-- wp:post-terms {"term":"category","className":"ak-row__cat"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"ak-row__title"} /-->
<!-- wp:post-excerpt {"excerptLength":24,"className":"ak-row__ex"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
