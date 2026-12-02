<?php
/**
 * Title: Template: archive, category and tag
 * Slug: nobasu-growth/tpl-archive
 * Categories: nobasu-growth
 * Keywords: landing, audit
 * Viewport Width: 1440
 * Inserter: no
 * Description: Archive title in a slim head and the posts as dated rows with category and tag chips.
 */
?>
<!-- wp:group {"className":"nb-main","tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group nb-main"><!-- wp:group {"className":"nb-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-phead"><!-- wp:group {"className":"nb-in nb-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in nb-phead__in"><!-- wp:query-title {"type":"archive","level":1,"className":"nb-h1 nb-h1--page"} /-->

<!-- wp:term-description {"className":"nb-phead__sub"} /--></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="nb-br nb-br--tl nb-br--ph2" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg><svg class="nb-br nb-br--bl nb-br--ph2" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg>
<!-- /wp:html --></section>
<!-- /wp:group --><!-- wp:group {"className":"nb-sec nb-sec--in nb-news1","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-sec nb-sec--in nb-news1"><!-- wp:group {"className":"nb-in","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"nb-plist","layout":{"type":"default"}} -->
<div class="wp-block-query nb-plist"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"nb-prow","layout":{"type":"default"}} -->
<div class="wp-block-group nb-prow"><!-- wp:post-date {"className":"nb-prow__d"} /-->

<!-- wp:group {"className":"nb-prow__c","layout":{"type":"default"}} -->
<div class="wp-block-group nb-prow__c"><!-- wp:post-terms {"term":"category","className":"nb-chip"} /-->

<!-- wp:post-terms {"term":"post_tag","className":"nb-chip nb-chip--tag"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"isLink":true,"level":3,"className":"nb-prow__h"} /-->

<!-- wp:html -->
<span class="nb-prow__arr" aria-hidden="true"><svg class="nb-ar" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( nobasu_growth_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->