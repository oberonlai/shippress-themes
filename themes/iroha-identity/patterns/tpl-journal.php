<?php
/**
 * Title: Template: journal list
 * Slug: iroha-identity/tpl-journal
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Template body for the journal and archives
 */
?>
<!-- wp:group {"align":"full","className":"ii-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ii-pagehead"><!-- wp:group {"className":"ii-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap"><!-- wp:paragraph {"className":"ii-eyebrow"} -->
<p class="ii-eyebrow"><?php echo esc_html( iroha_identity_t( 'tpl_j_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"ii-h1"} -->
<h1 class="wp-block-heading ii-h1"><?php echo esc_html( iroha_identity_t( 'tpl_j_h1' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"ii-sec ii-sec--tight","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-sec ii-sec--tight"><!-- wp:group {"className":"ii-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap"><!-- wp:query {"queryId":12,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"ii-jlist ii-jlist--full"} -->
<div class="wp-block-query ii-jlist ii-jlist--full"><!-- wp:post-template -->
<!-- wp:group {"className":"ii-jrow","layout":{"type":"default"}} -->
<div class="wp-block-group ii-jrow"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"ii-jrow__img"} /-->

<!-- wp:group {"className":"ii-jrow__text","layout":{"type":"default"}} -->
<div class="wp-block-group ii-jrow__text"><!-- wp:group {"className":"ii-jrow__meta","layout":{"type":"default"}} -->
<div class="wp-block-group ii-jrow__meta"><!-- wp:post-terms {"term":"category","className":"ii-jrow__cat"} /-->

<!-- wp:post-date {"className":"ii-jrow__date"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true,"className":"ii-jrow__title"} /-->

<!-- wp:post-excerpt {"excerptLength":30,"className":"ii-jrow__excerpt"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"className":"ii-pager","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
