<?php
/**
 * Title: Template: journal list
 * Slug: henshu-studio/tpl-home
 * Categories: henshu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts list used by the posts page, archive, category and tag templates.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-pagehead ","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-pagehead "><!-- wp:group {"className":"hs-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pagehead__in"><!-- wp:paragraph {"className":"hs-eyebrow hs-eyebrow--light"} -->
<p class="hs-eyebrow hs-eyebrow--light">Journal</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"hs-pagehead__h1"} -->
<h1 class="wp-block-heading hs-pagehead__h1">Notes from the studio</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-lede"} -->
<p class="hs-lede">Dated notes on process, titles and the press.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"hs-journal","layout":{"type":"default"}} -->
<section class="wp-block-group hs-journal"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"hs-rows"} -->
<div class="wp-block-query hs-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"hs-row","layout":{"type":"default"}} -->
<div class="wp-block-group hs-row"><!-- wp:post-date {"format":"j F Y","className":"hs-row__date"} /-->
<!-- wp:post-terms {"term":"category","className":"hs-row__cat"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"hs-row__title"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
</section>
<!-- /wp:group -->
