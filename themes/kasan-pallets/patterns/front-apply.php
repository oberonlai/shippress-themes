<?php
/**
 * Title: Home: olive call-to-action panel with the depot waitlist
 * Slug: kasan-pallets/front-apply
 * Categories: kasan-pallets
 * Keywords: pallet pool, depot, landing
 * Viewport Width: 1440
 * Description: Framed olive panel at the 50px gutters: white headline, text and filled pill on the left, a white r30 waitlist card with the newsletter form slot on the right.
 */
?>
<!-- wp:group {"className":"kp-sec kp-sec--apply","tagName":"section","anchor":"apply","align":"full","layout":{"type":"default"}} -->
<section id="apply" class="wp-block-group alignfull kp-sec kp-sec--apply"><!-- wp:group {"className":"kp-apply","layout":{"type":"default"}} -->
<div class="wp-block-group kp-apply"><!-- wp:group {"className":"kp-apply__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kp-apply__txt"><!-- wp:heading {"className":"kp-apply__h"} -->
<h2 class="wp-block-heading kp-apply__h"><?php echo esc_html( kasan_pallets_t( 'apply_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kp-apply__p"} -->
<p class="kp-apply__p"><?php echo esc_html( kasan_pallets_t( 'apply_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-pill kp-pill--white"} -->
<p class="kp-pill kp-pill--white"><a href="<?php echo kasan_pallets_url( '/open-an-account/' ); ?>"><span class="kp-pill__t"><?php echo esc_html( kasan_pallets_t( 'cta_open' ) ); ?></span><span class="kp-pill__c" aria-hidden="true"></span></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-apply__meta"} -->
<p class="kp-apply__meta"><?php echo esc_html( kasan_pallets_t( 'apply_meta' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-apply__card","layout":{"type":"default"}} -->
<div class="wp-block-group kp-apply__card"><!-- wp:heading {"level":3,"className":"kp-h3 kp-h3--md"} -->
<h3 class="wp-block-heading kp-h3 kp-h3--md"><?php echo esc_html( kasan_pallets_t( 'wait_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kp-p"} -->
<p class="kp-p"><?php echo esc_html( kasan_pallets_t( 'wait_p' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@kasan-pallets.example', 'label' => kasan_pallets_t( 'forms_email' ), 'submit' => kasan_pallets_t( 'forms_subscribe' ), 'notice' => kasan_pallets_t( 'forms_mail_notice' ), 'subject' => kasan_pallets_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
