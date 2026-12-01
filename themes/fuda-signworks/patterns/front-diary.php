<?php
/**
 * Title: Home: survey diary signup
 * Slug: fuda-signworks/front-diary
 * Categories: fuda-signworks
 * Keywords: signage, newsletter, diary
 * Viewport Width: 1440
 * Description: A warm grey band with a short note about the survey diary on the left and the newsletter form slot on the right, readable without any plugin.
 */
?>
<!-- wp:group {"className":"fs-diary","tagName":"section","align":"full","anchor":"diary","layout":{"type":"default"}} -->
<section id="diary" class="wp-block-group alignfull fs-diary"><!-- wp:group {"className":"fs-in fs-diary__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-diary__grid"><!-- wp:group {"className":"fs-diary__text","layout":{"type":"default"}} -->
<div class="wp-block-group fs-diary__text"><!-- wp:group {"className":"fs-word","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'diary_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'diary_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-diary__form","layout":{"type":"default"}} -->
<div class="wp-block-group fs-diary__form"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'studio@fudasignworks.example', 'label' => fuda_signworks_t( 'forms_email' ), 'submit' => fuda_signworks_t( 'forms_subscribe' ), 'notice' => fuda_signworks_t( 'forms_mail_notice' ), 'subject' => fuda_signworks_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
