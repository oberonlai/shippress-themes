<?php
/**
 * Title: Template: tpl-index
 * Slug: kikitori-cohort/tpl-index
 * Categories: kikitori-cohort
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Posts: field notes as dated rows.
 */
?>
<!-- wp:group {"tagName":"main","className":"kc-main","layout":{"type":"default"}} -->
<main class="wp-block-group kc-main"><!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide"><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'news_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kc-h1 kc-h1--page"} -->
<h1 class="wp-block-heading kc-h1 kc-h1--page"><?php echo esc_html( kikitori_cohort_t( 'news_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-lead"} -->
<p class="kc-lead"><?php echo esc_html( kikitori_cohort_t( 'news_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-sec--page","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-sec--page"><!-- wp:group {"className":"kc-narrow","layout":{"type":"default"}} -->
<div class="wp-block-group kc-narrow"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"kc-list","layout":{"type":"default"}} -->
<div class="wp-block-query kc-list"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"kc-row","layout":{"type":"default"}} -->
<div class="wp-block-group kc-row"><!-- wp:post-date {"className":"kc-row__d"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"kc-row__h"} /-->

<!-- wp:post-excerpt {"className":"kc-row__x","excerptLength":28} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kikitori_cohort_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
