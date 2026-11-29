<?php
/**
 * Title: Home: course pickup row
 * Slug: shako-training/front-courses
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Description: Pale green band with a scroll-snap row of four course cards and square pager dots.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"courses","className":"sh-sec sh-pickup","layout":{"type":"default"}} -->
<section id="courses" class="wp-block-group alignfull sh-sec sh-pickup"><!-- wp:group {"className":"sh-titlebox","layout":{"type":"default"}} -->
<div class="wp-block-group sh-titlebox"><!-- wp:heading {"level":2,"className":"sh-title"} -->
<h2 class="wp-block-heading sh-title"><?php echo esc_html( shako_training_t( 'courses_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-label"} -->
<p class="sh-label"><?php echo esc_html( shako_training_t( 'courses_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-pickup__row","layout":{"type":"default"}} -->
<div class="wp-block-group sh-pickup__row"><!-- wp:group {"className":"sh-card","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sh-card__img"} -->
<figure class="wp-block-image size-full sh-card__img"><img src="<?php echo shako_training_img( 'card-counterbalance.webp' ); ?>" alt="<?php echo esc_attr( shako_training_t( 'alt_p08' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"sh-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card__body"><!-- wp:heading {"level":3,"className":"sh-card__h"} -->
<h3 class="wp-block-heading sh-card__h"><?php echo esc_html( shako_training_t( 'c1_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-card__t"} -->
<p class="sh-card__t"><?php echo esc_html( shako_training_t( 'c1_t' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"sh-card__foot","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card__foot"><!-- wp:paragraph {"className":"sh-card__price"} -->
<p class="sh-card__price"><?php echo esc_html( shako_training_t( 'c1_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<a class="sh-card__go" href="<?php echo shako_training_url( '/courses/' ); ?>" aria-label="<?php echo esc_attr( shako_training_t( 'c1_aria' ) ); ?>"><svg class="sh-chev" viewBox="0 0 22 22" width="22" height="22" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="11" fill="currentColor"/><path d="M9 6.5l5 4.5-5 4.5" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-card","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sh-card__img"} -->
<figure class="wp-block-image size-full sh-card__img"><img src="<?php echo shako_training_img( 'card-reach.webp' ); ?>" alt="<?php echo esc_attr( shako_training_t( 'alt_p09' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"sh-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card__body"><!-- wp:heading {"level":3,"className":"sh-card__h"} -->
<h3 class="wp-block-heading sh-card__h"><?php echo esc_html( shako_training_t( 'c2_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-card__t"} -->
<p class="sh-card__t"><?php echo esc_html( shako_training_t( 'c2_t' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"sh-card__foot","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card__foot"><!-- wp:paragraph {"className":"sh-card__price"} -->
<p class="sh-card__price"><?php echo esc_html( shako_training_t( 'c2_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<a class="sh-card__go" href="<?php echo shako_training_url( '/courses/' ); ?>" aria-label="<?php echo esc_attr( shako_training_t( 'c2_aria' ) ); ?>"><svg class="sh-chev" viewBox="0 0 22 22" width="22" height="22" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="11" fill="currentColor"/><path d="M9 6.5l5 4.5-5 4.5" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-card","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sh-card__img"} -->
<figure class="wp-block-image size-full sh-card__img"><img src="<?php echo shako_training_img( 'card-stacker.webp' ); ?>" alt="<?php echo esc_attr( shako_training_t( 'alt_p10' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"sh-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card__body"><!-- wp:heading {"level":3,"className":"sh-card__h"} -->
<h3 class="wp-block-heading sh-card__h"><?php echo esc_html( shako_training_t( 'c3_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-card__t"} -->
<p class="sh-card__t"><?php echo esc_html( shako_training_t( 'c3_t' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"sh-card__foot","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card__foot"><!-- wp:paragraph {"className":"sh-card__price"} -->
<p class="sh-card__price"><?php echo esc_html( shako_training_t( 'c3_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<a class="sh-card__go" href="<?php echo shako_training_url( '/courses/' ); ?>" aria-label="<?php echo esc_attr( shako_training_t( 'c3_aria' ) ); ?>"><svg class="sh-chev" viewBox="0 0 22 22" width="22" height="22" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="11" fill="currentColor"/><path d="M9 6.5l5 4.5-5 4.5" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-card","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sh-card__img"} -->
<figure class="wp-block-image size-full sh-card__img"><img src="<?php echo shako_training_img( 'refresher.webp' ); ?>" alt="<?php echo esc_attr( shako_training_t( 'alt_p15' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"sh-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card__body"><!-- wp:heading {"level":3,"className":"sh-card__h"} -->
<h3 class="wp-block-heading sh-card__h"><?php echo esc_html( shako_training_t( 'c4_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-card__t"} -->
<p class="sh-card__t"><?php echo esc_html( shako_training_t( 'c4_t' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"sh-card__foot","layout":{"type":"default"}} -->
<div class="wp-block-group sh-card__foot"><!-- wp:paragraph {"className":"sh-card__price"} -->
<p class="sh-card__price"><?php echo esc_html( shako_training_t( 'c4_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<a class="sh-card__go" href="<?php echo shako_training_url( '/courses/' ); ?>" aria-label="<?php echo esc_attr( shako_training_t( 'c4_aria' ) ); ?>"><svg class="sh-chev" viewBox="0 0 22 22" width="22" height="22" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="11" fill="currentColor"/><path d="M9 6.5l5 4.5-5 4.5" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="sh-dots" aria-hidden="true"><i class="is-on"></i><i></i><i></i><i></i></div>
<!-- /wp:html -->

<!-- wp:buttons {"className":"sh-pickup__more"} -->
<div class="wp-block-buttons sh-pickup__more">
<!-- wp:button {"className":"sh-pill sh-pill--solid"} -->
<div class="wp-block-button sh-pill sh-pill--solid"><a class="wp-block-button__link wp-element-button" href="<?php echo shako_training_url( '/courses/' ); ?>"><?php echo esc_html( shako_training_t( 'courses_cta' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
