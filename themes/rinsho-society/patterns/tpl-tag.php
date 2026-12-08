<?php
/**
 * Title: Template: tag archive
 * Slug: rinsho-society/tpl-tag
 * Categories: rinsho-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Tag archive: the same ruled notice rows with the tag text below.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rs-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-pagehead"><!-- wp:group {"className":"rs-pagehead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group rs-pagehead__panel"><!-- wp:paragraph {"className":"rs-eyebrow"} -->
<p class="rs-eyebrow">Notices by tag</p>
<!-- /wp:paragraph -->
<!-- wp:query-title {"type":"archive","level":1,"className":"rs-h1 rs-h1--inner"} /-->
<!-- wp:paragraph {"className":"rs-lede"} -->
<p class="rs-lede">Tag archives use the same ruled rows as the notice list. A tag collects notices that share a working thread, even when they sit in different categories.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"rs-archive"} -->
<div class="wp-block-query rs-archive"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:post-template -->
<!-- wp:group {"className":"rs-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row sp-reveal sp-reveal--up"><!-- wp:group {"className":"rs-row__num","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__num"><!-- wp:post-date {"format":"j M Y","className":"rs-date"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__main","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__main"><!-- wp:post-terms {"term":"category","className":"rs-chip"} /-->
<!-- wp:post-title {"level":3,"isLink":true,"className":"rs-row__title"} /-->
<!-- wp:post-excerpt {"excerptLength":24,"className":"rs-summary"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__side","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__side"><!-- wp:paragraph {"className":"rs-pdf"} -->
<p class="rs-pdf">PDF</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"className":"rs-pager"} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:group --></div>
<!-- /wp:query -->
<!-- wp:group {"tagName":"section","align":"full","className":"rs-section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-section"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:group {"className":"rs-split","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split"><!-- wp:group {"className":"rs-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__head"><!-- wp:heading {"className":"rs-h2"} -->
<h2 class="wp-block-heading rs-h2">Threads across the archive</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-split__body","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__body"><!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">The tags in current use are site-visits, e-consent, migration, timelines, congress-2027 and essential-documents. Site-visits points to the monitoring notice on what revised guidance asks of a visit, No. 214 of 1 Dec 2026. E-consent points to No. 213 of 18 Nov 2026, on identity checks and the remote signature. Migration points to No.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">212 of 4 Nov 2026, on source data verification after a system migration. Timelines points to No. 211 of 21 Oct 2026, on reporting timelines for suspected serious reactions. Congress-2027 points to No. 210 of 7 Oct 2026, the call for case presentations. Essential-documents points to No. 209 of 23 Sep 2026, the spring refresher.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">A tag page shows the number, the date, the category chip, the title and the PDF chip. It does not replace the category, and it does not create a second text.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"rs-section rs-section--ground","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-section rs-section--ground"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:group {"className":"rs-split","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split"><!-- wp:group {"className":"rs-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__head"><!-- wp:heading {"className":"rs-h2"} -->
<h2 class="wp-block-heading rs-h2">When a tag is the better shelf</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-split__body","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__body"><!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">A category is wide. Monitoring covers the visit as a whole. A tag is the narrower thread a member is actually holding: the site visit this week, the remote signature, the system that has just moved, the clock on a serious reaction, the congress case, the essential file.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">Follow the tag when you want that thread and the category when you want the whole shelf. Either way the row is the same, and the PDF page count stays on the chip: 14, 9, 11, 2, 3 or 5 pages for the six latest notices. The brief that matches the notice is two pages, whoever wrote the tag.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">Circles still meet on the second Thursday, 18:00–19:30, and the circle on 14 Jan 2027 is for Notice 214. Tags do not change the fee, the office hours or the help desk. They only change which rows stand together.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
