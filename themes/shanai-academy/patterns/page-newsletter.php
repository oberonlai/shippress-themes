<?php
/**
 * Title: Page: The Friday Memo
 * Slug: shanai-academy/page-newsletter
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ruled split head, what the letter is, and the newsletter form slot.
 */
?>
<!-- wp:group {"className":"sa-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-phead"><!-- wp:group {"className":"sa-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sa-phead__grid"><!-- wp:heading {"level":1,"className":"sa-phead__h"} -->
<h1 class="wp-block-heading sa-phead__h"><span class="sa-phead__l"><?php echo esc_html( shanai_academy_t( 'ph_fri_l' ) ); ?></span><span class="sa-phead__rule"></span><span class="sa-phead__r"><?php echo esc_html( shanai_academy_t( 'ph_fri_r' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"sa-in sa-phead__lead","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-phead__lead"><!-- wp:paragraph {"className":"sa-lead sa-lead--dark"} -->
<p class="sa-lead sa-lead--dark"><?php echo esc_html( shanai_academy_t( 'fri_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"sa-sec sa-letters-page","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-letters-page"><!-- wp:group {"className":"sa-in sa-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-in--760"><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'fri_body' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sa-letters sa-letters--page","layout":{"type":"default"}} -->
<div class="wp-block-group sa-letters sa-letters--page"><!-- wp:group {"className":"sa-letters__r","layout":{"type":"default"}} -->
<div class="wp-block-group sa-letters__r"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@shanai-academy.example',
	'label'   => shanai_academy_t( 'forms_email' ),
	'submit'  => shanai_academy_t( 'forms_subscribe' ),
	'notice'  => shanai_academy_t( 'forms_mail_notice' ),
	'subject' => shanai_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
