<?php
/**
 * Title: Home: enquire and plate letter
 * Slug: mihari-photograph/front-enquire
 * Categories: mihari-photograph
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink band: what to send and a mailto button at the left, the plate letter with a newsletter slot behind a 1px vertical rule at the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mp-sec mp-enq-sec","anchor":"enquire","layout":{"type":"default"}} -->
<section id="enquire" class="wp-block-group alignfull mp-sec mp-enq-sec"><!-- wp:group {"className":"mp-in mp-split mp-split--enq","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-split mp-split--enq"><!-- wp:group {"className":"mp-enq__a","layout":{"type":"default"}} -->
<div class="wp-block-group mp-enq__a"><!-- wp:heading {"className":"mp-h2"} -->
<h2 class="wp-block-heading mp-h2"><?php echo esc_html( mihari_photograph_t( 'en_title' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mp-prose"} -->
<p class="mp-prose"><?php echo esc_html( mihari_photograph_t( 'en_text' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"mp-btns"} -->
<div class="wp-block-buttons mp-btns"><!-- wp:button {"className":"mp-btn mp-btn--paper"} -->
<div class="wp-block-button mp-btn mp-btn--paper"><a class="wp-block-button__link wp-element-button" href="mailto:studio@mihari-photograph.example?subject=<?php echo rawurlencode( mihari_photograph_t( 'forms_enquiry_subject' ) ); ?>"><?php echo esc_html( mihari_photograph_t( 'en_btn' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-enq__b","layout":{"type":"default"}} -->
<div class="wp-block-group mp-enq__b"><!-- wp:heading {"level":3,"className":"mp-h3"} -->
<h3 class="wp-block-heading mp-h3"><?php echo esc_html( mihari_photograph_t( 'nl_title' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mp-prose"} -->
<p class="mp-prose"><?php echo esc_html( mihari_photograph_t( 'nl_text' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'studio@mihari-photograph.example',
	'label'   => mihari_photograph_t( 'forms_email' ),
	'submit'  => mihari_photograph_t( 'forms_subscribe' ),
	'notice'  => mihari_photograph_t( 'forms_mail_notice' ),
	'subject' => mihari_photograph_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
