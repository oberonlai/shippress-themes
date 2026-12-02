<?php
/**
 * Title: Waitlist: header beside a strip photo, standalone newsletter slot and what the list sends
 * Slug: mitsuba-cargo/page-waitlist
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Waitlist: header beside a strip photo, standalone newsletter slot and what the list sends
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mc-hero mc-ihead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-hero mc-ihead"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-hero__cols"} -->
<div class="wp-block-columns mc-hero__cols"><!-- wp:column {"width":"46%","className":"mc-hero__text"} -->
<div class="wp-block-column mc-hero__text" style="flex-basis:46%"><!-- wp:heading {"level":1,"className":"mc-h1 mc-h1--page mc-fade"} -->
<h1 class="wp-block-heading mc-h1 mc-h1--page mc-fade"><?php echo esc_html( mitsuba_cargo_t( 'wl_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-caps mc-fade mc-fade--2"} -->
<p class="mc-caps mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'wl_caps' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-lead mc-fade mc-fade--2"} -->
<p class="mc-lead mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'wl_intro' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mc-hero__act mc-fade mc-fade--3","layout":{"type":"default"}} -->
<div class="wp-block-group mc-hero__act mc-fade mc-fade--3"><!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill"} -->
<div class="wp-block-button mc-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo mitsuba_cargo_url( '/reserve/' ); ?>"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%","className":"mc-hero__photo"} -->
<div class="wp-block-column mc-hero__photo" style="flex-basis:50%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mc-hero__win"} -->
<figure class="wp-block-image size-full mc-hero__win"><img src="<?php echo mitsuba_cargo_img( 'waitlist-shutter.webp' ); ?>" alt="<?php echo mitsuba_cargo_a( 'alt_wait' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"waitlist-form","align":"full","className":"mc-sec mc-wait mc-sec--tint","layout":{"type":"default"}} -->
<section id="waitlist-form" class="wp-block-group alignfull mc-sec mc-wait mc-sec--tint"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-wait__cols"} -->
<div class="wp-block-columns mc-wait__cols"><!-- wp:column {"width":"41.66%","className":"mc-wait__text"} -->
<div class="wp-block-column mc-wait__text" style="flex-basis:41.66%"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'wl_form_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'wl_form_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.34%","className":"mc-wait__form"} -->
<div class="wp-block-column mc-wait__form" style="flex-basis:58.34%"><!-- wp:group {"className":"mc-form","layout":{"type":"default"}} -->
<div class="wp-block-group mc-form"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@mitsubacargo.example', 'label' => mitsuba_cargo_t( 'forms_email' ), 'submit' => mitsuba_cargo_t( 'forms_subscribe' ), 'notice' => mitsuba_cargo_t( 'forms_mail_notice' ), 'subject' => mitsuba_cargo_t( 'forms_mail_subject' ) ) ); ?></div>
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
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'wl_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.34%","className":"mc-run__body"} -->
<div class="wp-block-column mc-run__body" style="flex-basis:58.34%"><!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'wl_s1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec mc-lsec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec mc-lsec"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'wl_s_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"mc-lrows","layout":{"type":"default"}} -->
<div class="wp-block-group mc-lrows"><!-- wp:group {"className":"mc-lrow","layout":{"type":"default"}} -->
<div class="wp-block-group mc-lrow"><!-- wp:heading {"level":3,"className":"mc-lrow__h"} -->
<h3 class="wp-block-heading mc-lrow__h"><?php echo esc_html( mitsuba_cargo_t( 'wl_s2_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-lrow__t"} -->
<p class="mc-lrow__t"><?php echo esc_html( mitsuba_cargo_t( 'wl_s2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-lrow","layout":{"type":"default"}} -->
<div class="wp-block-group mc-lrow"><!-- wp:heading {"level":3,"className":"mc-lrow__h"} -->
<h3 class="wp-block-heading mc-lrow__h"><?php echo esc_html( mitsuba_cargo_t( 'wl_s3_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-lrow__t"} -->
<p class="mc-lrow__t"><?php echo esc_html( mitsuba_cargo_t( 'wl_s3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-lrow","layout":{"type":"default"}} -->
<div class="wp-block-group mc-lrow"><!-- wp:heading {"level":3,"className":"mc-lrow__h"} -->
<h3 class="wp-block-heading mc-lrow__h"><?php echo esc_html( mitsuba_cargo_t( 'wl_s4_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-lrow__t"} -->
<p class="mc-lrow__t"><?php echo esc_html( mitsuba_cargo_t( 'wl_s4_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
