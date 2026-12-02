<?php
/**
 * Title: Template: journal list
 * Slug: nori-leadership/tpl-journal
 * Categories: nori-leadership
 * Keywords: coaching, leadership, manager
 * Viewport Width: 1440
 * Description: Template: ink page header and the post list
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

<!-- wp:heading {"level":1,"className":"nl-h1"} -->
<h1 class="wp-block-heading nl-h1"><?php echo esc_html( nori_leadership_t( 'tpl_journal' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<svg class="nori-seam nori-seam--down" viewBox="0 0 1000 75" preserveAspectRatio="none" aria-hidden="true" focusable="false"><polygon points="0,0 0,75 100,75"/><polygon points="100,0 100,75 200,75"/><polygon points="200,0 200,75 300,75"/><polygon points="300,0 300,75 400,75"/><polygon points="400,0 400,75 500,75"/><polygon points="500,0 500,75 600,75"/><polygon points="600,0 600,75 700,75"/><polygon points="700,0 700,75 800,75"/><polygon points="800,0 800,75 900,75"/><polygon points="900,0 900,75 1000,75"/></svg>
<!-- /wp:html -->

<!-- wp:group {"tagName":"section","align":"full","className":"nl-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nl-sec"><!-- wp:group {"className":"nl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group nl-wrap"><!-- wp:query {"queryId":2,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"nl-journal__q"} -->
<div class="wp-block-query nl-journal__q"><!-- wp:post-template {"className":"nl-journal__list","layout":{"type":"default"}} -->
<!-- wp:group {"className":"nl-jrow","layout":{"type":"default"}} -->
<div class="wp-block-group nl-jrow"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"nl-jrow__img"} /-->

<!-- wp:group {"className":"nl-jrow__text","layout":{"type":"default"}} -->
<div class="wp-block-group nl-jrow__text"><!-- wp:post-date {"className":"nl-jrow__date"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"nl-jrow__title"} /-->

<!-- wp:post-terms {"term":"category","className":"nl-jrow__cat"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>No entries yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
