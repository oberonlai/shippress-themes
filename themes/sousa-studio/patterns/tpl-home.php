<?php
/**
 * Title: Template: journal (posts page)
 * Slug: sousa-studio/tpl-home
 * Categories: sousa-studio
 * Keywords: page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Journal: two-tone word, category rail and post tiles.
 */
?>
<!-- wp:group {"tagName":"main","className":"ss-main","layout":{"type":"default"}} -->
<main class="wp-block-group ss-main"><!-- wp:group {"tagName":"section","align":"full","className":"ss-t2 ss-t2--night","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ss-t2 ss-t2--night"><!-- wp:group {"className":"ss-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ss-wrap"><!-- wp:heading {"level":1,"className":"ss-giant ss-giant--page"} -->
<h1 class="wp-block-heading ss-giant ss-giant--page"><span class="ss-giant__1"><?php echo esc_html( sousa_studio_t( 'xa4704fd3' ) ); ?></span> <span class="ss-giant__2"><?php echo esc_html( sousa_studio_t( 'xfb9141b4' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:html -->
<div class="ss-res ss-t2__grid"><nav class="ss-rail" aria-label="<?php echo sousa_studio_a( 'xa0f213f0' ); ?>"><ul><li class="is-active"><span class="ss-dot" aria-hidden="true"></span><a href="<?php echo sousa_studio_url( '/journal/' ); ?>" aria-current="true"><?php echo esc_html( sousa_studio_t( 'x67bfaf2f' ) ); ?></a></li><li><a href="<?php echo sousa_studio_url( '/category/practice/' ); ?>"><?php echo esc_html( sousa_studio_t( 'x8c004d7e' ) ); ?></a></li><li><a href="<?php echo sousa_studio_url( '/category/cases/' ); ?>"><?php echo esc_html( sousa_studio_t( 'xb1f0b866' ) ); ?></a></li><li><a href="<?php echo sousa_studio_url( '/category/studio/' ); ?>"><?php echo esc_html( sousa_studio_t( 'x8bc227fe' ) ); ?></a></li></ul></nav><div class="ss-t2__lead"><p><?php echo esc_html( sousa_studio_t( 'xd0f5d593' ) ); ?></p></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ss-sec ss-jsec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ss-sec ss-jsec"><!-- wp:group {"className":"ss-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ss-wrap"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ss-jq","layout":{"type":"default"}} -->
<div class="wp-block-query ss-jq"><!-- wp:post-template {"className":"ss-jgrid","layout":{"type":"grid","columnCount":2}} -->
<!-- wp:group {"className":"ss-jtile","layout":{"type":"default"}} -->
<div class="wp-block-group ss-jtile"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"ss-jtile__img"} /--><!-- wp:group {"className":"ss-tile__cap ss-jtile__cap","layout":{"type":"default"}} -->
<div class="wp-block-group ss-tile__cap ss-jtile__cap"><!-- wp:post-title {"isLink":true,"level":3,"className":"ss-tile__l1"} /--><!-- wp:post-date {"className":"ss-tile__l2"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --><!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /--><!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
