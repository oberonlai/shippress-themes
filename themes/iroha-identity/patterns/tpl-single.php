<?php
/**
 * Title: Template: single post
 * Slug: iroha-identity/tpl-single
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Template body for a single post
 */
?>
<!-- wp:group {"align":"full","className":"ii-pagehead ii-pagehead--single","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ii-pagehead ii-pagehead--single"><!-- wp:group {"className":"ii-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap"><!-- wp:post-terms {"term":"category","className":"ii-jrow__cat ii-jrow__cat--single"} /-->

<!-- wp:post-title {"level":1,"className":"ii-h1 ii-h1--case"} /-->

<!-- wp:post-date {"className":"ii-jrow__date"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"ii-sec ii-sec--tight ii-single","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-sec ii-sec--tight ii-single"><!-- wp:group {"className":"ii-wrap ii-single__in","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap ii-single__in"><!-- wp:post-featured-image {"aspectRatio":"3/2","className":"ii-single__img"} /-->

<!-- wp:post-content {"layout":{"type":"default"}} /-->

<!-- wp:post-terms {"term":"post_tag","prefix":"<?php echo esc_attr( iroha_identity_t( 'single_tags' ) ); ?>","className":"ii-single__tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
