<?php
/**
 * Title: Template: archive
 * Slug: tenji-studio/tpl-archive
 * Categories: tenji-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Archive, category, tag and search listing.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tj-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-pagehead"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:html -->
<span class="tj-dim tj-dim--full" aria-hidden="true"><i>1240</i></span>
<!-- /wp:html --><!-- wp:paragraph {"className":"tj-micro"} -->
<p class="tj-micro">Archive</p>
<!-- /wp:paragraph --><!-- wp:query-title {"type":"archive","showPrefix":false,"level":1,"className":"tj-bar-h tj-bar-h--page"} /--><!-- wp:paragraph {"className":"tj-lead tj-lead--page"} -->
<p class="tj-lead tj-lead--page">Posts filed under this heading.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"tj-sec tj-sec--night tj-listing","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull tj-sec tj-sec--night tj-listing"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"tj-rows"} -->
<div class="wp-block-query tj-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"tj-row","layout":{"type":"default"}} -->
<div class="wp-block-group tj-row"><!-- wp:post-date {"format":"j F Y","className":"tj-row__date"} /-->
<!-- wp:post-terms {"term":"category","className":"tj-row__cat"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"tj-row__title"} /-->
<!-- wp:post-excerpt {"excerptLength":26,"className":"tj-row__ex"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --><!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body">Nothing here yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
