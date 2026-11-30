<?php
/**
 * Title: Home: The River Letter
 * Slug: ukifune-hotel/letter
 * Categories: ukifune-hotel
 * Viewport Width: 1440
 * Description: Slate band with a short heading and text at the left and the newsletter slot at the right: a required email field and submit, with a mail-app notice.
 */
?>
<!-- wp:group {"anchor":"letter","tagName":"section","align":"full","className":"uk-block uk-block--slate","layout":{"type":"default"}} -->
<section id="letter" class="wp-block-group alignfull uk-block uk-block--slate"><!-- wp:group {"className":"uk-box uk-box--1000 uk-letter","layout":{"type":"default"}} -->
<div class="wp-block-group uk-box uk-box--1000 uk-letter"><!-- wp:group {"className":"uk-letter__t","layout":{"type":"default"}} -->
<div class="wp-block-group uk-letter__t"><!-- wp:group {"className":"uk-cover sp-reveal sp-reveal--up sp-reveal--wipe uk-cover--slate","layout":{"type":"default"}} -->
<div class="wp-block-group uk-cover sp-reveal sp-reveal--up sp-reveal--wipe uk-cover--slate"><!-- wp:heading {"level":2,"className":"uk-h2"} -->
<h2 class="wp-block-heading uk-h2"><?php echo esc_html( ukifune_hotel_t( 'letter_h' ) ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"uk-copy uk-copy--light"} -->
<p class="uk-copy uk-copy--light"><?php echo esc_html( ukifune_hotel_t( 'letter_p' ) ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"uk-letter__f uk-dark sp-form-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group uk-letter__f uk-dark sp-form-wrap"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@ukifune-hotel.example', 'label' => ukifune_hotel_t( 'forms_email' ), 'submit' => ukifune_hotel_t( 'forms_subscribe' ), 'notice' => ukifune_hotel_t( 'forms_mail_notice' ), 'subject' => ukifune_hotel_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
