<?php
/**
 * Title: Template: single
 * Slug: henshu-studio/tpl-single
 * Categories: henshu-studio
 * Inserter: no
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"tagName":"main","className":"hs-main","layout":{"type":"default"}} -->
<main class="wp-block-group hs-main"><!-- wp:group {"tagName":"section","align":"full","className":"hs-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-pagehead"><!-- wp:group {"className":"hs-pagehead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pagehead__panel"><!-- wp:post-terms {"term":"category","className":"hs-eyebrow hs-eyebrow--light"} /-->
<!-- wp:post-title {"level":1,"className":"hs-pagehead__h1"} /-->
<!-- wp:post-date {"format":"<?php echo esc_attr( henshu_studio_t( 'date_fmt' ) ); ?>","className":"hs-lede"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hs-pagehead__photo","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pagehead__photo"><!-- wp:post-featured-image {"sizeSlug":"full","className":"hs-pagehead__img"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"hs-page hs-page--n hs-article","layout":{"type":"default"}} -->
<section class="wp-block-group hs-page hs-page--n hs-article"><!-- wp:post-content {"className":"hs-post__body","layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"hs-tags"} /--></section>
<!-- /wp:group --></main>
<!-- /wp:group -->