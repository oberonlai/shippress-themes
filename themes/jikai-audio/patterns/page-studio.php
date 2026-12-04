<?php
/**
 * Title: Page: Studio
 * Slug: jikai-audio/page-studio
 * Categories: jikai-audio
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Studio inner page: inner head with a parallax photograph of empty Room A and ring medallions, a rounded four-card panel (Room A, Room B, control room, field kit), a row for each space and the visiting hours with a photograph.
 */
?>
<!-- wp:group {"align":"full","className":"ja-ihead","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ja-ihead"><!-- wp:group {"className":"ja-ihead__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ja-ihead__fig"} -->
<figure class="wp-block-image size-full ja-ihead__fig"><img src="<?php echo jikai_audio_img( 'p15.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p15' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-ihead__row","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__row"><!-- wp:group {"className":"ja-ihead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__panel"><!-- wp:paragraph {"className":"ja-ihead__eyebrow"} -->
<p class="ja-ihead__eyebrow"><?php echo esc_html( jikai_audio_t( 'nav_studio' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ja-ihead__h1"} -->
<h1 class="wp-block-heading ja-ihead__h1"><span class="ja-l1"><?php echo esc_html( jikai_audio_t( 'sd_h_a' ) ); ?></span> <span class="ja-l2"><?php echo esc_html( jikai_audio_t( 'sd_h_b' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-ihead__lede"} -->
<p class="ja-ihead__lede"><?php echo esc_html( jikai_audio_t( 'sd_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-ihead__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__bar"><!-- wp:html -->
<div class="ja-rings ja-rings--ih"><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'sd_r1_l' ) ); ?></p><p class="ja-ring__n sp-count">2</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'sd_r1_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'sd_r2_l' ) ); ?></p><p class="ja-ring__n sp-count">6</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'sd_r2_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'sd_r3_l' ) ); ?></p><p class="ja-ring__n sp-count">1</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'sd_r3_u' ) ); ?></p></div></div><p class="ja-ihead__note"><?php echo esc_html( jikai_audio_t( 'sd_note' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--inner ja-sec--first","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec ja-sec--inner ja-sec--first"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-head","layout":{"type":"default"}} -->
<div class="wp-block-group ja-head"><!-- wp:paragraph {"className":"ja-head__label"} -->
<p class="ja-head__label"><?php echo esc_html( jikai_audio_t( 'sd_pl' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-head__main","layout":{"type":"default"}} -->
<div class="wp-block-group ja-head__main"><!-- wp:heading {"level":2,"className":"ja-h2"} -->
<h2 class="wp-block-heading ja-h2"><?php echo esc_html( jikai_audio_t( 'sd_ph_a' ) ); ?> <span class="ja-h2__b"><?php echo esc_html( jikai_audio_t( 'sd_ph_b' ) ); ?></span></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-panel","layout":{"type":"default"}} -->
<div class="wp-block-group ja-panel"><!-- wp:html -->
<div class="ja-cards ja-cards--static"><article class="ja-card"><span class="ja-card__img"><img src="<?php echo jikai_audio_img( 'p12.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p12' ); ?>" width="540" height="280" loading="eager"/></span><h3 class="ja-card__t"><a href="<?php echo jikai_audio_url( '/studio/#room-a' ); ?>"><?php echo esc_html( jikai_audio_t( 'sd_s1_h' ) ); ?></a></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'sd_s1_c' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'sd_s1_m' ) ); ?></p><p class="ja-card__n">01</p></article><article class="ja-card"><span class="ja-card__img"><img src="<?php echo jikai_audio_img( 'p04.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p04' ); ?>" width="540" height="280" loading="eager"/></span><h3 class="ja-card__t"><a href="<?php echo jikai_audio_url( '/studio/#room-b' ); ?>"><?php echo esc_html( jikai_audio_t( 'sd_s2_h' ) ); ?></a></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'sd_s2_c' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'sd_s2_m' ) ); ?></p><p class="ja-card__n">02</p></article><article class="ja-card"><span class="ja-card__img"><img src="<?php echo jikai_audio_img( 'p06.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p06' ); ?>" width="540" height="280" loading="eager"/></span><h3 class="ja-card__t"><a href="<?php echo jikai_audio_url( '/studio/#control-room' ); ?>"><?php echo esc_html( jikai_audio_t( 'sd_s3_h' ) ); ?></a></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'sd_s3_c' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'sd_s3_m' ) ); ?></p><p class="ja-card__n">03</p></article><article class="ja-card"><span class="ja-card__img"><img src="<?php echo jikai_audio_img( 'p05.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p05' ); ?>" width="540" height="280" loading="eager"/></span><h3 class="ja-card__t"><a href="<?php echo jikai_audio_url( '/studio/#field-kit' ); ?>"><?php echo esc_html( jikai_audio_t( 'sd_s4_h' ) ); ?></a></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'sd_s4_c' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'sd_s4_m' ) ); ?></p><p class="ja-card__n">04</p></article></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--rows","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec ja-sec--rows"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-row ja-row--step","anchor":"room-a","layout":{"type":"default"}} -->
<div id="room-a" class="wp-block-group ja-row ja-row--step"><!-- wp:paragraph {"className":"ja-row__l"} -->
<p class="ja-row__l"><?php echo esc_html( jikai_audio_t( 'sd_s1_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row__m"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'sd_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s1_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s1_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-row ja-row--step","anchor":"room-b","layout":{"type":"default"}} -->
<div id="room-b" class="wp-block-group ja-row ja-row--step"><!-- wp:paragraph {"className":"ja-row__l"} -->
<p class="ja-row__l"><?php echo esc_html( jikai_audio_t( 'sd_s2_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row__m"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'sd_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s2_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-row ja-row--step","anchor":"control-room","layout":{"type":"default"}} -->
<div id="control-room" class="wp-block-group ja-row ja-row--step"><!-- wp:paragraph {"className":"ja-row__l"} -->
<p class="ja-row__l"><?php echo esc_html( jikai_audio_t( 'sd_s3_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row__m"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'sd_s3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s3_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s3_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-row ja-row--step","anchor":"field-kit","layout":{"type":"default"}} -->
<div id="field-kit" class="wp-block-group ja-row ja-row--step"><!-- wp:paragraph {"className":"ja-row__l"} -->
<p class="ja-row__l"><?php echo esc_html( jikai_audio_t( 'sd_s4_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row__m"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'sd_s4_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s4_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s4_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-row ja-row--step","anchor":"visit","layout":{"type":"default"}} -->
<div id="visit" class="wp-block-group ja-row ja-row--step"><!-- wp:paragraph {"className":"ja-row__l"} -->
<p class="ja-row__l"><?php echo esc_html( jikai_audio_t( 'sd_s5_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row__m"><!-- wp:group {"className":"ja-split","layout":{"type":"default"}} -->
<div class="wp-block-group ja-split"><!-- wp:group {"className":"ja-split__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ja-split__tx"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'sd_s5_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s5_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s5_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'sd_s5_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-split__fig","layout":{"type":"default"}} -->
<div class="wp-block-group ja-split__fig"><!-- wp:html -->
<figure class="ja-row__fig"><img src="<?php echo jikai_audio_img( 'p14.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p14' ); ?>" width="1200" height="628" loading="eager"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:pattern {"slug":"jikai-audio/inner-cta"} /-->
