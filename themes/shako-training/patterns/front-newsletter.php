<?php
/**
 * Title: Home: intake dates by email
 * Slug: shako-training/front-newsletter
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Description: White card on a pale sage band with the newsletter form slot (works without plugins).
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"newsletter","className":"sh-sec sh-nl","layout":{"type":"default"}} -->
<section id="newsletter" class="wp-block-group alignfull sh-sec sh-nl"><!-- wp:group {"className":"sh-nl__card","layout":{"type":"default"}} -->
<div class="wp-block-group sh-nl__card"><!-- wp:heading {"level":2,"className":"sh-nl__h"} -->
<h2 class="wp-block-heading sh-nl__h"><?php echo esc_html( shako_training_t( 'nl_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-nl__t"} -->
<p class="sh-nl__t"><?php echo esc_html( shako_training_t( 'nl_b' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"sh-nl__form","layout":{"type":"default"}} -->
<div class="wp-block-group sh-nl__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@shako-training.example',
	'label'   => shako_training_t( 'forms_email' ),
	'submit'  => shako_training_t( 'forms_subscribe' ),
	'notice'  => shako_training_t( 'forms_mail_notice' ),
	'subject' => shako_training_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
