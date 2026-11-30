<?php
/**
 * Title: Home: who the yard will take
 * Slug: kuren-college/front-entry
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Description: A mist band with a 4:5 sign-in photograph, five entry lines with square markers, hours, the address and two buttons.
 */
?>
<!-- wp:group {"className":"kc-entry","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-entry"><!-- wp:group {"className":"kc-in kc-entry__grid","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-entry__grid"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-photo--45"} -->
<figure class="wp-block-image size-full kc-photo kc-photo--45"><img src="<?php echo kuren_college_img( 'p13-sign-in.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p13' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"kc-entry__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-entry__text"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'en_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"kc-ticks","layout":{"type":"default"}} -->
<div class="wp-block-group kc-ticks"><!-- wp:paragraph {"className":"kc-tick"} -->
<p class="kc-tick"><?php echo esc_html( kuren_college_t( 'en_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-tick"} -->
<p class="kc-tick"><?php echo esc_html( kuren_college_t( 'en_l2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-tick"} -->
<p class="kc-tick"><?php echo esc_html( kuren_college_t( 'en_l3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-tick"} -->
<p class="kc-tick"><?php echo esc_html( kuren_college_t( 'en_l4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-tick"} -->
<p class="kc-tick"><?php echo esc_html( kuren_college_t( 'en_l5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:heading {"level":3,"className":"kc-h6"} -->
<h3 class="wp-block-heading kc-h6"><?php echo esc_html( kuren_college_t( 'en_hours_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:group {"className":"kc-hours","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hours"><!-- wp:paragraph {"className":"kc-body kc-small"} -->
<p class="kc-body kc-small"><?php echo esc_html( kuren_college_t( 'en_hours1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-body kc-small"} -->
<p class="kc-body kc-small"><?php echo esc_html( kuren_college_t( 'en_hours2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-body kc-small"} -->
<p class="kc-body kc-small"><?php echo esc_html( kuren_college_t( 'en_hours3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-body kc-small"} -->
<p class="kc-body kc-small"><?php echo esc_html( kuren_college_t( 'en_hours4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:heading {"level":3,"className":"kc-h6"} -->
<h3 class="wp-block-heading kc-h6"><?php echo esc_html( kuren_college_t( 'en_addr_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-body kc-small"} -->
<p class="kc-body kc-small"><?php echo esc_html( kuren_college_t( 'en_addr' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"kc-actions"} -->
<div class="wp-block-buttons kc-actions"><!-- wp:button {"className":"kc-btn"} -->
<div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo kuren_college_url( '/book/' ); ?>"><?php echo esc_html( kuren_college_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"kc-btn kc-btn--line"} -->
<div class="wp-block-button kc-btn kc-btn--line"><a class="wp-block-button__link wp-element-button" href="<?php echo kuren_college_url( '/contact/' ); ?>"><?php echo esc_html( kuren_college_t( 'en_ask' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
