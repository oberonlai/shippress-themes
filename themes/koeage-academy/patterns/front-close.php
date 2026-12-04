<?php
/**
 * Title: Front: close, a single way to join
 * Slug: koeage-academy/front-close
 * Categories: koeage-academy
 * Keywords: front page, call to action
 * Viewport Width: 1440
 * Inserter: no
 * Description: Grey band with a chevron, centred heading, one paragraph that walks through the four parts of joining, and one maroon button.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-close","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-close"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:html -->
<p class="ka-chevwrap"><?php echo koeage_academy_icon( 'chevron' ); ?></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"ka-h2"} -->
<h2 class="wp-block-heading ka-h2"><?php echo esc_html( koeage_academy_t( 'close_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ka-narr"} -->
<p class="ka-narr"><strong><?php echo esc_html( koeage_academy_t( 'close_1_b' ) ); ?></strong> <?php echo esc_html( koeage_academy_t( 'close_1' ) ); ?> <strong><?php echo esc_html( koeage_academy_t( 'close_2_b' ) ); ?></strong> <?php echo esc_html( koeage_academy_t( 'close_2' ) ); ?> <strong><?php echo esc_html( koeage_academy_t( 'close_3_b' ) ); ?></strong> <?php echo esc_html( koeage_academy_t( 'close_3' ) ); ?> <strong><?php echo esc_html( koeage_academy_t( 'close_4_b' ) ); ?></strong> <?php echo esc_html( koeage_academy_t( 'close_4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ka-btns ka-btns--c","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons ka-btns ka-btns--c"><!-- wp:button {"className":"ka-btn"} -->
<div class="wp-block-button ka-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo koeage_academy_url( '/apply/' ); ?>"><?php echo esc_html( koeage_academy_t( 'close_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
