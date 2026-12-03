<?php
/**
 * Title: Page: the Brief Letter
 * Slug: tsutaeru-bureau/page-newsletter
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Ink opener and an ink panel with the newsletter slot.
 */
?>
<!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":1,"className":"tb-opener__t"} -->
<h1 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'nl_title' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'nl_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-in tb-pagepanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-in tb-pagepanel">
<!-- wp:group {"className":"tb-panel tb-panel--ink tb-dark","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-panel--ink tb-dark">
<!-- wp:heading {"level":2,"className":"tb-panel__h"} -->
<h2 class="wp-block-heading tb-panel__h"><?php echo esc_html( tsutaeru_bureau_t( 'nl_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'nl_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => tsutaeru_bureau_t( 'letter_email' ),
	'label'   => tsutaeru_bureau_t( 'forms_email' ),
	'submit'  => tsutaeru_bureau_t( 'forms_subscribe' ),
	'notice'  => tsutaeru_bureau_t( 'forms_mail_notice' ),
	'subject' => tsutaeru_bureau_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
