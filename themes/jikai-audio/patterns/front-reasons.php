<?php
/**
 * Title: Front: three reasons on an overlapping grey panel
 * Slug: jikai-audio/front-reasons
 * Categories: jikai-audio
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: A cool grey panel with 40px top corners that slides over the dark show index: the narrative on the left, three stacked photo reasons separated by hairlines on the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--reasons","anchor":"why","layout":{"type":"default"}} -->
<section id="why" class="wp-block-group alignfull ja-sec ja-sec--reasons"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-reasons","layout":{"type":"default"}} -->
<div class="wp-block-group ja-reasons"><!-- wp:group {"className":"ja-reasons__l","layout":{"type":"default"}} -->
<div class="wp-block-group ja-reasons__l"><!-- wp:paragraph {"className":"ja-eyebrow"} -->
<p class="ja-eyebrow"><?php echo esc_html( jikai_audio_t( 'rs_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ja-h2 sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading ja-h2 sp-reveal sp-reveal--up"><?php echo esc_html( jikai_audio_t( 'rs_h_a' ) ); ?> <span class="ja-h2__b"><?php echo esc_html( jikai_audio_t( 'rs_h_b' ) ); ?></span></h2>
<!-- /wp:heading --><!-- wp:html -->
<a class="ja-disc ja-disc--dark" href="<?php echo jikai_audio_url( '/about/' ); ?>" aria-label="<?php echo jikai_audio_a( 'rs_disc' ); ?>"><svg viewBox="0 0 22 22" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h15M12.5 5.5L18 11l-5.5 5.5"/></svg></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"ja-prose"} -->
<p class="ja-prose"><?php echo esc_html( jikai_audio_t( 'rs_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose"} -->
<p class="ja-prose"><?php echo esc_html( jikai_audio_t( 'rs_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="ja-reasons__r sp-stagger"><article class="ja-reason sp-reveal sp-reveal--left"><img src="<?php echo jikai_audio_img( 'p10.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p10' ); ?>" width="830" height="424" loading="eager"/><h3 class="ja-reason__t"><?php echo esc_html( jikai_audio_t( 'rs_1_t' ) ); ?></h3><p class="ja-reason__p"><?php echo esc_html( jikai_audio_t( 'rs_1_p' ) ); ?></p></article><article class="ja-reason sp-reveal sp-reveal--left"><img src="<?php echo jikai_audio_img( 'p11.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p11' ); ?>" width="830" height="424" loading="eager"/><h3 class="ja-reason__t"><?php echo esc_html( jikai_audio_t( 'rs_2_t' ) ); ?></h3><p class="ja-reason__p"><?php echo esc_html( jikai_audio_t( 'rs_2_p' ) ); ?></p></article><article class="ja-reason sp-reveal sp-reveal--left"><img src="<?php echo jikai_audio_img( 'p12.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p12' ); ?>" width="830" height="424" loading="eager"/><h3 class="ja-reason__t"><?php echo esc_html( jikai_audio_t( 'rs_3_t' ) ); ?></h3><p class="ja-reason__p"><?php echo esc_html( jikai_audio_t( 'rs_3_p' ) ); ?></p></article></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
