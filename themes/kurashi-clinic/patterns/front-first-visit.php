<?php
/**
 * Title: Home: first visit as timed prose beside a framed photo
 * Slug: kurashi-clinic/front-first-visit
 * Categories: kurashi-clinic
 * Keywords: clinic, first visit, process
 * Viewport Width: 1440
 * Description: A framed 4:3 photograph at the left; at the right a section word, one intro sentence and four timed passages separated by hairlines, ending with a booking button and the price line.
 */
?>
<!-- wp:group {"className":"kc-first","tagName":"section","anchor":"first-visit","align":"full","layout":{"type":"default"}} -->
<section id="first-visit" class="wp-block-group alignfull kc-first"><!-- wp:group {"className":"kc-first__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-first__in"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-frame"} -->
<figure class="wp-block-image size-full kc-frame"><img src="<?php echo kurashi_clinic_img( 'img-14.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img14' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"kc-first__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-first__text"><!-- wp:group {"className":"kc-wordhead kc-wordhead--left","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wordhead kc-wordhead--left"><!-- wp:heading {"className":"kc-word"} -->
<h2 class="wp-block-heading kc-word"><?php echo esc_html( kurashi_clinic_t( 'fv_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-wordsub"} -->
<p class="kc-wordsub"><?php echo esc_html( kurashi_clinic_t( 'fv_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"kc-first__intro"} -->
<p class="kc-first__intro"><?php echo esc_html( kurashi_clinic_t( 'fv_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"kc-passages sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group kc-passages sp-stagger"><!-- wp:group {"className":"kc-pass sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pass sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kc-pass__t"} -->
<p class="kc-pass__t"><?php echo esc_html( kurashi_clinic_t( 'fv_1_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( kurashi_clinic_t( 'fv_1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( kurashi_clinic_t( 'fv_1_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-pass sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pass sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kc-pass__t"} -->
<p class="kc-pass__t"><?php echo esc_html( kurashi_clinic_t( 'fv_2_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( kurashi_clinic_t( 'fv_2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( kurashi_clinic_t( 'fv_2_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-pass sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pass sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kc-pass__t"} -->
<p class="kc-pass__t"><?php echo esc_html( kurashi_clinic_t( 'fv_3_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( kurashi_clinic_t( 'fv_3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( kurashi_clinic_t( 'fv_3_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-pass sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pass sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kc-pass__t"} -->
<p class="kc-pass__t"><?php echo esc_html( kurashi_clinic_t( 'fv_4_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( kurashi_clinic_t( 'fv_4_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( kurashi_clinic_t( 'fv_4_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-first__foot","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group kc-first__foot"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"kc-btn"} -->
<div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo kurashi_clinic_url( '/book/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"kc-price"} -->
<p class="kc-price"><?php echo esc_html( kurashi_clinic_t( 'fv_price' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
