<?php
/**
 * Title: Template: journal (posts page)
 * Slug: jikai-audio/tpl-home
 * Categories: jikai-audio
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Journal head with the note count, then hairline rows with thumbnail, title, category and date.
 */
?>
<!-- wp:group {"tagName":"main","className":"ja-main","layout":{"type":"default"}} -->
<main class="wp-block-group ja-main"><!-- wp:group {"tagName":"section","align":"full","className":"ja-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-phead"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:heading {"level":1,"className":"ja-h1 ja-h1--page"} -->
<h1 class="wp-block-heading ja-h1 ja-h1--page"><?php echo esc_html( jikai_audio_t( 'jr_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:html -->
<div class="ja-headrow"><p class="ja-headrow__label"><?php echo esc_html( jikai_audio_t( 'jr_hl' ) ); ?></p><p class="ja-headrow__count"><?php echo esc_html( jikai_audio_t( 'jr_count' ) ); ?></p><span></span></div>
<!-- /wp:html --></div>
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
<!-- /wp:group -->
</main>
<!-- /wp:group -->
