<?php
/**
 * Title: Inner: newsletter
 * Slug: iroha-identity/inner-newsletter
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Newsletter page with the Margin Notes slot
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ii-sec ii-sec--tight ii-contact","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-sec ii-sec--tight ii-contact"><!-- wp:group {"className":"ii-wrap ii-split","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap ii-split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":2,"className":"ii-h2"} -->
<h2 class="wp-block-heading ii-h2"><?php echo esc_html( iroha_identity_t( 'news_h2' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'news_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'news_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group ii-formbox"><!-- wp:heading {"level":3,"className":"ii-letter__h"} -->
<h3 class="wp-block-heading ii-letter__h"><?php echo esc_html( iroha_identity_t( 'news_h3' ) ); ?></h3>
<!-- /wp:heading -->

<?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@iroha-identity.example', 'label' => iroha_identity_t( 'forms_email' ), 'submit' => iroha_identity_t( 'forms_subscribe' ), 'notice' => iroha_identity_t( 'forms_mail_notice' ), 'subject' => iroha_identity_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
