<?php
/**
 * Title: Template: category archive
 * Slug: rinsho-society/tpl-category
 * Categories: rinsho-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Category archive: the same ruled notice rows with the category text below.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rs-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-pagehead"><!-- wp:group {"className":"rs-pagehead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group rs-pagehead__panel"><!-- wp:paragraph {"className":"rs-eyebrow"} -->
<p class="rs-eyebrow">Notices by topic</p>
<!-- /wp:paragraph -->
<!-- wp:query-title {"type":"archive","level":1,"className":"rs-h1 rs-h1--inner"} /-->
<!-- wp:paragraph {"className":"rs-lede"} -->
<p class="rs-lede">Category archives gather notices that share one kind of work. Each archive uses the same ruled row as the main notice list: number, date, chip, title and PDF chip.</p>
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
<h2 class="wp-block-heading rs-h2">Monitoring, Consent, Data and Safety</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-split__body","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__body"><!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">Four categories hold the guidance members open before a visit, a consent conversation, a data check or a safety report. Monitoring leads with No. 214, 1 Dec 2026, Risk-based monitoring: what the revised guidance asks of site visits, PDF 14 pages. Consent holds No. 213, 18 Nov 2026, Electronic consent: identity checks and the remote signature, PDF 9 pages.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">Data holds No. 212, 4 Nov 2026, Source data verification after a system migration, PDF 11 pages. Safety holds No. 211, 21 Oct 2026, Reporting timelines for suspected serious reactions, on one page, PDF 2 pages. A category page does not rewrite the notice and does not add a rule.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">It keeps the rows together so a reader can stay inside one kind of work. The two-page briefs for these topics are grouped again in the guidance library. Samuel Osei edits the briefs. The original PDF remains the document the notice issued.</p>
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
<h2 class="wp-block-heading rs-h2">Society and Training</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-split__body","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__body"><!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">Society holds notices about the society itself. No. 210, 7 Oct 2026, is Congress 2027: call for case presentations opens, PDF 3 pages. The call closes on 31 Mar 2027, and registration for the congress opens on 1 Mar 2027. Training holds the teaching notices. No. 209, 23 Sep 2026, is Essential documents refresher, spring intake, PDF 5 pages.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">Both categories use the same row as Monitoring or Consent: number, date, chip, title, summary and PDF chip. A new notice appears first in the Monday digest at 07:00, then in its category. Tomasz Wrona keeps the archive. Category is not a credential. Reading everything under Safety does not certify a member to report, and reading Society does not confer a vote by itself.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">Voting at the annual meeting is part of membership, and it is separate from the act of opening a row.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
