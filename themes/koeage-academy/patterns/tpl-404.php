<?php
/**
 * Title: Template: not found
 * Slug: koeage-academy/tpl-404
 * Categories: koeage-academy
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Pale panel with a short message and a maroon button back to the home page.
 */
?>
<!-- wp:group {"tagName":"main","className":"ka-main","layout":{"type":"default"}} -->
<main class="wp-block-group ka-main"><!-- wp:group {"tagName":"section","align":"full","className":"ka-phead ka-phead--404","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-phead ka-phead--404"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:heading {"level":1,"className":"ka-h1"} -->
<h1 class="wp-block-heading ka-h1"><?php echo esc_html( koeage_academy_t( 'e404_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ka-lead"} -->
<p class="ka-lead"><?php echo esc_html( koeage_academy_t( 'e404_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ka-btns"} -->
<div class="wp-block-buttons ka-btns"><!-- wp:button {"className":"ka-btn"} -->
<div class="wp-block-button ka-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo koeage_academy_url( '/' ); ?>"><?php echo esc_html( koeage_academy_t( 'e404_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
