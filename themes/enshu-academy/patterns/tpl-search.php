<?php
/**
 * Title: Search results
 * Slug: enshu-academy/tpl-search
 * Categories: enshu-academy
 * Keywords: college, apprenticeship, electrical
 * Viewport Width: 1440
 * Inserter: no
 * Description: Search head and ruled results.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ea-sec ea-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ea-sec ea-pagehead"><!-- wp:paragraph {"className":"ea-label"} -->
<p class="ea-label"><?php echo esc_html( enshu_academy_t( 's_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"search","className":"ea-h1 ea-h1--page"} /-->

<!-- wp:search {"label":<?php echo wp_json_encode( enshu_academy_t( 's_label' ) ); ?>,"showLabel":false,"buttonText":<?php echo wp_json_encode( enshu_academy_t( 's_btn' ) ); ?>,"className":"ea-search"} /--></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"ea-sec ea-list","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ea-sec ea-list"><!-- wp:query {"queryId":3,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"ea-posts"} -->
<div class="wp-block-query ea-posts"><!-- wp:post-template -->
<!-- wp:post-title {"level":3,"isLink":true,"className":"ea-post__title"} /-->

<!-- wp:post-excerpt {"excerptLength":24} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( enshu_academy_t( 'no_results' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->