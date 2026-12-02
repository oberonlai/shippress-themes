<?php
/**
 * Title: Page: contact
 * Slug: toki-workshops/page-contact
 * Categories: toki-workshops
 * Keywords: workshop, landing
 * Viewport Width: 1440
 * Description: Contact page: address, hours and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"className":"tk-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-phead"><!-- wp:group {"className":"tk-wide tk-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-phead__in"><!-- wp:heading {"level":1,"className":"tk-h1 tk-h1--page"} -->
<h1 class="wp-block-heading tk-h1 tk-h1--page"><?php echo esc_html( toki_workshops_t( 'ct_h' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-sec"><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'ct_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'ct_addr' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":""} -->
<div class="wp-block-buttons "><!-- wp:button {"className":"tk-btn"} -->
<div class="wp-block-button tk-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_attr( 'mailto:' . toki_workshops_t( 'email' ) . '?subject=' . rawurlencode( toki_workshops_t( 'contact_subject' ) ) ); ?>"><?php echo esc_html( toki_workshops_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
