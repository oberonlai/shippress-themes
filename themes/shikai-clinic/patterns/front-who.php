<?php
/**
 * Title: Who reads it: giant word, photograph and ring figures
 * Slug: shikai-clinic/front-who
 * Categories: shikai-clinic
 * Keywords: eye clinic, first visit, ophthalmology
 * Viewport Width: 1440
 * Description: A giant light word over a tall photograph at the left edge, with three ring figures and three named doctors on the right.
 */
?>
<!-- wp:group {"className":"sk-sec sk-sec--who","tagName":"section","align":"full","anchor":"who","layout":{"type":"default"}} -->
<section id="who" class="wp-block-group alignfull sk-sec sk-sec--who"><!-- wp:group {"className":"sk-box","layout":{"type":"default"}} -->
<div class="wp-block-group sk-box"><!-- wp:heading {"level":2,"className":"sk-giant sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading sk-giant sp-reveal sp-reveal--up"><?php echo esc_html( shikai_clinic_t( 'who_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-who","layout":{"type":"default"}} -->
<div class="wp-block-group sk-who"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-photo sk-photo--who"} -->
<figure class="wp-block-image size-large sk-photo sk-photo--who"><img src="<?php echo shikai_clinic_img( 'p13-reading-images.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p13' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"sk-who__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-who__text sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"sk-lead"} -->
<h3 class="wp-block-heading sk-lead"><?php echo esc_html( shikai_clinic_t( 'who_lead' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":""} -->
<p class=""><?php echo esc_html( shikai_clinic_t( 'who_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":""} -->
<p class=""><?php echo esc_html( shikai_clinic_t( 'who_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sk-rings","layout":{"type":"default"}} -->
<div class="wp-block-group sk-rings"><!-- wp:group {"className":"sk-ring","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ring"><!-- wp:paragraph {"className":"sk-ring__l"} -->
<p class="sk-ring__l"><?php echo esc_html( shikai_clinic_t( 'ring1_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-ring__n sp-count"} -->
<p class="sk-ring__n sp-count">12</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-ring","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ring"><!-- wp:paragraph {"className":"sk-ring__l"} -->
<p class="sk-ring__l"><?php echo esc_html( shikai_clinic_t( 'ring2_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-ring__n sp-count"} -->
<p class="sk-ring__n sp-count">3</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-ring","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ring"><!-- wp:paragraph {"className":"sk-ring__l"} -->
<p class="sk-ring__l"><?php echo esc_html( shikai_clinic_t( 'ring3_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-ring__n sp-count"} -->
<p class="sk-ring__n sp-count">7</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-people","layout":{"type":"default"}} -->
<div class="wp-block-group sk-people"><!-- wp:group {"className":"sk-person","layout":{"type":"default"}} -->
<div class="wp-block-group sk-person"><!-- wp:paragraph {"className":"sk-person__n"} -->
<p class="sk-person__n"><?php echo esc_html( shikai_clinic_t( 'pe1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-person__r"} -->
<p class="sk-person__r"><?php echo esc_html( shikai_clinic_t( 'pe1_r' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-person__p"} -->
<p class="sk-person__p"><?php echo esc_html( shikai_clinic_t( 'pe1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-person","layout":{"type":"default"}} -->
<div class="wp-block-group sk-person"><!-- wp:paragraph {"className":"sk-person__n"} -->
<p class="sk-person__n"><?php echo esc_html( shikai_clinic_t( 'pe2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-person__r"} -->
<p class="sk-person__r"><?php echo esc_html( shikai_clinic_t( 'pe2_r' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-person__p"} -->
<p class="sk-person__p"><?php echo esc_html( shikai_clinic_t( 'pe2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-person","layout":{"type":"default"}} -->
<div class="wp-block-group sk-person"><!-- wp:paragraph {"className":"sk-person__n"} -->
<p class="sk-person__n"><?php echo esc_html( shikai_clinic_t( 'pe3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-person__r"} -->
<p class="sk-person__r"><?php echo esc_html( shikai_clinic_t( 'pe3_r' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-person__p"} -->
<p class="sk-person__p"><?php echo esc_html( shikai_clinic_t( 'pe3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"sk-btns"} -->
<div class="wp-block-buttons sk-btns"><!-- wp:button {"className":"sk-pill"} -->
<div class="wp-block-button sk-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo shikai_clinic_url( '/clinicians/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'who_b' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
