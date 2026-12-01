<?php
/**
 * Title: Page: contact
 * Slug: hama-marine/page-contact
 * Categories: hama-marine
 * Keywords: chandlery, rope, coatings, hardware
 * Viewport Width: 1440
 * Inserter: no
 * Description: Page: contact
 */
?>
<!-- wp:group {"className":"hm-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec"><!-- wp:group {"className":"hm-in hm-in--narrow hm-prose","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-in--narrow hm-prose"><!-- wp:heading {"level":2,"className":"hm-h2"} -->
<h2 class="wp-block-heading hm-h2"><?php echo esc_html( hama_marine_t( 'contact_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'contact_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<?php
ob_start(); ?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:counter@hama-marine.example?subject=<?php echo rawurlencode( hama_marine_t( 'contact_subject' ) ); ?>"><?php echo esc_html( hama_marine_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
