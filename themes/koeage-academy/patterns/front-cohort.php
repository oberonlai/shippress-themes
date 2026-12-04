<?php
/**
 * Title: Front: pick a cohort and the price card
 * Slug: koeage-academy/front-cohort
 * Categories: koeage-academy
 * Keywords: front page, price
 * Viewport Width: 1440
 * Inserter: no
 * Description: Grey band with two time options and two rectangle buttons on the left and, on the right, a price card with a deep header band, a white body with the cohort fee and a deep footer band.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-cohort","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-cohort"><!-- wp:group {"className":"ka-wrap ka-cohort__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-cohort__in"><!-- wp:group {"className":"ka-cohort__l","layout":{"type":"default"}} -->
<div class="wp-block-group ka-cohort__l"><!-- wp:html -->
<h2 class="wp-block-heading ka-h2 ka-h2--left"><?php echo esc_html( koeage_academy_t( 'cohort_h_1' ) ); ?> <em><?php echo esc_html( koeage_academy_t( 'cohort_h_em' ) ); ?></em>.</h2>
<!-- /wp:html --><!-- wp:html -->
<ul class="ka-bullets"><li><?php echo esc_html( koeage_academy_t( 'cohort_b1' ) ); ?></li><li><?php echo esc_html( koeage_academy_t( 'cohort_b2' ) ); ?></li></ul>
<!-- /wp:html --><!-- wp:buttons {"className":"ka-btns"} -->
<div class="wp-block-buttons ka-btns"><!-- wp:button {"className":"ka-btn ka-btn--sec"} -->
<div class="wp-block-button ka-btn ka-btn--sec"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/apply/?cohort=tuesday' ) ); ?>"><?php echo esc_html( koeage_academy_t( 'cohort_btn_tue' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"ka-btn"} -->
<div class="wp-block-button ka-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/apply/?cohort=saturday' ) ); ?>"><?php echo esc_html( koeage_academy_t( 'cohort_btn_sat' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-cohort__r","layout":{"type":"default"}} -->
<div class="wp-block-group ka-cohort__r"><!-- wp:group {"className":"ka-pcard","layout":{"type":"default"}} -->
<div class="wp-block-group ka-pcard"><!-- wp:paragraph {"className":"ka-pcard__h"} -->
<p class="ka-pcard__h"><?php echo esc_html( koeage_academy_t( 'card_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ka-pcard__b","layout":{"type":"default"}} -->
<div class="wp-block-group ka-pcard__b"><!-- wp:paragraph {"className":"ka-pcard__price"} -->
<p class="ka-pcard__price">€1,480</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ka-pcard__per"} -->
<p class="ka-pcard__per"><?php echo esc_html( koeage_academy_t( 'card_per' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ka-pcard__small"} -->
<p class="ka-pcard__small"><?php echo esc_html( koeage_academy_t( 'card_small' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ka-pcard__f"} -->
<p class="ka-pcard__f"><?php echo esc_html( koeage_academy_t( 'card_foot' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ka-textlink ka-textlink--c"} -->
<p class="ka-textlink ka-textlink--c"><a href="<?php echo koeage_academy_url( '/fees/' ); ?>"><?php echo esc_html( koeage_academy_t( 'card_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
