<?php
/**
 * Title: Template: journal
 * Slug: gashitsu-advisory/tpl-journal
 * Categories: gashitsu-advisory
 * Inserter: no
 * Viewport Width: 1440
 * Description: Journal (posts page): inner head, posts as ruled rows with category chips and a Read pill, then a short note on what the journal holds.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"gs-ph","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gs-ph"><!-- wp:group {"className":"gs-ph__col","layout":{"type":"default"}} -->
<div class="wp-block-group gs-ph__col"><!-- wp:group {"className":"gs-ph__stage","layout":{"type":"default"}} -->
<div class="wp-block-group gs-ph__stage"><!-- wp:group {"className":"gs-ph__frame sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group gs-ph__frame sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo gashitsu_advisory_img( 'img-18.webp' ); ?>" alt="A quiet open-office corner with an armchair, a framed print and a plant"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:heading {"level":1,"className":"gs-ph__h1"} -->
<h1 class="wp-block-heading gs-ph__h1">Journal</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"gs-ph__lede"} -->
<p class="gs-ph__lede">The journal is a short set of notes from the practice: how a label gets written, what a condition report contains, and how a canvas sits with a night shift. Posts are listed by date, with a category and a link to read.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"gs-pinfo","layout":{"type":"default"}} -->
<div class="wp-block-group gs-pinfo"><!-- wp:paragraph {"className":"gs-ib__place"} -->
<p class="gs-ib__place">Gashitsu Advisory</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"gs-chip"} -->
<p class="gs-chip">Journal</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"gs-ph__sum"} -->
<p class="gs-ph__sum">Notes, method, collections</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"gs-pill"} -->
<p class="gs-pill"><a href="/newsletter/">Newsletter <span class="gs-arrow" aria-hidden="true">→</span></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"gs-section gs-list","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gs-section gs-list"><!-- wp:group {"className":"gs-inner","layout":{"type":"default"}} -->
<div class="wp-block-group gs-inner"><!-- wp:group {"className":"gs-bar","layout":{"type":"default"}} -->
<div class="wp-block-group gs-bar"></div>
<!-- /wp:group -->
<!-- wp:query {"queryId":2,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"gs-posts"} -->
<div class="wp-block-query gs-posts"><!-- wp:post-template -->
<!-- wp:group {"className":"gs-post-row","layout":{"type":"default"}} -->
<div class="wp-block-group gs-post-row"><!-- wp:post-date {"className":"gs-post-row__d"} /-->
<!-- wp:post-terms {"term":"category","className":"gs-chip gs-post-row__c"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"gs-post-row__t"} /-->
<!-- wp:post-excerpt {"excerptLength":28,"moreText":"Read →","className":"gs-post-row__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nothing here yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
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
<!-- wp:group {"tagName":"section","align":"full","className":"gs-section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gs-section"><!-- wp:group {"className":"gs-inner","layout":{"type":"default"}} -->
<div class="wp-block-group gs-inner"><!-- wp:group {"className":"gs-bar","layout":{"type":"default"}} -->
<div class="wp-block-group gs-bar"></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"gs-eyebrow"} -->
<p class="gs-eyebrow">About the journal <em>(what is in it)</em></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"gs-title"} -->
<h2 class="wp-block-heading gs-title">Notes, method, collections</h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"gs-cols2","layout":{"type":"default"}} -->
<div class="wp-block-group gs-cols2"><!-- wp:paragraph -->
<p>Three categories hold the writing: Notes, Method and Collections. The notes are not a newsroom and they are not a catalogue. They are the same subjects as the advisory, written out so a facilities lead can read them without booking a walk. Three pieces open the journal. Why we write a label for every work sits in Notes. What a condition report actually says sits in Method.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>A night shift and a canvas sits in Collections. Each post carries its category and its tags. The list on this page is a ruled row: the date, a category chip, the title, a short excerpt, and a link through to the piece. Tags gather posts that share a subject. The word TAG marks a tag archive so it is not mistaken for a category. Nothing here is a price. The fee list remains on its own page.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:heading {"level":2,"className":"gs-title gs-title--sm"} -->
<h2 class="wp-block-heading gs-title gs-title--sm">What you will not find in a post</h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"gs-cols2","layout":{"type":"default"}} -->
<div class="wp-block-group gs-cols2"><!-- wp:paragraph -->
<p>A journal post will not introduce a client, a fee, a year or a headcount that the practice has not already published. Halden &amp; Weir, Northline Water and Fenmoor Engineering are the three collections we write about. The people named in the work are the seven in the studio: Ana Ribeiro, Daniel Mensah, Clara Weiss, Tomás Lindgren, Hana Park, Samir Haddad and Grace Osei. We do not review other firms, and we do not quote awards or press.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>A post about labels will talk about the placement plan, which takes three weeks and includes the label texts at €1,600 per floor. A post about condition will talk about the audit, two to four weeks, catalogue delivered. A post about the night shift will stay with the control room and the request to have a work returned. The archive is the index. The walkthrough is still the way to see a room.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
