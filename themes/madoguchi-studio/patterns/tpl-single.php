<?php
/**
 * Title: Template: single
 * Slug: madoguchi-studio/tpl-single
 * Categories: madoguchi-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single post.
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
<div class="wp-block-group md-pagehead__in"><!-- wp:post-title {"level":1,"className":"md-h1 md-h1--inner"} /--><!-- wp:group {"className":"md-pagehead__meta","layout":{"type":"default"}} -->
<div class="wp-block-group md-pagehead__meta"><!-- wp:post-date {"format":"<?php echo esc_attr( madoguchi_studio_t( 'date_fmt' ) ); ?>","className":"md-row__date"} /-->
<!-- wp:post-terms {"term":"category","className":"md-row__cat"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"article","className":"md-wrap md-article","layout":{"type":"default"}} -->
<article class="wp-block-group md-wrap md-article"><!-- wp:post-featured-image {"aspectRatio":"3/2","className":"md-article__img"} /-->
<!-- wp:post-content {"className":"md-article__body","layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"md-tags"} /--></article>
<!-- /wp:group -->
