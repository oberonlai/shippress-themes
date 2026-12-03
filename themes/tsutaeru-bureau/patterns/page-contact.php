<?php
/**
 * Title: Page: send a brief
 * Slug: tsutaeru-bureau/page-contact
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Ink opener and a white panel with the contact form slot (plugin form when active, otherwise the mailto button).
 */
?>
<!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":1,"className":"tb-opener__t"} -->
<h1 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'ct_title' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'ct_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-in tb-pagepanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-in tb-pagepanel">
<!-- wp:group {"className":"tb-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel">
<!-- wp:heading {"level":2,"className":"tb-panel__h"} -->
<h2 class="wp-block-heading tb-panel__h"><?php echo esc_html( tsutaeru_bureau_t( 'ct_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'ct_p' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--red tb-btn--lg"} -->
<div class="wp-block-button tb-btn tb-btn--red tb-btn--lg"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( tsutaeru_bureau_t( 'email' ) ); ?>?subject=<?php echo rawurlencode( tsutaeru_bureau_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"tb-panel__note"} -->
<p class="tb-panel__note"><?php echo esc_html( tsutaeru_bureau_t( 'forms_contact_note' ) ); ?></p>
<!-- /wp:paragraph --><?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
