<?php
/**
 * Title: Page: contact
 * Slug: koeage-academy/page-contact
 * Categories: koeage-academy
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Pale panel heading, address and hours on the left and a white panel with the contact form slot (mailto fallback) on the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-phead"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:heading {"level":1,"className":"ka-h1"} -->
<h1 class="wp-block-heading ka-h1"><?php echo esc_html( koeage_academy_t( 'contact_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ka-lead"} -->
<p class="ka-lead"><?php echo esc_html( koeage_academy_t( 'contact_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ka-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec"><!-- wp:group {"className":"ka-wrap ka-split ka-split--contact","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-split ka-split--contact"><!-- wp:group {"className":"ka-split__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ka-split__tx"><!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'f_addr_1' ) ); ?>, <?php echo esc_html( koeage_academy_t( 'f_addr_2' ) ); ?><br><?php echo esc_html( koeage_academy_t( 'f_hours_1' ) ); ?><br><?php echo esc_html( koeage_academy_t( 'f_hours_2' ) ); ?><br><?php echo esc_html( koeage_academy_t( 'f_hours_3' ) ); ?><br><?php echo esc_html( koeage_academy_t( 'phone' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-panel","layout":{"type":"default"}} -->
<div class="wp-block-group ka-panel"><?php
ob_start(); ?>
<!-- wp:buttons {"className":"ka-btns"} -->
<div class="wp-block-buttons ka-btns"><!-- wp:button {"className":"ka-btn ka-btn--sec"} -->
<div class="wp-block-button ka-btn ka-btn--sec"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( koeage_academy_t( 'email_hello' ) ); ?>?subject=<?php echo rawurlencode( koeage_academy_t( 'contact_subject' ) ); ?>"><?php echo esc_html( koeage_academy_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
