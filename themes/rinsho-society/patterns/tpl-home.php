<?php
/**
 * Title: Template: notices list
 * Slug: rinsho-society/tpl-home
 * Categories: rinsho-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Notices list used by the posts page, index, search and archive templates.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rs-pagehead2","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-pagehead2"><!-- wp:group {"className":"rs-headphoto","layout":{"type":"default"}} -->
<div class="wp-block-group rs-headphoto"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo rinsho_society_img( 'notice-reading.webp' ); ?>" alt="<?php echo esc_attr( 'A woman at a site desk reads a stapled printed document.' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-inkpanel rs-inkpanel--page","layout":{"type":"default"}} -->
<div class="wp-block-group rs-inkpanel rs-inkpanel--page"><!-- wp:paragraph {"className":"rs-eyebrow"} -->
<p class="rs-eyebrow">Notices</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"rs-h1 rs-h1--inner"} -->
<h1 class="wp-block-heading rs-h1 rs-h1--inner">Notices</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-lede"} -->
<p class="rs-lede">Notices are how Rinsho Society issues guidance. Each one is numbered and dated, and filed with the original PDF and a two-page brief.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"rs-section rs-section--ground rs-section--tight","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-section rs-section--ground rs-section--tight"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:group {"className":"rs-split","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split"><!-- wp:group {"className":"rs-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__head"><!-- wp:heading {"className":"rs-h2"} -->
<h2 class="wp-block-heading rs-h2">The notice archive</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-split__body sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__body sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">Every guidance notice reaches members as a numbered notice. The original PDF sits beside a two-page brief written by working CRAs. The Monday digest at 07:00 names any new notice. This archive keeps one ruled row for each item: the number, the date, a category chip, the title, a one-line summary and a PDF chip with the page count.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">Categories in use are Monitoring, Consent, Data, Safety, Society and Training. The latest number is the top of the feed. Since 2011 the society has issued 214 notices. Tomasz Wrona keeps the library and archive. A row is a reading aid. It does not replace the sponsor’s procedures or the regulator’s text, and it does not certify the reader.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body">Members open the brief, the PDF, or both. The help desk and the reading circle are there when a line needs another person.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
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
