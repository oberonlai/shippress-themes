<?php
/**
 * Title: Front: full-bleed photo, solid panel and info bar
 * Slug: jikai-audio/front-hero
 * Categories: jikai-audio
 * Keywords: hero
 * Viewport Width: 1440
 * Inserter: no
 * Description: Full-bleed low-key photograph of two hosts at a felt table that drifts slowly (sp-parallax, photo only), a solid wine panel docked bottom-right carrying the two-tone headline and the one booking pill, and a deep info bar at the foot with three ring-trace medallions and four season-format cells.
 */
?>
<!-- wp:group {"align":"full","className":"ja-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ja-hero"><!-- wp:group {"className":"ja-hero__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ja-hero__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ja-hero__fig"} -->
<figure class="wp-block-image size-full ja-hero__fig"><img src="<?php echo jikai_audio_img( 'p01.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-hero__row","layout":{"type":"default"}} -->
<div class="wp-block-group ja-hero__row"><!-- wp:group {"className":"ja-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group ja-hero__panel"><!-- wp:paragraph {"className":"ja-hero__formats"} -->
<p class="ja-hero__formats"><?php echo esc_html( jikai_audio_t( 'hero_formats' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ja-hero__h1"} -->
<h1 class="wp-block-heading ja-hero__h1"><span class="ja-l1"><?php echo esc_html( jikai_audio_t( 'hero_h1_a' ) ); ?></span> <span class="ja-l2"><?php echo esc_html( jikai_audio_t( 'hero_h1_b' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-hero__lede"} -->
<p class="ja-hero__lede"><?php echo esc_html( jikai_audio_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="ja-pd ja-pd--light" href="<?php echo jikai_audio_url( '/book/' ); ?>"><span class="ja-pd__pill"><?php echo esc_html( jikai_audio_t( 'cta_book' ) ); ?></span><span class="ja-pd__disc"><svg viewBox="0 0 22 22" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h15M12.5 5.5L18 11l-5.5 5.5"/></svg></span></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"ja-hero__division"} -->
<p class="ja-hero__division"><a href="<?php echo jikai_audio_url( '/studio/' ); ?>"><u><?php echo esc_html( jikai_audio_t( 'hero_division' ) ); ?></u></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-hero__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ja-hero__bar"><!-- wp:html -->
<div class="ja-rings"><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'ring_1_l' ) ); ?></p><p class="ja-ring__n sp-count">38</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'ring_1_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'ring_2_l' ) ); ?></p><p class="ja-ring__n sp-count">412</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'ring_2_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'ring_3_l' ) ); ?></p><p class="ja-ring__n sp-count">10</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'ring_3_u' ) ); ?></p></div></div>
<div class="ja-fcells"><a class="ja-fcell" href="<?php echo jikai_audio_url( '/seasons/#interview' ); ?>"><span class="ja-fcell__n">01</span><span class="ja-fcell__t"><?php echo esc_html( jikai_audio_t( 'fmt_1' ) ); ?></span><span class="ja-fcell__s"><?php echo esc_html( jikai_audio_t( 'fmt_1_s' ) ); ?></span></a><a class="ja-fcell" href="<?php echo jikai_audio_url( '/seasons/#roundtable' ); ?>"><span class="ja-fcell__n">02</span><span class="ja-fcell__t"><?php echo esc_html( jikai_audio_t( 'fmt_2' ) ); ?></span><span class="ja-fcell__s"><?php echo esc_html( jikai_audio_t( 'fmt_2_s' ) ); ?></span></a><a class="ja-fcell" href="<?php echo jikai_audio_url( '/seasons/#narrative' ); ?>"><span class="ja-fcell__n">03</span><span class="ja-fcell__t"><?php echo esc_html( jikai_audio_t( 'fmt_3' ) ); ?></span><span class="ja-fcell__s"><?php echo esc_html( jikai_audio_t( 'fmt_3_s' ) ); ?></span></a><a class="ja-fcell" href="<?php echo jikai_audio_url( '/seasons/#field' ); ?>"><span class="ja-fcell__n">04</span><span class="ja-fcell__t"><?php echo esc_html( jikai_audio_t( 'fmt_4' ) ); ?></span><span class="ja-fcell__s"><?php echo esc_html( jikai_audio_t( 'fmt_4_s' ) ); ?></span></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
