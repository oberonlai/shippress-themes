<?php
/**
 * Title: Search results
 * Slug: genko-coach/tpl-search
 * Categories: genko-coach
 * Keywords: search, results
 * Viewport Width: 1440
 * Inserter: no
 * Description: Search head and hairline results.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"gk-sec gk-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-sec gk-pagehead"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 's_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"search","className":"gk-h1 gk-h1--page"} /-->

<!-- wp:search {"label":<?php echo wp_json_encode( genko_coach_t( 's_label' ) ); ?>,"showLabel":false,"buttonText":<?php echo wp_json_encode( genko_coach_t( 's_btn' ) ); ?>,"className":"gk-search"} /--></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"gk-sec gk-list","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-sec gk-list"><!-- wp:query {"queryId":3,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"gk-posts"} -->
<div class="wp-block-query gk-posts"><!-- wp:post-template -->
<!-- wp:post-title {"level":3,"isLink":true,"className":"gk-card__t"} /-->

<!-- wp:post-excerpt {"excerptLength":24} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'no_results' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
