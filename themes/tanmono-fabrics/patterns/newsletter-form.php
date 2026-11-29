<?php
/**
 * Title: Newsletter form slot
 * Slug: tanmono-fabrics/newsletter-form
 * Categories: tanmono-fabrics
 * Inserter: no
 * Viewport Width: 1440
 * Description: The newsletter slot: a required email field and submit that open the mail app, with a notice that nothing is subscribed yet.
 */
?>
<!-- wp:group {"className":"tf-form-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group tf-form-wrap"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@tanmono-fabrics.example', 'label' => tanmono_fabrics_t( 'forms_email' ), 'submit' => tanmono_fabrics_t( 'forms_subscribe' ), 'notice' => tanmono_fabrics_t( 'forms_mail_notice' ), 'subject' => tanmono_fabrics_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group -->
