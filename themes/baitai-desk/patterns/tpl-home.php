<?php
/**
 * Title: Template: journal list
 * Slug: baitai-desk/tpl-home
 * Categories: baitai-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts list used by the posts page, index, search and archive templates.
 */
?>
<!-- wp:group {"className":"bd-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull bd-pagehead"><!-- wp:group {"className":"bd-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-pagehead__text"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro">● Notes</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"bd-h1 bd-h1--inner"} -->
<h1 class="wp-block-heading bd-h1 bd-h1--inner">Case notes from the desk</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-lead"} -->
<p class="bd-lead">Notes is the desk’s writing: case notes from shows on the card, and short rate notes from the Rotterdam office. The index is the posts page. It stays empty until a note is published.</p>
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
<!-- wp:group {"tagName":"section","align":"full","className":"bd-sec bd-sec--pale bd-legal","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull bd-sec bd-sec--pale bd-legal"><!-- wp:group {"className":"bd-sec__in","layout":{"type":"default"}} -->
<div class="wp-block-group bd-sec__in"><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule">What lands here</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">Notes collects writing from the desk, filed under Case notes when the piece is about a show we represent. The four case notes we will publish are Ledger Hours, Fleet Notes, Stack &amp; Margin, and The Freight Desk. Ledger Hours records a mid-roll that moved from €150 to €640. Fleet Notes records a first presenting sponsor. Stack &amp; Margin records quarter packages.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">The Freight Desk records the end of free reads. A note does not introduce a show outside that list under a new name, and it does not add a price that is not on the 2027 card. When the index has no posts yet, the page says so. An empty index is an empty index, not a hidden archive.</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule">How a note is labelled</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">Each note carries a small label for its kind and its date, then a title, then the piece. Case notes are one category. Other desk writing can sit beside them without being a case. The single post shows the full piece. Category and archive views collect one kind of note.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">A tag view collects a narrower slice, still drawn from the same facts: the rate card, the four named stories, the seven people, the Rotterdam address, the hours. We do not label a note as a press mention, an award, or a ranking. The desk was founded in 2019. That year can appear. A label is not a claim that a show grew by a figure we never counted in public.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
