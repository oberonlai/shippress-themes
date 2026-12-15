<?php
/**
 * Title: Page: about
 * Slug: hatsugen-studio/page-about
 * Categories: hatsugen-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: About: studio story, room tiles band, parallax principle band, slot bar.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-sec hs-sec--ink hs-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-sec hs-sec--ink hs-phead"><!-- wp:group {"className":"hs-in hs-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in hs-phead__in"><!-- wp:group {"className":"hs-rail hs-rail--mini","layout":{"type":"default"}} -->
<div class="wp-block-group hs-rail hs-rail--mini"><!-- wp:html -->
<a class="hs-rail__nav" href="/"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M5 15l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg><span><?php echo esc_html( hatsugen_studio_t( 'pg_home' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"hs-rail__date"} -->
<p class="hs-rail__date"><?php echo esc_html( hatsugen_studio_t( 'pg_about' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hs-rail__n"} -->
<p class="hs-rail__n">08</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<span class="hs-rail__dots" aria-hidden="true"><i></i><i></i></span>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"hs-rail__n"} -->
<p class="hs-rail__n">30</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<a class="hs-rail__nav" href="/formats/"><span><?php echo esc_html( hatsugen_studio_t( 'pg_formats' ) ); ?></span><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M5 9l7 7 7-7" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hs-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group hs-phead__text"><!-- wp:paragraph {"className":"hs-eyebrow"} -->
<p class="hs-eyebrow"><?php echo esc_html( hatsugen_studio_t( 'p_about_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"hs-h1 hs-h1--page"} -->
<h1 class="wp-block-heading hs-h1 hs-h1--page"><?php echo esc_html( hatsugen_studio_t( 'p_about_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-lead hs-phead__lead"} -->
<p class="hs-lead hs-phead__lead"><?php echo esc_html( hatsugen_studio_t( 'p_about_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"hs-sec hs-sec--paper","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-sec hs-sec--paper"><!-- wp:group {"className":"hs-in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in"><!-- wp:group {"className":"hs-why","layout":{"type":"default"}} -->
<div class="wp-block-group hs-why"><!-- wp:group {"className":"hs-why__t","layout":{"type":"default"}} -->
<div class="wp-block-group hs-why__t"><!-- wp:heading {"className":"hs-sub-h hs-sub-h--paper"} -->
<h2 class="wp-block-heading hs-sub-h hs-sub-h--paper"><?php echo esc_html( hatsugen_studio_t( 'p_about_1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-prose"} -->
<p class="hs-prose"><?php echo esc_html( hatsugen_studio_t( 'p_about_1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hs-why__fig","layout":{"type":"default"}} -->
<div class="wp-block-group hs-why__fig"><!-- wp:image {"className":"hs-why__img"} -->
<figure class="wp-block-image hs-why__img"><img src="<?php echo hatsugen_studio_img( 'hero-studio.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"hs-sec hs-sec--band","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-sec hs-sec--band"><!-- wp:group {"className":"hs-in hs-in--wide","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in hs-in--wide"><!-- wp:group {"className":"hs-head hs-head--dark","layout":{"type":"default"}} -->
<div class="wp-block-group hs-head hs-head--dark"><!-- wp:heading {"className":"hs-head__t"} -->
<h2 class="wp-block-heading hs-head__t"><?php echo esc_html( hatsugen_studio_t( 'rooms_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-head__sub"} -->
<p class="hs-head__sub"><?php echo esc_html( hatsugen_studio_t( 'rooms_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hs-tiles-wrap hs-tiles-wrap--four sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hs-tiles-wrap hs-tiles-wrap--four sp-reveal sp-reveal--up"><!-- wp:html -->
<div class="hs-tiles hs-tiles--four" role="list"><figure class="hs-tile" id="room-1"><img src="<?php echo hatsugen_studio_img( 'why-lapel.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p06' ); ?>" loading="lazy"/><figcaption><strong><?php echo esc_html( hatsugen_studio_t( 'room1_n' ) ); ?></strong><span><?php echo esc_html( hatsugen_studio_t( 'room1_r' ) ); ?></span></figcaption></figure><figure class="hs-tile" id="room-2"><img src="<?php echo hatsugen_studio_img( 'room-control.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p17' ); ?>" loading="lazy"/><figcaption><strong><?php echo esc_html( hatsugen_studio_t( 'room2_n' ) ); ?></strong><span><?php echo esc_html( hatsugen_studio_t( 'room2_r' ) ); ?></span></figcaption></figure><figure class="hs-tile" id="room-3"><img src="<?php echo hatsugen_studio_img( 'day-briefing.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p02' ); ?>" loading="lazy"/><figcaption><strong><?php echo esc_html( hatsugen_studio_t( 'room3_n' ) ); ?></strong><span><?php echo esc_html( hatsugen_studio_t( 'room3_r' ) ); ?></span></figcaption></figure><figure class="hs-tile" id="room-4"><img src="<?php echo hatsugen_studio_img( 'day-playback.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p05' ); ?>" loading="lazy"/><figcaption><strong><?php echo esc_html( hatsugen_studio_t( 'room4_n' ) ); ?></strong><span><?php echo esc_html( hatsugen_studio_t( 'room4_r' ) ); ?></span></figcaption></figure></div>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hs-in hs-coaches__intro","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in hs-coaches__intro"><!-- wp:heading {"level":3,"className":"hs-sub-h"} -->
<h3 class="wp-block-heading hs-sub-h"><?php echo esc_html( hatsugen_studio_t( 'p_about_2_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-prose hs-prose--dark"} -->
<p class="hs-prose hs-prose--dark"><?php echo esc_html( hatsugen_studio_t( 'p_about_2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"hs-ctrl hs-ctrl--tall","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-ctrl hs-ctrl--tall"><!-- wp:group {"className":"hs-ctrl__bg sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group hs-ctrl__bg sp-parallax"><!-- wp:image {"className":"hs-ctrl__img"} -->
<figure class="wp-block-image hs-ctrl__img"><img src="<?php echo hatsugen_studio_img( 'story-stage.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p18' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hs-ctrl__fg","layout":{"type":"default"}} -->
<div class="wp-block-group hs-ctrl__fg"><!-- wp:group {"className":"hs-ctrl__card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hs-ctrl__card sp-reveal sp-reveal--up"><!-- wp:heading {"className":"hs-ctrl__t"} -->
<h2 class="wp-block-heading hs-ctrl__t"><?php echo esc_html( hatsugen_studio_t( 'p_about_3_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-ctrl__q"} -->
<p class="hs-ctrl__q"><?php echo esc_html( hatsugen_studio_t( 'p_about_3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"hs-sec hs-sec--paper hs-sec--cta","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-sec hs-sec--paper hs-sec--cta"><!-- wp:group {"className":"hs-in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in"><!-- wp:group {"className":"hs-fees__cta","layout":{"type":"default"}} -->
<div class="wp-block-group hs-fees__cta"><!-- wp:html -->
<a class="hs-slot" href="/booking/"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'cta_book' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
