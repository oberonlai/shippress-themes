<?php
/**
 * Title: Template: notes list
 * Slug: narau-academy/tpl-home
 * Categories: narau-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts list used by the posts page, archive, category and tag templates.
 */
?>
<!-- wp:group {"className":"na-phead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull na-phead"><!-- wp:group {"className":"na-in","layout":{"type":"default"}} -->
<div class="wp-block-group na-in"><!-- wp:paragraph {"className":"na-eyebrow na-eyebrow--dark"} -->
<p class="na-eyebrow na-eyebrow--dark">Notes</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"na-h1 na-h1--inner"} -->
<h1 class="wp-block-heading na-h1 na-h1--inner">Notes from the studio.</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"na-lede"} -->
<p class="na-lede">Notes is the studio journal. Each piece is dated, filed under the part of the certificate it belongs to, and written from the same six-week practice.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"na-sec na-notes na-notes--list","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull na-sec na-notes na-notes--list"><!-- wp:group {"className":"na-in","layout":{"type":"default"}} -->
<div class="wp-block-group na-in"><!-- wp:query {"queryId":2,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"na-nlist"} -->
<div class="wp-block-query na-nlist"><!-- wp:post-template -->
<!-- wp:group {"className":"na-nrow","layout":{"type":"default"}} -->
<div class="wp-block-group na-nrow"><!-- wp:post-date {"format":"Y.m.d","className":"na-nrow__d"} /--><!-- wp:post-terms {"term":"category","className":"na-nrow__c na-chip-pill"} /--><!-- wp:post-title {"isLink":true,"level":2,"className":"na-nrow__t"} /--><!-- wp:html -->
<svg class="na-chev" width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="10.25" stroke="currentColor" stroke-width="1"/><path d="M7.5 11h7M11.5 7.8 14.7 11l-3.2 3.2" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- /wp:post-template --><!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
