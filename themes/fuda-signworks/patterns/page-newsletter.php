<?php
/**
 * Title: Page: Survey diary
 * Slug: fuda-signworks/page-newsletter
 * Categories: fuda-signworks
 * Keywords: signage, newsletter, diary
 * Viewport Width: 1440
 * Inserter: no
 * Description: Survey diary: a short intro and the newsletter form slot.
 */
?>
<!-- wp:group {"className":"fs-pagehead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-pagehead"><!-- wp:group {"className":"fs-in fs-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-pagehead__in"><!-- wp:heading {"level":1,"className":"fs-h1 fs-h1--page"} -->
<h1 class="wp-block-heading fs-h1 fs-h1--page"><?php echo esc_html( fuda_signworks_t( 'newsletter_title' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"fs-lead"} -->
<p class="fs-lead"><?php echo esc_html( fuda_signworks_t( 'newsletter_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-diary","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-diary"><!-- wp:group {"className":"fs-in fs-read","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-read"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'studio@fudasignworks.example', 'label' => fuda_signworks_t( 'forms_email' ), 'submit' => fuda_signworks_t( 'forms_subscribe' ), 'notice' => fuda_signworks_t( 'forms_mail_notice' ), 'subject' => fuda_signworks_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
