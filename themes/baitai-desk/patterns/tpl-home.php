<?php
/**
 * Title: Template: journal list
 * Slug: baitai-desk/tpl-home
 * Categories: baitai-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts list used by the posts page, archive, category and tag templates.
 */
?>
<!-- wp:group {"className":"bd-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull bd-pagehead"><!-- wp:group {"className":"bd-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-pagehead__text"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro">Notes</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"bd-h1 bd-h1--inner"} -->
<h1 class="wp-block-heading bd-h1 bd-h1--inner">Case notes from the desk</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-lead"} -->
<p class="bd-lead">Rates, reads and notes from the sponsorship desk, newest first.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"bd-journal","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group bd-journal"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"bd-rows"} -->
<div class="wp-block-query bd-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"bd-row","layout":{"type":"default"}} -->
<div class="wp-block-group bd-row"><!-- wp:post-date {"format":"j F Y","className":"bd-row__date"} /-->
<!-- wp:post-terms {"term":"category","className":"bd-row__cat"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"bd-row__title"} /-->
<!-- wp:post-excerpt {"excerptLength":24,"className":"bd-row__ex"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
