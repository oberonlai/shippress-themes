<?php
/**
 * Title: Newsletter form slot
 * Slug: ukifune-hotel/newsletter-form
 * Categories: ukifune-hotel
 * Inserter: no
 * Viewport Width: 1440
 * Description: The newsletter slot on a slate panel: a required email field and submit that open the mail app, with a notice that nothing is subscribed yet.
 */
?>
<!-- wp:group {"className":"uk-letter__f uk-dark sp-form-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group uk-letter__f uk-dark sp-form-wrap"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@ukifune-hotel.example', 'label' => ukifune_hotel_t( 'forms_email' ), 'submit' => ukifune_hotel_t( 'forms_subscribe' ), 'notice' => ukifune_hotel_t( 'forms_mail_notice' ), 'subject' => ukifune_hotel_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group -->
