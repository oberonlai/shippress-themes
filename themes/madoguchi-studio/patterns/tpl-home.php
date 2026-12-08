<?php
/**
 * Title: Template: journal list
 * Slug: madoguchi-studio/tpl-home
 * Categories: madoguchi-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts list used by the posts page, index, search and archive templates.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"md-pagehead md-pagehead--photo","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull md-pagehead md-pagehead--photo"><!-- wp:group {"className":"md-head__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group md-head__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo madoguchi_studio_img( '15-studio-lane.webp' ); ?>" alt="The dark-walled studio in Ferrier Lane with blueprints pinned on the wall"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"md-wrap md-pagehead__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group md-wrap md-pagehead__wrap"><!-- wp:group {"className":"md-stripe md-stripe--seam","layout":{"type":"default"}} -->
<div class="wp-block-group md-stripe md-stripe--seam"></div>
<!-- /wp:group --><!-- wp:group {"className":"md-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group md-pagehead__in"><!-- wp:heading {"level":1,"className":"md-h1 md-h1--inner"} -->
<h1 class="wp-block-heading md-h1 md-h1--inner">Field notes from the counter</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"md-pagehead__lede"} -->
<p class="md-pagehead__lede">The journal is the studio’s writing: what changed at a counter, what did not, and the pilots in more detail.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"md-wrap md-journal","layout":{"type":"default"}} -->
<section class="wp-block-group md-wrap md-journal"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"md-rows"} -->
<div class="wp-block-query md-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"md-row","layout":{"type":"default"}} -->
<div class="wp-block-group md-row"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"md-row__img"} /-->
<!-- wp:group {"className":"md-row__text","layout":{"type":"default"}} -->
<div class="wp-block-group md-row__text"><!-- wp:post-date {"format":"<?php echo esc_attr( madoguchi_studio_t( 'date_fmt' ) ); ?>","className":"md-row__date"} /-->
<!-- wp:post-terms {"term":"category","className":"md-row__cat"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"md-row__title"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
