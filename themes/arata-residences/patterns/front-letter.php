<?php
/**
 * Title: Home: the open-weeks letter on navy
 * Slug: arata-residences/front-letter
 * Categories: arata-residences
 * Keywords: hotel, newsletter, subscribe
 * Viewport Width: 1440
 * Description: A navy band with two sentences about the Monday open-weeks letter on the left and the newsletter form slot on the right, readable without any plugin.
 */
?>
<!-- wp:group {"className":"ar-letter ar-dark","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-letter ar-dark"><!-- wp:group {"className":"ar-in ar-letter__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-letter__grid"><!-- wp:group {"className":"ar-letter__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-letter__text"><!-- wp:heading {"level":2,"className":"ar-h2 ar-h2--light"} -->
<h2 class="wp-block-heading ar-h2 ar-h2--light"><?php echo esc_html( arata_residences_t( 'letter_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-intro ar-intro--light"} -->
<p class="ar-intro ar-intro--light"><?php echo esc_html( arata_residences_t( 'letter_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group ar-letter__form"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'crew@arata-residences.example', 'label' => arata_residences_t( 'forms_email' ), 'submit' => arata_residences_t( 'forms_subscribe' ), 'notice' => arata_residences_t( 'forms_mail_notice' ), 'subject' => arata_residences_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
