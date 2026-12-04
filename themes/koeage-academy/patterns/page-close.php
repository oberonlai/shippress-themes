<?php
/**
 * Title: Page: close line
 * Slug: koeage-academy/page-close
 * Categories: koeage-academy
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Grey band closing an inner page: a chevron, a one-line heading and the maroon discovery-call button.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-close ka-close--line","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-close ka-close--line"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:html -->
<p class="ka-chevwrap"><?php echo koeage_academy_icon( 'chevron' ); ?></p>
<!-- /wp:html -->
<!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--line"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--line"><?php echo esc_html( koeage_academy_t( 'close_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:buttons {"className":"ka-btns ka-btns--c","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons ka-btns ka-btns--c"><!-- wp:button {"className":"ka-btn"} -->
<div class="wp-block-button ka-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo koeage_academy_url( '/apply/' ); ?>"><?php echo esc_html( koeage_academy_t( 'close_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
