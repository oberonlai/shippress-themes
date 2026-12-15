<?php
/**
 * Title: Page: early walk list
 * Slug: kukan-studio/page-newsletter
 * Categories: kukan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Early walk list: violet panel head and the newsletter slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--violet kk-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--violet kk-phead"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:paragraph {"className":"kk-eyebrow"} -->
<p class="kk-eyebrow"><?php echo esc_html( kukan_studio_t( 'p_nl_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kk-h1 kk-h1--page"} -->
<h1 class="wp-block-heading kk-h1 kk-h1--page"><?php echo esc_html( kukan_studio_t( 'p_nl_title' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-lead"} -->
<p class="kk-lead"><?php echo esc_html( kukan_studio_t( 'p_nl_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--night kk-book kk-book--page","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--night kk-book kk-book--page"><!-- wp:group {"className":"kk-in kk-book__r","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-book__r"><!-- wp:paragraph {"className":"kk-book__p"} -->
<p class="kk-book__p"><?php echo esc_html( kukan_studio_t( 'nl_line' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'walk@kukan-studio.example',
	'label'   => kukan_studio_t( 'forms_email' ),
	'submit'  => kukan_studio_t( 'forms_subscribe' ),
	'notice'  => kukan_studio_t( 'forms_mail_notice' ),
	'subject' => kukan_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--paper kk-sec--page","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--paper kk-sec--page"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:heading {"level":2,"className":"kk-caps kk-caps--deep"} -->
<h2 class="wp-block-heading kk-caps kk-caps--deep"><?php echo esc_html( kukan_studio_t( 'nlp_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-prose"} -->
<p class="kk-prose"><?php echo esc_html( kukan_studio_t( 'nlp_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-prose"} -->
<p class="kk-prose"><?php echo esc_html( kukan_studio_t( 'nlp_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"align":"full","className":"kk-bar","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-bar"><!-- wp:group {"className":"kk-in kk-bar__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-bar__in"><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-btn kk-btn--acid"} -->
<div class="wp-block-button kk-btn kk-btn--acid"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( kukan_studio_t( 'cta_book' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
