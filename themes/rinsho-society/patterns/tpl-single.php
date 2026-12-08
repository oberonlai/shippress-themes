<?php
/**
 * Title: Template: single notice
 * Slug: rinsho-society/tpl-single
 * Categories: rinsho-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single notice: photo strip, inset ink panel with number, date and category, the brief, tags, the reading circle and related notices.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rs-pagehead2","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-pagehead2"><!-- wp:group {"className":"rs-headphoto","layout":{"type":"default"}} -->
<div class="wp-block-group rs-headphoto"><!-- wp:post-featured-image {"sizeSlug":"full","className":"rs-headphoto__img"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-inkpanel rs-inkpanel--page","layout":{"type":"default"}} -->
<div class="wp-block-group rs-inkpanel rs-inkpanel--page"><!-- wp:paragraph {"className":"rs-eyebrow"} -->
<p class="rs-eyebrow">Notice</p>
<!-- /wp:paragraph -->
<!-- wp:post-title {"level":1,"className":"rs-h1 rs-h1--inner"} /-->
<!-- wp:group {"className":"rs-inkpanel__row","layout":{"type":"default"}} -->
<div class="wp-block-group rs-inkpanel__row"><!-- wp:post-date {"format":"j F Y","className":"rs-lede rs-lede--small"} /-->
<!-- wp:post-terms {"term":"category","className":"rs-chip rs-chip--solid"} /-->
<!-- wp:paragraph {"className":"rs-pdf rs-pdf--light"} -->
<p class="rs-pdf rs-pdf--light">PDF</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"rs-section rs-section--article","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-section rs-section--article"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:post-content {"layout":{"type":"constrained"},"className":"rs-article"} /-->
<!-- wp:post-terms {"term":"post_tag","className":"rs-cats"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"rs-section rs-section--ground","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-section rs-section--ground"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:group {"className":"rs-split","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split"><!-- wp:group {"className":"rs-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__head"><!-- wp:heading {"className":"rs-h2"} -->
<h2 class="wp-block-heading rs-h2">Discuss at the reading circle on 14 Jan 2027</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-split__body sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__body sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">Members can discuss Notice No. 214 at the reading circle on 14 Jan 2027, online, from 18:00 to 19:30. Circles meet on the second Thursday of each month and hold eight to twelve people. Ana Ferreira is the reading-circle coordinator. Twelve circles run across the society. A membership includes a seat in one of them.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">People who are not members can take a season of six sessions for €120, excluding VAT. The circle reads the brief line by line. It is the room for a sentence that looked clear on the way to a site and less clear at the door.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">The help desk is the place for a single question before that: online on Tuesday and Thursday, 13:00–16:00, with an answer within five working days. Priya Nair leads the desk. Bring the notice number when you ask.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"rs-cta"} -->
<div class="wp-block-buttons rs-cta"><!-- wp:button {"className":"rs-pill"} -->
<div class="wp-block-button rs-pill"><a class="wp-block-button__link wp-element-button" href="/reading-circles/">Reading circles</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"rs-related"} -->
<div class="wp-block-query rs-related"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:heading {"className":"rs-h2"} -->
<h2 class="wp-block-heading rs-h2">Related notices</h2>
<!-- /wp:heading -->
<!-- wp:post-template -->
<!-- wp:group {"className":"rs-row","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row"><!-- wp:group {"className":"rs-row__num","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__num"><!-- wp:post-date {"format":"j M Y","className":"rs-date"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__main","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__main"><!-- wp:post-terms {"term":"category","className":"rs-chip"} /-->
<!-- wp:post-title {"level":3,"isLink":true,"className":"rs-row__title"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__side","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__side"><!-- wp:paragraph {"className":"rs-pdf"} -->
<p class="rs-pdf">PDF</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:group --></div>
<!-- /wp:query -->
