<?php
/**
 * Title: Home: split-photo hero with clock rail and format card row
 * Slug: hatsugen-studio/front-hero
 * Categories: hatsugen-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink solid panel at the left with the studio clock rail, the studio name and one CTA; low-key studio photo at the right with a slow parallax drift; four format cards with slot bars along the foot, the lead one tagged ON AIR.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-hero"><!-- wp:group {"className":"hs-hero__split","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hero__split"><!-- wp:group {"className":"hs-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hero__panel"><!-- wp:group {"className":"hs-rail hs-rail--hero","layout":{"type":"default"}} -->
<div class="wp-block-group hs-rail hs-rail--hero"><!-- wp:html -->
<a class="hs-rail__nav" href="#day"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M5 15l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg><span><?php echo esc_html( hatsugen_studio_t( 'rail_prev' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"hs-rail__date"} -->
<p class="hs-rail__date"><?php echo esc_html( hatsugen_studio_t( 'rail_date' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hs-rail__n"} -->
<p class="hs-rail__n">09</p>
<!-- /wp:paragraph --><!-- wp:html -->
<span class="hs-rail__dots" aria-hidden="true"><i></i><i></i></span>
<!-- /wp:html --><!-- wp:paragraph {"className":"hs-rail__n"} -->
<p class="hs-rail__n">00</p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="hs-rail__nav" href="#day"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M5 9l7 7 7-7" fill="none" stroke="currentColor" stroke-width="2"/></svg><span><?php echo esc_html( hatsugen_studio_t( 'rail_next' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hero__text"><!-- wp:paragraph {"className":"hs-eyebrow"} -->
<p class="hs-eyebrow"><?php echo esc_html( hatsugen_studio_t( 'hero_eyebrow' ) ); ?> <span><?php echo esc_html( hatsugen_studio_t( 'hero_eyebrow_sub' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"hs-h1"} -->
<h1 class="wp-block-heading hs-h1"><?php echo esc_html( hatsugen_studio_t( 'hero_h1_a' ) ); ?><em><?php echo esc_html( hatsugen_studio_t( 'hero_h1_b' ) ); ?></em></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hs-lead"} -->
<p class="hs-lead"><?php echo esc_html( hatsugen_studio_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"hs-hero__acts","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hero__acts"><!-- wp:buttons {"className":"hs-btns"} -->
<div class="wp-block-buttons hs-btns"><!-- wp:button {"className":"hs-btn hs-btn--paper"} -->
<div class="wp-block-button hs-btn hs-btn--paper"><a class="wp-block-button__link wp-element-button" href="/booking/"><?php echo esc_html( hatsugen_studio_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"hs-dotlink"} -->
<p class="hs-dotlink"><a href="#day"><?php echo esc_html( hatsugen_studio_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-hero__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hero__photo sp-parallax"><!-- wp:image {"className":"hs-hero__img"} -->
<figure class="wp-block-image hs-hero__img"><img src="<?php echo hatsugen_studio_img( 'hero-studio.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-hero__cards","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hero__cards"><!-- wp:group {"className":"hs-cards","layout":{"type":"default"}} -->
<div class="wp-block-group hs-cards"><!-- wp:group {"className":"hs-hcard hs-hcard--lit","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hcard hs-hcard--lit"><!-- wp:image {"className":"hs-hcard__img"} -->
<figure class="wp-block-image hs-hcard__img"><img src="<?php echo hatsugen_studio_img( 'thumb-clapper.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"hs-tag"} -->
<p class="hs-tag"><?php echo esc_html( hatsugen_studio_t( 'tag_onair' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"hs-hcard__body","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hcard__body"><!-- wp:paragraph {"className":"hs-hcard__time"} -->
<p class="hs-hcard__time"><?php echo esc_html( hatsugen_studio_t( 'hc1_m' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"hs-hcard__t"} -->
<h3 class="wp-block-heading hs-hcard__t"><?php echo esc_html( hatsugen_studio_t( 'hc1_t' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:html -->
<a class="hs-slot hs-slot--compact" href="/booking/?format=camera-run"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book_short' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'slot_go_short' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-hcard","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hcard"><!-- wp:image {"className":"hs-hcard__img"} -->
<figure class="wp-block-image hs-hcard__img"><img src="<?php echo hatsugen_studio_img( 'thumb-cards.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p08' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"hs-hcard__body","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hcard__body"><!-- wp:paragraph {"className":"hs-hcard__time"} -->
<p class="hs-hcard__time"><?php echo esc_html( hatsugen_studio_t( 'hc2_m' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"hs-hcard__t"} -->
<h3 class="wp-block-heading hs-hcard__t"><?php echo esc_html( hatsugen_studio_t( 'hc2_t' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:html -->
<a class="hs-slot hs-slot--compact" href="/booking/?format=hot-seat"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book_short' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'slot_go_short' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-hcard","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hcard"><!-- wp:image {"className":"hs-hcard__img"} -->
<figure class="wp-block-image hs-hcard__img"><img src="<?php echo hatsugen_studio_img( 'thumb-notes.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p09' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"hs-hcard__body","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hcard__body"><!-- wp:paragraph {"className":"hs-hcard__time"} -->
<p class="hs-hcard__time"><?php echo esc_html( hatsugen_studio_t( 'hc3_m' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"hs-hcard__t"} -->
<h3 class="wp-block-heading hs-hcard__t"><?php echo esc_html( hatsugen_studio_t( 'hc3_t' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:html -->
<a class="hs-slot hs-slot--compact" href="/booking/?format=results-day"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book_short' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'slot_go_short' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-hcard","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hcard"><!-- wp:image {"className":"hs-hcard__img"} -->
<figure class="wp-block-image hs-hcard__img"><img src="<?php echo hatsugen_studio_img( 'thumb-headphones.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p10' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"hs-hcard__body","layout":{"type":"default"}} -->
<div class="wp-block-group hs-hcard__body"><!-- wp:paragraph {"className":"hs-hcard__time"} -->
<p class="hs-hcard__time"><?php echo esc_html( hatsugen_studio_t( 'hc4_m' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"hs-hcard__t"} -->
<h3 class="wp-block-heading hs-hcard__t"><?php echo esc_html( hatsugen_studio_t( 'hc4_t' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:html -->
<a class="hs-slot hs-slot--compact" href="/booking/?format=playback-review"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book_short' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'slot_go_short' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
