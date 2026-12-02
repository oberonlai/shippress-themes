<?php
/**
 * Title: Contact: address and hours cards, contact form slot with mailto fallback
 * Slug: mitsuba-cargo/page-contact
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Contact: address and hours cards, contact form slot with mailto fallback
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mc-hero mc-ihead mc-ihead--plain","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-hero mc-ihead mc-ihead--plain"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:group {"className":"mc-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group mc-hero__text"><!-- wp:heading {"level":1,"className":"mc-h1 mc-h1--page mc-fade"} -->
<h1 class="wp-block-heading mc-h1 mc-h1--page mc-fade"><?php echo esc_html( mitsuba_cargo_t( 'ct_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-caps mc-fade mc-fade--2"} -->
<p class="mc-caps mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'ct_caps' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-lead mc-fade mc-fade--2"} -->
<p class="mc-lead mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'ct_intro' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mc-hero__act mc-fade mc-fade--3","layout":{"type":"default"}} -->
<div class="wp-block-group mc-hero__act mc-fade mc-fade--3"><!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill"} -->
<div class="wp-block-button mc-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo mitsuba_cargo_url( '/reserve/' ); ?>"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:group {"className":"mc-cards mc-cards--2 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mc-cards mc-cards--2 sp-stagger"><!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'ct_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'ct_s1_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'ct_c1_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'ct_s1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'ct_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'ct_s2_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'ct_c2_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'ct_s2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"contact-form","align":"full","className":"mc-sec mc-wait mc-sec--tint","layout":{"type":"default"}} -->
<section id="contact-form" class="wp-block-group alignfull mc-sec mc-wait mc-sec--tint"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-wait__cols"} -->
<div class="wp-block-columns mc-wait__cols"><!-- wp:column {"width":"41.66%","className":"mc-wait__text"} -->
<div class="wp-block-column mc-wait__text" style="flex-basis:41.66%"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'ct_form_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'ct_form_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.34%","className":"mc-wait__form"} -->
<div class="wp-block-column mc-wait__form" style="flex-basis:58.34%"><!-- wp:group {"className":"mc-form","layout":{"type":"default"}} -->
<div class="wp-block-group mc-form"><?php
ob_start(); ?>
<!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill"} -->
<div class="wp-block-button mc-pill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@mitsubacargo.example?subject=<?php echo rawurlencode( mitsuba_cargo_t( 'contact_mail_subject' ) ); ?>"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'contact_email' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'contact_email' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec mc-run","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec mc-run"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-run__cols"} -->
<div class="wp-block-columns mc-run__cols"><!-- wp:column {"width":"41.66%","className":"mc-run__head"} -->
<div class="wp-block-column mc-run__head" style="flex-basis:41.66%"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'ct_s3_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.34%","className":"mc-run__body"} -->
<div class="wp-block-column mc-run__body" style="flex-basis:58.34%"><!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'ct_s3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
