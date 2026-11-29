<?php
/**
 * Title: Newsletter form slot
 * Slug: kumori-layover/newsletter-form
 * Categories: kumori-layover
 * Inserter: no
 * Viewport Width: 1440
 * Description: The newsletter slot: a required email field and submit that open the mail app, with a notice that nothing is subscribed yet.
 */
?>
<!-- wp:group {"className":"kl-roster__f kl-form-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group kl-roster__f kl-form-wrap"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'desk@kumori-layover.example', 'label' => kumori_layover_t( 'forms_email' ), 'submit' => kumori_layover_t( 'forms_subscribe' ), 'notice' => kumori_layover_t( 'forms_mail_notice' ), 'subject' => kumori_layover_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group -->
