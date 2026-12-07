<?php
/**
 * Title: Template: category archive
 * Slug: baitai-desk/tpl-category
 * Categories: baitai-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Category archive: heading, the posts and a short note on how it is used.
 */
?>
<!-- wp:group {"className":"bd-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull bd-pagehead"><!-- wp:group {"className":"bd-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-pagehead__text"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro">● Category</p>
<!-- /wp:paragraph --><!-- wp:query-title {"type":"archive","showPrefix":false,"level":1,"className":"bd-h1 bd-h1--inner"} /-->
<!-- wp:paragraph {"className":"bd-lead"} -->
<p class="bd-lead">A category gathers one kind of note. Case notes is the category for the four show stories. Other categories, when they exist, stay inside the same desk facts.</p>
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
<h2 class="wp-block-heading bd-h2 bd-rule">Case notes</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">The category named Case notes holds four pieces: Ledger Hours, Fleet Notes, Stack &amp; Margin, and The Freight Desk. Read them as records. Ledger Hours is the mid-roll that moved from €150 to the card rate of €640 for 60 seconds. Fleet Notes is the first time that show booked a presenting sponsor, the €1,450 episode slot.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">Stack &amp; Margin is the quarter package, four episodes of the 60-second mid-roll at €2,300. The Freight Desk is the removal of free reads, so that only priced slots remain. The category page lists those notes with a kind-and-date label. It does not rank them, and it does not add a fifth story under a show name that is not on the desk.</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule">What a category will not claim</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">No category on this site is a press room, an award list, or a results page. We do not file a listener total for a single show beyond the rule that every show here has at least 3,000 verified listeners per episode. We do not file a booking rate, a renewal rate, or a growth figure. Twelve shows are on the desk.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">Eight are named in public: the five in the hero row and Shift Report, Unit Economics Weekly, and The Freight Desk. A category description may use those names and the 2027 prices, the 18% commission, the four-slot cap, and the 7-day report. If a label seems to point at a result, it does not. The fit check is still required, and it is still 30 minutes in week 0.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
