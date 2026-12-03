<?php
/**
 * Title: 404
 * Slug: hamon-studio/tpl-404
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Inserter: no
 * Description: Not found.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-pagehead"><!-- wp:group {"className":"hm-wrap hm-wrap--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--narrow"><!-- wp:paragraph {"className":"hm-eyebrow hm-eyebrow--dark"} -->
<p class="hm-eyebrow hm-eyebrow--dark"><?php echo esc_html( hamon_studio_t( 'e404_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"hm-pagetitle"} -->
<h1 class="wp-block-heading hm-pagetitle"><?php echo esc_html( hamon_studio_t( 'e404_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'e404_text' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-textlink"} -->
<p class="hm-textlink"><a href="/"><?php echo esc_html( hamon_studio_t( 'e404_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
