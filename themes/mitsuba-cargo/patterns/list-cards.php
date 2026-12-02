<?php
/**
 * Title: Post cards: three-up outlined cards with photo, category, title, date and Read link
 * Slug: mitsuba-cargo/list-cards
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, journal, posts
 * Viewport Width: 1440
 * Inserter: no
 * Description: The journal list: a three-column grid of outlined post cards (same anatomy as the run cards) with pagination.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec mc-newscards","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec mc-newscards"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"mc-list","layout":{"type":"default"}} -->
<div class="wp-block-query mc-list"><!-- wp:post-template {"className":"mc-postgrid","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"mc-card mc-postcard","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card mc-postcard"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"mc-photo mc-photo--32"} /-->

<!-- wp:post-terms {"term":"category","className":"mc-eyebrow"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"mc-card__name"} /-->

<!-- wp:post-date {"className":"mc-date"} /-->

<!-- wp:read-more {"content":"<?php echo esc_attr( mitsuba_cargo_t( 'card_read' ) ); ?>","className":"mc-more"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr( mitsuba_cargo_t( 'prev' ) ); ?>"} /-->

<!-- wp:query-pagination-next {"label":"<?php echo esc_attr( mitsuba_cargo_t( 'next' ) ); ?>"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( mitsuba_cargo_t( 'list_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
