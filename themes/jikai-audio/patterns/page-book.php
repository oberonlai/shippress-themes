<?php
/**
 * Title: Page: Book a discovery recording
 * Slug: jikai-audio/page-book
 * Categories: jikai-audio
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Book page: inner head with ring medallions, a rounded four-card panel of the 90 minutes, who should come, slots and fee, and the booking form slot with a mailto button as fallback.
 */
?>
<!-- wp:group {"align":"full","className":"ja-ihead","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ja-ihead"><!-- wp:group {"className":"ja-ihead__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ja-ihead__fig"} -->
<figure class="wp-block-image size-full ja-ihead__fig"><img src="<?php echo jikai_audio_img( 'p16.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p16' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-ihead__row","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__row"><!-- wp:group {"className":"ja-ihead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__panel"><!-- wp:paragraph {"className":"ja-ihead__eyebrow"} -->
<p class="ja-ihead__eyebrow"><?php echo esc_html( jikai_audio_t( 'bp_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ja-ihead__h1"} -->
<h1 class="wp-block-heading ja-ihead__h1"><span class="ja-l1"><?php echo esc_html( jikai_audio_t( 'bp_h_a' ) ); ?></span> <span class="ja-l2"><?php echo esc_html( jikai_audio_t( 'bp_h_b' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-ihead__lede"} -->
<p class="ja-ihead__lede"><?php echo esc_html( jikai_audio_t( 'bp_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-ihead__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__bar"><!-- wp:html -->
<div class="ja-rings ja-rings--ih"><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'bp_r1_l' ) ); ?></p><p class="ja-ring__n sp-count">90</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'bp_r1_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'bp_r2_l' ) ); ?></p><p class="ja-ring__n sp-count">10</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'bp_r2_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'bp_r3_l' ) ); ?></p><p class="ja-ring__n ja-ring__n--t">€390</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'bp_r3_u' ) ); ?></p></div></div><p class="ja-ihead__note"><?php echo esc_html( jikai_audio_t( 'bp_note' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--inner ja-sec--first","anchor":"session","layout":{"type":"default"}} -->
<section id="session" class="wp-block-group alignfull ja-sec ja-sec--inner ja-sec--first"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-head","layout":{"type":"default"}} -->
<div class="wp-block-group ja-head"><!-- wp:paragraph {"className":"ja-head__label"} -->
<p class="ja-head__label"><?php echo esc_html( jikai_audio_t( 'bp_pl' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-head__main","layout":{"type":"default"}} -->
<div class="wp-block-group ja-head__main"><!-- wp:heading {"level":2,"className":"ja-h2"} -->
<h2 class="wp-block-heading ja-h2"><?php echo esc_html( jikai_audio_t( 'bp_ph_a' ) ); ?> <span class="ja-h2__b"><?php echo esc_html( jikai_audio_t( 'bp_ph_b' ) ); ?></span></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-panel","layout":{"type":"default"}} -->
<div class="wp-block-group ja-panel"><!-- wp:html -->
<div class="ja-cards ja-cards--static"><article class="ja-card"><h3 class="ja-card__t"><?php echo esc_html( jikai_audio_t( 'bp_c1_t' ) ); ?></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'bp_c1_p' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'bp_c1_m' ) ); ?></p><p class="ja-card__n">01</p></article><article class="ja-card"><h3 class="ja-card__t"><?php echo esc_html( jikai_audio_t( 'bp_c2_t' ) ); ?></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'bp_c2_p' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'bp_c2_m' ) ); ?></p><p class="ja-card__n">02</p></article><article class="ja-card"><h3 class="ja-card__t"><?php echo esc_html( jikai_audio_t( 'bp_c3_t' ) ); ?></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'bp_c3_p' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'bp_c3_m' ) ); ?></p><p class="ja-card__n">03</p></article><article class="ja-card"><h3 class="ja-card__t"><?php echo esc_html( jikai_audio_t( 'bp_c4_t' ) ); ?></h3><p class="ja-card__p"><?php echo esc_html( jikai_audio_t( 'bp_c4_p' ) ); ?></p><p class="ja-card__m"><?php echo esc_html( jikai_audio_t( 'bp_c4_m' ) ); ?></p><p class="ja-card__n">04</p></article></div>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-row ja-row--wide ja-row--after","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row ja-row--wide ja-row--after"><!-- wp:paragraph {"className":"ja-row__l"} -->
<p class="ja-row__l"></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row__m"><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'bp_ph_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--rows","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec ja-sec--rows"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-row ja-row--step","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row ja-row--step"><!-- wp:paragraph {"className":"ja-row__l"} -->
<p class="ja-row__l"><?php echo esc_html( jikai_audio_t( 'bp_l2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row__m"><!-- wp:group {"className":"ja-split","layout":{"type":"default"}} -->
<div class="wp-block-group ja-split"><!-- wp:group {"className":"ja-split__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ja-split__tx"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'bp_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'bp_s2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'bp_s2_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-split__fig","layout":{"type":"default"}} -->
<div class="wp-block-group ja-split__fig"><!-- wp:html -->
<figure class="ja-row__fig"><img src="<?php echo jikai_audio_img( 'p12.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p12' ); ?>" width="1200" height="612" loading="eager"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-row ja-row--step","anchor":"slots","layout":{"type":"default"}} -->
<div id="slots" class="wp-block-group ja-row ja-row--step"><!-- wp:paragraph {"className":"ja-row__l"} -->
<p class="ja-row__l"><?php echo esc_html( jikai_audio_t( 'bp_l3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row__m"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'bp_s3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'bp_s3_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'bp_s3_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--tint ja-sec--form","anchor":"request","layout":{"type":"default"}} -->
<section id="request" class="wp-block-group alignfull ja-sec ja-sec--tint ja-sec--form"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-row ja-row--form","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row ja-row--form"><!-- wp:paragraph {"className":"ja-row__l"} -->
<p class="ja-row__l"><?php echo esc_html( jikai_audio_t( 'bp_fl' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row__m"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'bp_fh' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'bp_fp' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group ja-formbox"><?php
ob_start(); ?>
<a class="wp-element-button ja-mail" href="mailto:<?php echo esc_attr( jikai_audio_t( 'email_book' ) ); ?>?subject=<?php echo esc_attr( rawurlencode( jikai_audio_t( 'forms_contact_subject' ) ) ); ?>"><?php echo esc_html( jikai_audio_t( 'contact_book' ) ); ?></a>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
