<?php
/**
 * Title: Front: the problem and the four season formats
 * Slug: jikai-audio/front-formats
 * Categories: jikai-audio
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: A 304px label column beside a two-tone title, the problem paragraph and a dark arrow disc, then one rounded grey panel holding four photo cards with dotted dividers, underlined serif titles and numerals 01 to 04.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--formats","anchor":"formats","layout":{"type":"default"}} -->
<section id="formats" class="wp-block-group alignfull ja-sec ja-sec--formats"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-head","layout":{"type":"default"}} -->
<div class="wp-block-group ja-head"><!-- wp:paragraph {"className":"ja-head__label"} -->
<p class="ja-head__label"><?php echo esc_html( jikai_audio_t( 'fm_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-head__main","layout":{"type":"default"}} -->
<div class="wp-block-group ja-head__main"><!-- wp:heading {"level":2,"className":"ja-h2 sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading ja-h2 sp-reveal sp-reveal--up"><?php echo esc_html( jikai_audio_t( 'fm_h_a' ) ); ?> <span class="ja-h2__b"><?php echo esc_html( jikai_audio_t( 'fm_h_b' ) ); ?></span></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-head__p"} -->
<p class="ja-head__p"><?php echo esc_html( jikai_audio_t( 'fm_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="ja-disc ja-disc--dark" href="<?php echo jikai_audio_url( '/seasons/' ); ?>" aria-label="<?php echo jikai_audio_a( 'fm_disc' ); ?>"><svg viewBox="0 0 22 22" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h15M12.5 5.5L18 11l-5.5 5.5"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-panel","layout":{"type":"default"}} -->
<div class="wp-block-group ja-panel"><!-- wp:html -->
<div class="ja-cards sp-stagger"><article class="ja-card sp-reveal sp-reveal--left"><a class="ja-card__img" href="<?php echo jikai_audio_url( '/seasons/#interview' ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo jikai_audio_img( 'p02.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p02' ); ?>" width="540" height="280" loading="eager"/></a><h3 class="ja-card__t"><a href="<?php echo jikai_audio_url( '/seasons/#interview' ); ?>"><?php echo esc_html( jikai_audio_t( 'fmt_1' ) ); ?></a></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'fm_c1' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'fm_c1_m' ) ); ?></p><p class="ja-card__n">01</p></article><article class="ja-card sp-reveal sp-reveal--left"><a class="ja-card__img" href="<?php echo jikai_audio_url( '/seasons/#roundtable' ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo jikai_audio_img( 'p03.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p03' ); ?>" width="540" height="280" loading="eager"/></a><h3 class="ja-card__t"><a href="<?php echo jikai_audio_url( '/seasons/#roundtable' ); ?>"><?php echo esc_html( jikai_audio_t( 'fmt_2' ) ); ?></a></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'fm_c2' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'fm_c2_m' ) ); ?></p><p class="ja-card__n">02</p></article><article class="ja-card sp-reveal sp-reveal--left"><a class="ja-card__img" href="<?php echo jikai_audio_url( '/seasons/#narrative' ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo jikai_audio_img( 'p04.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p04' ); ?>" width="540" height="280" loading="eager"/></a><h3 class="ja-card__t"><a href="<?php echo jikai_audio_url( '/seasons/#narrative' ); ?>"><?php echo esc_html( jikai_audio_t( 'fmt_3' ) ); ?></a></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'fm_c3' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'fm_c3_m' ) ); ?></p><p class="ja-card__n">03</p></article><article class="ja-card sp-reveal sp-reveal--left"><a class="ja-card__img" href="<?php echo jikai_audio_url( '/seasons/#field' ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo jikai_audio_img( 'p05.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p05' ); ?>" width="540" height="280" loading="eager"/></a><h3 class="ja-card__t"><a href="<?php echo jikai_audio_url( '/seasons/#field' ); ?>"><?php echo esc_html( jikai_audio_t( 'fmt_4' ) ); ?></a></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'fm_c4' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'fm_c4_m' ) ); ?></p><p class="ja-card__n">04</p></article></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
