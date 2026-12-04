<?php
/**
 * Title: Template: archive, category, tag, search
 * Slug: jikai-audio/tpl-archive
 * Categories: jikai-audio
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Archive title and hairline post rows.
 */
?>
<!-- wp:group {"tagName":"main","className":"ja-main","layout":{"type":"default"}} -->
<main class="wp-block-group ja-main"><!-- wp:group {"className":"ja-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-phead"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:query-title {"level":1,"className":"ja-h1 ja-h1--page"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ja-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ja-prows","layout":{"type":"default"}} -->
<div class="wp-block-query ja-prows"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"ja-prow","layout":{"type":"default"}} -->
<div class="wp-block-group ja-prow"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"ja-prow__img"} /-->

<!-- wp:group {"className":"ja-prow__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ja-prow__tx"><!-- wp:post-title {"isLink":true,"level":3,"className":"ja-prow__t"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"className":"ja-prow__e"} /--></div>
<!-- /wp:group -->

<!-- wp:post-terms {"term":"category","className":"ja-prow__c"} /-->

<!-- wp:post-date {"className":"ja-prow__d"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( jikai_audio_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
