<?php
/**
 * Title: Home: framed window, solid panel and booking bar
 * Slug: toki-workshops/front-hero
 * Categories: toki-workshops
 * Keywords: hero, window
 * Viewport Width: 1440
 * Description: Night ground, a photo window inset 32px with four vermilion lines drawn to a pinned card, a solid vermilion panel holding the headline, and a booking bar of three cohorts with a pause disc.
 */
?>
<!-- wp:group {"className":"tk-hero","tagName":"section","align":"full","anchor":"top","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull tk-hero"><!-- wp:group {"className":"tk-stage tk-wide","layout":{"type":"default"}} -->
<div class="wp-block-group tk-stage tk-wide"><!-- wp:html -->
<div class="tk-win"><figure class="tk-slide tk-slide--1"><img src="<?php echo toki_workshops_img( 'p01.webp' ); ?>" alt="<?php echo toki_workshops_a( 'alt_p01' ); ?>" width="1279" height="542" fetchpriority="high"/></figure><figure class="tk-slide tk-slide--2" aria-hidden="true"><img src="<?php echo toki_workshops_img( 'p02.webp' ); ?>" alt="<?php echo toki_workshops_a( 'alt_p02' ); ?>" width="1279" height="542"/></figure><figure class="tk-slide tk-slide--3" aria-hidden="true"><img src="<?php echo toki_workshops_img( 'p03.webp' ); ?>" alt="<?php echo toki_workshops_a( 'alt_p03' ); ?>" width="1279" height="542"/></figure><svg class="tk-lines" viewBox="0 0 1376 584" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false"><path pathLength="1" d="M250 150 C330 100, 700 40, 1160 36"/><path pathLength="1" d="M340 186 C450 100, 760 50, 1160 36"/><path pathLength="1" d="M425 150 C560 86, 800 56, 1160 36"/><path pathLength="1" d="M495 168 C700 110, 900 60, 1160 36"/><circle class="tk-pin" cx="1160" cy="36" r="5"/></svg></div>
<!-- /wp:html --><!-- wp:group {"className":"tk-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-panel"><!-- wp:heading {"level":1,"className":"tk-h1"} -->
<h1 class="wp-block-heading tk-h1"><?php echo esc_html( toki_workshops_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:group {"className":"tk-panel__row","layout":{"type":"default"}} -->
<div class="wp-block-group tk-panel__row"><!-- wp:paragraph {"className":"tk-sub"} -->
<p class="tk-sub"><?php echo esc_html( toki_workshops_t( 'hero_sub' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="tk-arrow tk-arrow--solid" href="#dates" aria-label="<?php echo toki_workshops_a( 'hero_arrow' ); ?>"><?php echo toki_workshops_icon( 'arrow' ); ?></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-bar tk-wide","layout":{"type":"default"}} -->
<div class="wp-block-group tk-bar tk-wide"><!-- wp:html -->
<div class="tk-pager"><a class="tk-seg tk-seg--1" href="#dates"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'seg1_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'seg1_d' ) ); ?></span></a><a class="tk-seg tk-seg--2" href="#dates"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'seg2_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'seg2_d' ) ); ?></span></a><a class="tk-seg tk-seg--3" href="#dates"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'seg3_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'seg3_d' ) ); ?></span></a><button type="button" class="tk-pause" aria-pressed="false" aria-label="<?php echo toki_workshops_a( 'hero_pause' ); ?>"><span></span><span></span></button></div>
<!-- /wp:html --><!-- wp:group {"className":"tk-bar__r","layout":{"type":"default"}} -->
<div class="wp-block-group tk-bar__r"><!-- wp:paragraph {"className":"tk-price"} -->
<p class="tk-price"><?php echo esc_html( toki_workshops_t( 'hero_price' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"tk-bar__cta"} -->
<div class="wp-block-buttons tk-bar__cta"><!-- wp:button {"className":"tk-btn"} -->
<div class="wp-block-button tk-btn"><a class="wp-block-button__link wp-element-button" href="#enrol"><?php echo esc_html( toki_workshops_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
