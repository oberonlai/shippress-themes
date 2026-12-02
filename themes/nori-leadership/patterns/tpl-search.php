<?php
/**
 * Title: Template: search results
 * Slug: nori-leadership/tpl-search
 * Categories: nori-leadership
 * Keywords: coaching, leadership, manager
 * Viewport Width: 1440
 * Description: Template: search header and list
 */
?>
<!-- wp:group {"align":"full","className":"nl-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull nl-pagehead"><!-- wp:group {"className":"nl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group nl-wrap"><!-- wp:group {"className":"nl-chips nl-chips--on-ink","layout":{"type":"default"}} -->
<div class="wp-block-group nl-chips nl-chips--on-ink"><!-- wp:paragraph {"className":"nl-chip nl-chip--pale"} -->
<p class="nl-chip nl-chip--pale"><?php echo esc_html( nori_leadership_t( 'tpl_c1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-chip nl-chip--ink"} -->
<p class="nl-chip nl-chip--ink"><?php echo esc_html( nori_leadership_t( 'jr_c2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query-title {"type":"search","level":1,"className":"nl-h1"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<svg class="nori-seam nori-seam--down" viewBox="0 0 1000 75" preserveAspectRatio="none" aria-hidden="true" focusable="false"><polygon points="0,0 0,75 100,75"/><polygon points="100,0 100,75 200,75"/><polygon points="200,0 200,75 300,75"/><polygon points="300,0 300,75 400,75"/><polygon points="400,0 400,75 500,75"/><polygon points="500,0 500,75 600,75"/><polygon points="600,0 600,75 700,75"/><polygon points="700,0 700,75 800,75"/><polygon points="800,0 800,75 900,75"/><polygon points="900,0 900,75 1000,75"/></svg>
<!-- /wp:html -->

<!-- wp:group {"tagName":"section","align":"full","className":"nl-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nl-sec"><!-- wp:group {"className":"nl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group nl-wrap"><!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search"} /-->

<!-- wp:query {"queryId":4,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"nl-journal__q"} -->
<div class="wp-block-query nl-journal__q"><!-- wp:post-template {"className":"nl-journal__list","layout":{"type":"default"}} -->
<!-- wp:post-title {"level":3,"isLink":true,"className":"nl-jrow__title"} /-->

<!-- wp:post-excerpt /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nothing matched your search.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
