<?php
/**
 * Title: Template: tag archive
 * Slug: baitai-desk/tpl-tag
 * Categories: baitai-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Tag archive: heading, the posts and a short note on how it is used.
 */
?>
<!-- wp:group {"className":"bd-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull bd-pagehead"><!-- wp:group {"className":"bd-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-pagehead__text"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro">● Tag</p>
<!-- /wp:paragraph --><!-- wp:query-title {"type":"archive","showPrefix":false,"level":1,"className":"bd-h1 bd-h1--inner"} /-->
<!-- wp:paragraph {"className":"bd-lead"} -->
<p class="bd-lead">A tag is a narrow slice of notes that share one subject, such as a slot type or a show. The slice cannot introduce facts the desk has not published.</p>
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
<h2 class="wp-block-heading bd-h2 bd-rule">Tags we will use</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">Tags point at things that already have names. A tag may be a show: Ledger Hours, Fleet Notes, Stack &amp; Margin, The Procurement Room, Quiet Compliance, Shift Report, Unit Economics Weekly, or The Freight Desk. A tag may be a slot: pre-roll, mid-roll, host-read, post-roll, presenting sponsor, or quarter package. A tag may be a desk subject: fit check, sample kit, rate card, reporting. Each of those has a fixed meaning. Pre-roll is 15 seconds and €280.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">The 60-second mid-roll is €640. The host-read is 90 seconds and €820. Post-roll is 30 seconds and €190. Presenting is €1,450. The quarter package is €2,300 for four episodes. A tag page shows the notes that carry that label, with the same kind-and-date line used on the notes index.</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule">Tags we will not use</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">We do not tag a note with an award, a publication, or a partner brand. We do not tag a city other than Rotterdam, or an address other than Wijnhaven 88, 3011 WS Rotterdam. We do not tag a price that is not on the 2027 card, including the old Ledger Hours figure of €150, except inside the case note that exists to record that change. People tags, if used, are only the seven who work here: Mara Lindqvist, Tobias Achterberg, Ines Duarte, Kenji Oduya, Leila Haddad, Samuel Brandt, and Aiyana Moreau.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">Their roles stay attached to their names. A tag is a way to find a paragraph you have already been shown. It is not a new claim. For the card itself, request the sample kit or join Rate Notes.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
