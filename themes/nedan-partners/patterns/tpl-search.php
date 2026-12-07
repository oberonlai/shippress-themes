<?php
/**
 * Title: Template: search results
 * Slug: nedan-partners/tpl-search
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Inserter: no
 * Description: Slate title bar, a search field and the results.
 */
?>
<!-- wp:group {"className":"np-bar","layout":{"type":"default"}} -->
<div class="wp-block-group np-bar"><!-- wp:paragraph {"className":"np-eyebrow"} -->
<p class="np-eyebrow"><?php echo esc_html( nedan_partners_t( 'tx_search' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:query-title {"type":"search","level":1,"className":"np-h1 np-h1--in"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-wrap np-in","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-in"><!-- wp:search {"label":"<?php echo esc_attr( nedan_partners_t( 'tx_search_l' ) ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr( nedan_partners_t( 'tx_search_b' ) ); ?>","className":"np-search"} /-->
<!-- wp:query {"queryId":3,"query":{"inherit":true},"className":"np-notes__q"} -->
<div class="wp-block-query np-notes__q"><!-- wp:post-template {"className":"np-rows"} -->
<!-- wp:group {"className":"np-row","layout":{"type":"default"}} -->
<div class="wp-block-group np-row"><!-- wp:post-date {"className":"np-row__d","format":"M j, Y"} /-->
<!-- wp:group {"className":"np-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group np-row__m"><!-- wp:post-title {"level":3,"isLink":true,"className":"np-row__t"} /-->
<!-- wp:post-terms {"term":"category","className":"np-chip"} /--></div>
<!-- /wp:group -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"np-row__img"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"className":"np-pager"} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
