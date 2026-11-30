<?php
/**
 * Title: Case notes: three stories
 * Slug: shikai-clinic/front-notes
 * Categories: shikai-clinic
 * Keywords: eye clinic, first visit, ophthalmology
 * Viewport Width: 1440
 * Description: Three case-note cards with a thin top rule, photographs, a category, a title and a short excerpt.
 */
?>
<!-- wp:group {"className":"sk-sec sk-sec--notes","tagName":"section","align":"full","anchor":"notes","layout":{"type":"default"}} -->
<section id="notes" class="wp-block-group alignfull sk-sec sk-sec--notes"><!-- wp:group {"className":"sk-box","layout":{"type":"default"}} -->
<div class="wp-block-group sk-box"><!-- wp:heading {"level":2,"className":"sk-title sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading sk-title sp-reveal sp-reveal--up"><?php echo esc_html( shikai_clinic_t( 'nc_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"sk-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cards sp-stagger"><!-- wp:group {"className":"sk-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-photo sk-photo--32"} -->
<figure class="wp-block-image size-large sk-photo sk-photo--32"><img src="<?php echo shikai_clinic_img( 'p14-driver.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p14' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"sk-card__cat"} -->
<p class="sk-card__cat"><?php echo esc_html( shikai_clinic_t( 'nc1_c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sk-card__h"} -->
<h3 class="wp-block-heading sk-card__h"><a href="<?php echo shikai_clinic_url( '/halos-on-the-ring-road/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'nc1_h' ) ); ?></a></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-card__p"} -->
<p class="sk-card__p"><?php echo esc_html( shikai_clinic_t( 'nc1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-photo sk-photo--32"} -->
<figure class="wp-block-image size-large sk-photo sk-photo--32"><img src="<?php echo shikai_clinic_img( 'p15-talking.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p15' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"sk-card__cat"} -->
<p class="sk-card__cat"><?php echo esc_html( shikai_clinic_t( 'nc2_c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sk-card__h"} -->
<h3 class="wp-block-heading sk-card__h"><a href="<?php echo shikai_clinic_url( '/why-the-first-visit-takes-a-whole-morning/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'nc2_h' ) ); ?></a></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-card__p"} -->
<p class="sk-card__p"><?php echo esc_html( shikai_clinic_t( 'nc2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-photo sk-photo--32"} -->
<figure class="wp-block-image size-large sk-photo sk-photo--32"><img src="<?php echo shikai_clinic_img( 'p16-sisters.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p16' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"sk-card__cat"} -->
<p class="sk-card__cat"><?php echo esc_html( shikai_clinic_t( 'nc3_c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sk-card__h"} -->
<h3 class="wp-block-heading sk-card__h"><a href="<?php echo shikai_clinic_url( '/pressure-that-runs-in-the-family/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'nc3_h' ) ); ?></a></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-card__p"} -->
<p class="sk-card__p"><?php echo esc_html( shikai_clinic_t( 'nc3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"sk-btns"} -->
<div class="wp-block-buttons sk-btns"><!-- wp:button {"className":"sk-pill"} -->
<div class="wp-block-button sk-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo shikai_clinic_url( '/case-notes/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'nc_b' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
