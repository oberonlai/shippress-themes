<?php
/**
 * Title: Waitlist: newsletter slot on a tint band
 * Slug: mitsuba-cargo/front-waitlist
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, launch, landing
 * Viewport Width: 1440
 * Description: A tint band with a heading and one sentence on the left and the newsletter form slot (email and submit, with a disclosed mailto fallback) on the right.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"waitlist","align":"full","className":"mc-sec mc-wait","layout":{"type":"default"}} -->
<section id="waitlist" class="wp-block-group alignfull mc-sec mc-wait"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-wait__cols"} -->
<div class="wp-block-columns mc-wait__cols"><!-- wp:column {"width":"41.66%"} -->
<div class="wp-block-column" style="flex-basis:41.66%"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'wait_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'wait_p' ) ); ?></p>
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
