<?php
/**
 * Title: Template: single post
 * Slug: nobasu-growth/tpl-single
 * Categories: nobasu-growth
 * Keywords: landing, audit
 * Viewport Width: 1440
 * Inserter: no
 * Description: Single post: category and tag chips, title, date, featured image with a docked tab, a 760px text column and more notes as dated rows.
 */
?>
<!-- wp:group {"className":"nb-main","tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group nb-main"><!-- wp:group {"className":"nb-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-phead"><!-- wp:group {"className":"nb-in nb-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in nb-phead__in"><!-- wp:group {"className":"nb-phead__chips","layout":{"type":"default"}} -->
<div class="wp-block-group nb-phead__chips"><!-- wp:post-terms {"term":"category","className":"nb-chip nb-chip--dark"} /-->

<!-- wp:post-terms {"term":"post_tag","className":"nb-chip nb-chip--dark nb-chip--tag"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":1,"className":"nb-h1 nb-h1--page"} /-->

<!-- wp:post-date {"className":"nb-date"} /--></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="nb-br nb-br--tl nb-br--ph2" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg><svg class="nb-br nb-br--bl nb-br--ph2" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg>
<!-- /wp:html --></section>
<!-- /wp:group --><!-- wp:group {"className":"nb-sec nb-sec--in","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-sec nb-sec--in"><!-- wp:group {"className":"nb-in nb-prose nb-post","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in nb-prose nb-post"><!-- wp:group {"className":"nb-post__ph","layout":{"type":"default"}} -->
<div class="wp-block-group nb-post__ph"><!-- wp:post-featured-image {"aspectRatio":"16/9","className":"nb-post__img"} /-->

<!-- wp:post-terms {"term":"category","className":"nb-tab-s nb-tab-s--post"} /--></div>
<!-- /wp:group -->

<!-- wp:post-content {"layout":{"type":"default"}} /-->

<!-- wp:post-terms {"term":"post_tag","className":"nb-tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"nb-sec nb-sec--in nb-sec--band nb-more","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-sec nb-sec--in nb-sec--band nb-more"><!-- wp:group {"className":"nb-in","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in"><!-- wp:group {"className":"nb-head","layout":{"type":"default"}} -->
<div class="wp-block-group nb-head"><!-- wp:heading {"level":2,"className":"nb-h2 nb-h2--in"} -->
<h2 class="wp-block-heading nb-h2 nb-h2--in"><?php echo esc_html( nobasu_growth_t( 'more_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"nb-plist","layout":{"type":"default"}} -->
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

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( nobasu_growth_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->