<?php
/**
 * Title: Template: notes list
 * Slug: todoke-workshops/tpl-home
 * Categories: todoke-workshops
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts list used by the posts page, archive, category and tag templates.
 */
?>
<!-- wp:group {"className":"td-phead ","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull td-phead "><!-- wp:group {"className":"td-in","layout":{"type":"default"}} -->
<div class="wp-block-group td-in"><!-- wp:paragraph {"className":"td-eyebrow"} -->
<p class="td-eyebrow">Journal</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"td-phead__row","layout":{"type":"default"}} -->
<div class="wp-block-group td-phead__row"><!-- wp:heading {"level":1,"className":"td-h1 td-h1--inner"} -->
<h1 class="wp-block-heading td-h1 td-h1--inner">Notes from the table.</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"td-lede"} -->
<p class="td-lede">Short records from the workshop room: what we found, what we changed, and the dates of the next cohorts.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"td-sec td-notes td-notes--list","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull td-sec td-notes td-notes--list"><!-- wp:group {"className":"td-in","layout":{"type":"default"}} -->
<div class="wp-block-group td-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"td-nlist"} -->
<div class="wp-block-query td-nlist"><!-- wp:post-template -->
<!-- wp:group {"className":"td-nrow","layout":{"type":"default"}} -->
<div class="wp-block-group td-nrow"><!-- wp:post-date {"format":"Y.m.d","className":"td-nrow__d"} /--><!-- wp:post-title {"isLink":true,"level":2,"className":"td-nrow__t"} /--><!-- wp:post-terms {"term":"category","className":"td-nrow__c"} /--></div>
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
