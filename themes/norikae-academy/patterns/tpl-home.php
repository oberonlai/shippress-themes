<?php
/**
 * Title: Template: journal list
 * Slug: norikae-academy/tpl-home
 * Categories: norikae-academy
 * Viewport Width: 1440
 * Inserter: no
 * Description: Posts list used by the posts page, archive, category and tag templates.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"na-sec na-sec--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull na-sec na-sec--head"><!-- wp:group {"className":"na-in","layout":{"type":"default"}} -->
<div class="wp-block-group na-in"><!-- wp:paragraph {"className":"na-pill"} -->
<p class="na-pill">Journal</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"na-h2"} -->
<h1 class="wp-block-heading na-h2">Notes from the academy</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"na-body"} -->
<p class="na-body">Dated notes on cohorts, handovers and renewals.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"na-sec na-sec--journal","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull na-sec na-sec--journal"><!-- wp:group {"className":"na-in","layout":{"type":"default"}} -->
<div class="wp-block-group na-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"na-rows"} -->
<div class="wp-block-query na-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"na-row","layout":{"type":"default"}} -->
<div class="wp-block-group na-row"><!-- wp:post-date {"format":"j F Y","className":"na-row__date"} /-->
<!-- wp:post-terms {"term":"category","className":"na-row__cat"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"na-row__title"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
