<?php
/**
 * Title: Morning: five parts in prose chapters
 * Slug: shikai-clinic/front-morning
 * Categories: shikai-clinic
 * Keywords: eye clinic, first visit, ophthalmology
 * Viewport Width: 1440
 * Description: A mist band: heading and intro, a still-life photograph, four prose chapters in two columns and the 17:00 result line.
 */
?>
<!-- wp:group {"className":"sk-sec sk-sec--mist","tagName":"section","align":"full","anchor":"morning","layout":{"type":"default"}} -->
<section id="morning" class="wp-block-group alignfull sk-sec sk-sec--mist"><!-- wp:group {"className":"sk-box","layout":{"type":"default"}} -->
<div class="wp-block-group sk-box"><!-- wp:group {"className":"sk-morning__head","layout":{"type":"default"}} -->
<div class="wp-block-group sk-morning__head"><!-- wp:heading {"level":2,"className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( shikai_clinic_t( 'mo_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-morning__intro"} -->
<p class="sk-morning__intro"><?php echo esc_html( shikai_clinic_t( 'mo_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-photo sk-photo--32 sk-photo--wide"} -->
<figure class="wp-block-image size-large sk-photo sk-photo--32 sk-photo--wide"><img src="<?php echo shikai_clinic_img( 'p11-visit-kit.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p11' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"sk-chaps sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group sk-chaps sp-stagger"><!-- wp:group {"className":"sk-chap sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-chap sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sk-chap__time"} -->
<p class="sk-chap__time"><?php echo esc_html( shikai_clinic_t( 'ch1_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sk-chap__h"} -->
<h3 class="wp-block-heading sk-chap__h"><?php echo esc_html( shikai_clinic_t( 'ch1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-chap__p"} -->
<p class="sk-chap__p"><?php echo esc_html( shikai_clinic_t( 'ch1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-chap sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-chap sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sk-chap__time"} -->
<p class="sk-chap__time"><?php echo esc_html( shikai_clinic_t( 'ch2_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sk-chap__h"} -->
<h3 class="wp-block-heading sk-chap__h"><?php echo esc_html( shikai_clinic_t( 'ch2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-chap__p"} -->
<p class="sk-chap__p"><?php echo esc_html( shikai_clinic_t( 'ch2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-chap sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-chap sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sk-chap__time"} -->
<p class="sk-chap__time"><?php echo esc_html( shikai_clinic_t( 'ch3_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sk-chap__h"} -->
<h3 class="wp-block-heading sk-chap__h"><?php echo esc_html( shikai_clinic_t( 'ch3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-chap__p"} -->
<p class="sk-chap__p"><?php echo esc_html( shikai_clinic_t( 'ch3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-chap sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-chap sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sk-chap__time"} -->
<p class="sk-chap__time"><?php echo esc_html( shikai_clinic_t( 'ch4_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sk-chap__h"} -->
<h3 class="wp-block-heading sk-chap__h"><?php echo esc_html( shikai_clinic_t( 'ch4_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-chap__p"} -->
<p class="sk-chap__p"><?php echo esc_html( shikai_clinic_t( 'ch4_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-result","layout":{"type":"default"}} -->
<div class="wp-block-group sk-result"><!-- wp:paragraph {"className":""} -->
<p class=""><strong><?php echo esc_html( shikai_clinic_t( 'res_t' ) ); ?></strong> <?php echo esc_html( shikai_clinic_t( 'res_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"sk-btns"} -->
<div class="wp-block-buttons sk-btns"><!-- wp:button {"className":"sk-pill sk-pill--fill"} -->
<div class="wp-block-button sk-pill sk-pill--fill"><a class="wp-block-button__link wp-element-button" href="<?php echo shikai_clinic_url( '/first-visit/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'mo_b' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
