<?php
/**
 * Title: Home: split photo hero on a solid panel with a day timeline
 * Slug: kurashi-clinic/front-hero
 * Categories: kurashi-clinic
 * Keywords: clinic, occupational therapy, hero, kitchen bench
 * Viewport Width: 1440
 * Description: A kitchen-bench photograph fills the left 55% (slow parallax), the headline sits on a solid pale panel at the right, a solid slate "Today's rooms" box with an attached ink vertical tab is docked at the photo's foot, and a day timeline with a two-tone half rule closes the first screen.
 */
?>
<!-- wp:group {"className":"kc-hero","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-hero"><!-- wp:group {"className":"kc-hero__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo kurashi_clinic_img( 'img-01.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__panel"><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kurashi_clinic_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kc-h1"} -->
<h1 class="wp-block-heading kc-h1"><?php echo esc_html( kurashi_clinic_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-lede"} -->
<p class="kc-lede"><?php echo esc_html( kurashi_clinic_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"kc-actions","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group kc-actions"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"kc-btn"} -->
<div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo kurashi_clinic_url( '/book/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"kc-textlink"} -->
<p class="kc-textlink"><a href="#first-visit"><?php echo esc_html( kurashi_clinic_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="kc-box"><p class="kc-box__head"><svg class="kc-box__i" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><circle cx="8" cy="8" r="7.4" fill="none" stroke="#fff" stroke-width="1"/><path d="M8 7v4.5M8 4.5v1" stroke="#fff" stroke-width="1.2" fill="none"/></svg><span><?php echo esc_html( kurashi_clinic_t( 'box_title' ) ); ?></span><a class="kc-box__all" href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'box_all' ) ); ?></a></p><ul><li><a href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><span class="kc-box__t"><?php echo esc_html( kurashi_clinic_t( 'box_1_t' ) ); ?></span><span class="kc-box__what"><?php echo esc_html( kurashi_clinic_t( 'box_1_x' ) ); ?></span></a></li><li><a href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><span class="kc-box__t"><?php echo esc_html( kurashi_clinic_t( 'box_2_t' ) ); ?></span><span class="kc-box__what"><?php echo esc_html( kurashi_clinic_t( 'box_2_x' ) ); ?></span></a></li><li><a href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><span class="kc-box__t"><?php echo esc_html( kurashi_clinic_t( 'box_3_t' ) ); ?></span><span class="kc-box__what"><?php echo esc_html( kurashi_clinic_t( 'box_3_x' ) ); ?></span></a></li></ul></div>
<!-- /wp:html --><!-- wp:html -->
<div class="kc-tab" aria-hidden="true"><span class="kc-tab__l"><?php echo esc_html( kurashi_clinic_t( 'tab_label' ) ); ?></span><span class="kc-tab__line"></span></div>
<!-- /wp:html --></section>
<!-- /wp:group --><!-- wp:group {"className":"kc-day","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kc-day"><!-- wp:html -->
<div class="kc-half" aria-hidden="true"><span class="kc-half__l"></span><span class="kc-half__r"></span></div>
<div class="kc-day__in"><p class="kc-day__label"><?php echo esc_html( kurashi_clinic_t( 'day_label' ) ); ?></p><div class="kc-day__line" role="img" aria-label="<?php echo kurashi_clinic_a( 'day_aria' ); ?>"><span class="kc-day__rule"></span><span class="kc-day__lunch" style="left:52.63%;width:10.53%"></span><span class="kc-day__tick" style="left:0%"></span><span class="kc-day__tick" style="left:15.79%"></span><span class="kc-day__tick" style="left:36.84%"></span><span class="kc-day__tick" style="left:52.63%"></span><span class="kc-day__tick" style="left:68.42%"></span><span class="kc-day__tick" style="left:84.21%"></span><span class="kc-day__tick" style="left:100%"></span><span class="kc-day__time" style="left:0%">07:30</span><span class="kc-day__time kc-day__time--mid" style="left:15.79%">09:00</span><span class="kc-day__time kc-day__time--mid" style="left:36.84%">11:00</span><span class="kc-day__time kc-day__time--mid" style="left:52.63%">12:30</span><span class="kc-day__time kc-day__time--mid" style="left:68.42%">14:00</span><span class="kc-day__time kc-day__time--mid" style="left:84.21%">15:30</span><span class="kc-day__time" style="left:100%">17:00</span><span class="kc-day__bar" style="left:15.79%;width:15.79%"></span><span class="kc-day__bar" style="left:36.84%;width:10.53%"></span><span class="kc-day__bar" style="left:68.42%;width:15.79%"></span><span class="kc-day__seg" style="left:23.68%"><?php echo esc_html( kurashi_clinic_t( 'day_seg_1' ) ); ?></span><span class="kc-day__seg" style="left:42.1%"><?php echo esc_html( kurashi_clinic_t( 'day_seg_2' ) ); ?></span><span class="kc-day__seg kc-day__seg--lunch" style="left:57.9%"><?php echo esc_html( kurashi_clinic_t( 'day_lunch' ) ); ?></span><span class="kc-day__seg" style="left:76.3%"><?php echo esc_html( kurashi_clinic_t( 'day_seg_3' ) ); ?></span></div><p class="kc-day__hours"><?php echo esc_html( kurashi_clinic_t( 'day_hours' ) ); ?></p><ul class="kc-day__list" aria-hidden="true"><li><?php echo esc_html( kurashi_clinic_t( 'day_l_1' ) ); ?></li><li><?php echo esc_html( kurashi_clinic_t( 'day_l_2' ) ); ?></li><li><?php echo esc_html( kurashi_clinic_t( 'day_l_3' ) ); ?></li></ul></div>
<!-- /wp:html --></div>
<!-- /wp:group -->
