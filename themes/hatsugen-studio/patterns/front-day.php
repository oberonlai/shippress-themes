<?php
/**
 * Title: Home: the rehearsal day with a sticky clock rail
 * Slug: hatsugen-studio/front-day
 * Categories: hatsugen-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Paper band: a sticky studio clock rail beside four programme cards (09:00 Briefing, 11:30 Camera run lit ON AIR, 14:00 Hot-seat, 16:00 Playback), each with a 1.6:1 photo flush left and a slot bar.
 */
?>
<!-- wp:group {"anchor":"day","tagName":"section","align":"full","className":"hs-sec hs-sec--paper","layout":{"type":"default"}} -->
<section id="day" class="wp-block-group alignfull hs-sec hs-sec--paper"><!-- wp:group {"className":"hs-in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in"><!-- wp:group {"className":"hs-head hs-head--paper","layout":{"type":"default"}} -->
<div class="wp-block-group hs-head hs-head--paper"><!-- wp:heading {"className":"hs-head__t"} -->
<h2 class="wp-block-heading hs-head__t"><?php echo esc_html( hatsugen_studio_t( 'day_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hs-head__sub"} -->
<p class="hs-head__sub"><?php echo esc_html( hatsugen_studio_t( 'day_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-day","layout":{"type":"default"}} -->
<div class="wp-block-group hs-day"><!-- wp:group {"className":"hs-rail hs-rail--sticky","layout":{"type":"default"}} -->
<div class="wp-block-group hs-rail hs-rail--sticky"><!-- wp:html -->
<a class="hs-rail__nav" href="#day"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M5 15l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg><span><?php echo esc_html( hatsugen_studio_t( 'rail_prev' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"hs-rail__date"} -->
<p class="hs-rail__date"><?php echo esc_html( hatsugen_studio_t( 'rail_date' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hs-rail__n sp-reveal sp-count"} -->
<p class="hs-rail__n sp-reveal sp-count">09</p>
<!-- /wp:paragraph --><!-- wp:html -->
<span class="hs-rail__dots" aria-hidden="true"><i></i><i></i></span>
<!-- /wp:html --><!-- wp:paragraph {"className":"hs-rail__n sp-reveal sp-count"} -->
<p class="hs-rail__n sp-reveal sp-count">00</p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="hs-rail__nav" href="#day"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M5 9l7 7 7-7" fill="none" stroke="currentColor" stroke-width="2"/></svg><span><?php echo esc_html( hatsugen_studio_t( 'rail_next' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-day__cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group hs-day__cards sp-stagger"><!-- wp:group {"className":"hs-pcard sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard sp-reveal sp-reveal--up"><!-- wp:group {"className":"hs-pcard__art","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__art"><!-- wp:image {"className":"hs-pcard__img"} -->
<figure class="wp-block-image hs-pcard__img"><img src="<?php echo hatsugen_studio_img( 'day-briefing.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p02' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-pcard__body","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__body"><!-- wp:group {"className":"hs-pcard__meta","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__meta"><!-- wp:paragraph {"className":"hs-pcard__hh sp-reveal sp-count"} -->
<p class="hs-pcard__hh sp-reveal sp-count">09</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hs-pcard__time"} -->
<p class="hs-pcard__time"><span class="hs-pcard__dot" aria-hidden="true"></span><?php echo esc_html( hatsugen_studio_t( 'day1_m' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:heading {"level":3,"className":"hs-pcard__t"} -->
<h3 class="wp-block-heading hs-pcard__t"><?php echo esc_html( hatsugen_studio_t( 'day1_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hs-pcard__p"} -->
<p class="hs-pcard__p"><?php echo esc_html( hatsugen_studio_t( 'day1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<a class="hs-slot" href="/booking/?format=camera-run"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'cta_book' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-pcard sp-reveal sp-reveal--up hs-pcard--lit","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard sp-reveal sp-reveal--up hs-pcard--lit"><!-- wp:group {"className":"hs-pcard__art","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__art"><!-- wp:image {"className":"hs-pcard__img"} -->
<figure class="wp-block-image hs-pcard__img"><img src="<?php echo hatsugen_studio_img( 'day-camera.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p03' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"hs-tag"} -->
<p class="hs-tag"><?php echo esc_html( hatsugen_studio_t( 'tag_onair' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-pcard__body","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__body"><!-- wp:group {"className":"hs-pcard__meta","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__meta"><!-- wp:paragraph {"className":"hs-pcard__hh sp-reveal sp-count"} -->
<p class="hs-pcard__hh sp-reveal sp-count">11</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hs-pcard__time"} -->
<p class="hs-pcard__time"><span class="hs-pcard__dot" aria-hidden="true"></span><?php echo esc_html( hatsugen_studio_t( 'day2_m' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:heading {"level":3,"className":"hs-pcard__t"} -->
<h3 class="wp-block-heading hs-pcard__t"><?php echo esc_html( hatsugen_studio_t( 'day2_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hs-pcard__p"} -->
<p class="hs-pcard__p"><?php echo esc_html( hatsugen_studio_t( 'day2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<a class="hs-slot" href="/booking/?format=camera-run"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'cta_book' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-pcard sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard sp-reveal sp-reveal--up"><!-- wp:group {"className":"hs-pcard__art","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__art"><!-- wp:image {"className":"hs-pcard__img"} -->
<figure class="wp-block-image hs-pcard__img"><img src="<?php echo hatsugen_studio_img( 'day-hotseat.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-pcard__body","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__body"><!-- wp:group {"className":"hs-pcard__meta","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__meta"><!-- wp:paragraph {"className":"hs-pcard__hh sp-reveal sp-count"} -->
<p class="hs-pcard__hh sp-reveal sp-count">14</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hs-pcard__time"} -->
<p class="hs-pcard__time"><span class="hs-pcard__dot" aria-hidden="true"></span><?php echo esc_html( hatsugen_studio_t( 'day3_m' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:heading {"level":3,"className":"hs-pcard__t"} -->
<h3 class="wp-block-heading hs-pcard__t"><?php echo esc_html( hatsugen_studio_t( 'day3_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hs-pcard__p"} -->
<p class="hs-pcard__p"><?php echo esc_html( hatsugen_studio_t( 'day3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<a class="hs-slot" href="/booking/?format=hot-seat"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'cta_book' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-pcard sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard sp-reveal sp-reveal--up"><!-- wp:group {"className":"hs-pcard__art","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__art"><!-- wp:image {"className":"hs-pcard__img"} -->
<figure class="wp-block-image hs-pcard__img"><img src="<?php echo hatsugen_studio_img( 'day-playback.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p05' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-pcard__body","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__body"><!-- wp:group {"className":"hs-pcard__meta","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pcard__meta"><!-- wp:paragraph {"className":"hs-pcard__hh sp-reveal sp-count"} -->
<p class="hs-pcard__hh sp-reveal sp-count">16</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hs-pcard__time"} -->
<p class="hs-pcard__time"><span class="hs-pcard__dot" aria-hidden="true"></span><?php echo esc_html( hatsugen_studio_t( 'day4_m' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:heading {"level":3,"className":"hs-pcard__t"} -->
<h3 class="wp-block-heading hs-pcard__t"><?php echo esc_html( hatsugen_studio_t( 'day4_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hs-pcard__p"} -->
<p class="hs-pcard__p"><?php echo esc_html( hatsugen_studio_t( 'day4_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<a class="hs-slot" href="/booking/?format=playback-review"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'cta_book' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
