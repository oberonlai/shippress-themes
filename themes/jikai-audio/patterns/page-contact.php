<?php
/**
 * Title: Page: Contact
 * Slug: jikai-audio/page-contact
 * Categories: jikai-audio
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Contact inner page: inner head with ring medallions, four address, hours, phone and route blocks, and the contact form slot with a mailto button as fallback.
 */
?>
<!-- wp:group {"align":"full","className":"ja-ihead","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ja-ihead"><!-- wp:group {"className":"ja-ihead__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ja-ihead__fig"} -->
<figure class="wp-block-image size-full ja-ihead__fig"><img src="<?php echo jikai_audio_img( 'p14.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p14' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-ihead__row","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__row"><!-- wp:group {"className":"ja-ihead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__panel"><!-- wp:paragraph {"className":"ja-ihead__eyebrow"} -->
<p class="ja-ihead__eyebrow"><?php echo esc_html( jikai_audio_t( 'nav_contact' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ja-ihead__h1"} -->
<h1 class="wp-block-heading ja-ihead__h1"><span class="ja-l1"><?php echo esc_html( jikai_audio_t( 'ct_h_a' ) ); ?></span> <span class="ja-l2"><?php echo esc_html( jikai_audio_t( 'ct_h_b' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-ihead__lede"} -->
<p class="ja-ihead__lede"><?php echo esc_html( jikai_audio_t( 'ct_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-ihead__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__bar"><!-- wp:html -->
<div class="ja-rings ja-rings--ih"><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'ct_r1_l' ) ); ?></p><p class="ja-ring__n sp-count">2</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'ct_r1_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'ct_r2_l' ) ); ?></p><p class="ja-ring__n ja-ring__n--t">09–18</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'ct_r2_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'ct_r3_l' ) ); ?></p><p class="ja-ring__n sp-count">2</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'ct_r3_u' ) ); ?></p></div></div><p class="ja-ihead__note"><?php echo esc_html( jikai_audio_t( 'ct_note' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--rows ja-sec--first","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec ja-sec--rows ja-sec--first"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-info","layout":{"type":"default"}} -->
<div class="wp-block-group ja-info"><!-- wp:group {"className":"ja-info__b","layout":{"type":"default"}} -->
<div class="wp-block-group ja-info__b"><!-- wp:heading {"level":3,"className":"ja-info__h"} -->
<h3 class="wp-block-heading ja-info__h"><?php echo esc_html( jikai_audio_t( 'ct_s1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s1_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s1_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-info__b","layout":{"type":"default"}} -->
<div class="wp-block-group ja-info__b"><!-- wp:heading {"level":3,"className":"ja-info__h"} -->
<h3 class="wp-block-heading ja-info__h"><?php echo esc_html( jikai_audio_t( 'ct_s2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s2_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s2_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-info__b","layout":{"type":"default"}} -->
<div class="wp-block-group ja-info__b"><!-- wp:heading {"level":3,"className":"ja-info__h"} -->
<h3 class="wp-block-heading ja-info__h"><?php echo esc_html( jikai_audio_t( 'ct_s3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s3_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s3_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s3_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-info__b","layout":{"type":"default"}} -->
<div class="wp-block-group ja-info__b"><!-- wp:heading {"level":3,"className":"ja-info__h"} -->
<h3 class="wp-block-heading ja-info__h"><?php echo esc_html( jikai_audio_t( 'ct_s4_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s4_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s4_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'ct_s4_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--tint ja-sec--form","anchor":"write","layout":{"type":"default"}} -->
<section id="write" class="wp-block-group alignfull ja-sec ja-sec--tint ja-sec--form"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-row ja-row--form","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row ja-row--form"><!-- wp:paragraph {"className":"ja-row__l"} -->
<p class="ja-row__l"><?php echo esc_html( jikai_audio_t( 'ct_fl' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group ja-row__m"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'ct_fh' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose ja-row__p"} -->
<p class="ja-prose ja-row__p"><?php echo esc_html( jikai_audio_t( 'ct_fp' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ja-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group ja-formbox"><?php
ob_start(); ?>
<a class="wp-element-button ja-mail" href="mailto:<?php echo esc_attr( jikai_audio_t( 'email_hello' ) ); ?>?subject=<?php echo esc_attr( rawurlencode( jikai_audio_t( 'forms_contact_subject' ) ) ); ?>"><?php echo esc_html( jikai_audio_t( 'contact_email' ) ); ?></a>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
