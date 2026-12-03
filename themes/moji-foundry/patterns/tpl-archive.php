<?php
/**
 * Title: Template: archive, category, tag, search
 * Slug: moji-foundry/tpl-archive
 * Categories: moji-foundry
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Archive title and hairline post rows.
 */
?>
<!-- wp:group {"tagName":"main","className":"mj-main","layout":{"type":"default"}} -->
<main class="wp-block-group mj-main"><!-- wp:group {"className":"mj-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-phead"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:query-title {"level":1,"className":"mj-h1 mj-h1--page"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"mj-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-sec"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"mj-prows","layout":{"type":"default"}} -->
<div class="wp-block-query mj-prows"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"mj-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mj-prow"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"mj-prow__img"} /-->

<!-- wp:group {"className":"mj-prow__tx","layout":{"type":"default"}} -->
<div class="wp-block-group mj-prow__tx"><!-- wp:post-title {"isLink":true,"level":3,"className":"mj-prow__t"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"className":"mj-prow__e"} /--></div>
<!-- /wp:group -->

<!-- wp:post-terms {"term":"category","className":"mj-prow__c"} /-->

<!-- wp:post-date {"className":"mj-prow__d"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( moji_foundry_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
