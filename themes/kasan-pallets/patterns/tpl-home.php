<?php
/**
 * Title: Template: home
 * Slug: kasan-pallets/tpl-home
 * Categories: kasan-pallets
 * Inserter: no
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"tagName":"main","className":"kp-main","layout":{"type":"default"}} -->
<main class="wp-block-group kp-main"><!-- wp:group {"className":"kp-pagehead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-pagehead"><!-- wp:group {"className":"kp-in kp-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in kp-pagehead__in"><!-- wp:heading {"level":1,"className":"kp-h1 kp-h1--page"} -->
<h1 class="wp-block-heading kp-h1 kp-h1--page"><?php echo wp_kses_post( kasan_pallets_t( 'k70928a55' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-news","layout":{"type":"default"}} -->
<div class="wp-block-group kp-news"><!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"kp-list","layout":{"type":"default"}} -->
<div class="wp-block-query kp-list"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"kp-nrow","layout":{"type":"default"}} -->
<div class="wp-block-group kp-nrow"><!-- wp:post-date {"format":"j M Y","className":"kp-nrow__date"} /-->

<!-- wp:post-terms {"term":"category","className":"kp-nrow__cat"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"kp-nrow__title"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo wp_kses_post( kasan_pallets_t( 'k5be125ad' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->