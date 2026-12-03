<?php
/**
 * Title: Front: commission call to action
 * Slug: moji-foundry/front-cta
 * Categories: moji-foundry
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: One inset dark rounded band with a large heading, one short paragraph and a pill pair. No form.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--cta","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-sec mj-sec--cta"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-cta mj-dark","layout":{"type":"default"}} -->
<div class="wp-block-group mj-cta mj-dark"><!-- wp:heading {"level":2,"className":"mj-cta__h"} -->
<h2 class="wp-block-heading mj-cta__h"><?php echo esc_html( moji_foundry_t( 'cta_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-cta__p"} -->
<p class="mj-cta__p"><?php echo esc_html( moji_foundry_t( 'cta_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"mj-cta__btns"} -->
<div class="wp-block-buttons mj-cta__btns"><!-- wp:button {"className":"mj-btn mj-btn--fill"} -->
<div class="wp-block-button mj-btn mj-btn--fill"><a class="wp-block-button__link wp-element-button" href="<?php echo moji_foundry_url( '/custom-type/#enquiry' ); ?>"><?php echo esc_html( moji_foundry_t( 'cta_btn1' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"mj-btn mj-btn--line is-style-outline"} -->
<div class="wp-block-button mj-btn mj-btn--line is-style-outline"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( moji_foundry_t( 'email_custom' ) ); ?>"><?php echo esc_html( moji_foundry_t( 'cta_btn2' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"mj-cta__mark"} -->
<p class="mj-cta__mark" aria-hidden="true">Mj</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
