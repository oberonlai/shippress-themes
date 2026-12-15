<?php
/**
 * Title: Template: search
 * Slug: seiyaku-academy/tpl-search
 * Categories: seiyaku-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Search results.
 */
?>
<!-- wp:group {"className":"sy-sec sy-sec--white sy-pagehead","align":"full","tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-sec sy-sec--white sy-pagehead"><!-- wp:group {"className":"sy-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group sy-wrap"><!-- wp:group {"className":"sy-panel","layout":{"type":"default"}} -->
<div class="wp-block-group sy-panel"><!-- wp:paragraph {"className":"sy-chip sy-chip--light"} -->
<p class="sy-chip sy-chip--light"><?php echo esc_html( seiyaku_academy_t( 'k13348442' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sy-h1 sy-h1--inner"} -->
<h1 class="wp-block-heading sy-h1 sy-h1--inner"><?php echo esc_html( seiyaku_academy_t( 'k13348442' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-lead"} -->
<p class="sy-lead"><?php echo esc_html( seiyaku_academy_t( 'k1941e704' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-sec sy-sec--white","align":"full","tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-sec sy-sec--white"><!-- wp:group {"className":"sy-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group sy-wrap"><!-- wp:search {"label":"Search","buttonText":"Search"} /-->
<!-- wp:query {"queryId":2,"query":{"perPage":10,"postType":"post","inherit":true}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:post-title {"isLink":true,"level":2} /-->
<!-- wp:post-excerpt /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
