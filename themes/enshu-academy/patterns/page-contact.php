<?php
/**
 * Title: Page: contact
 * Slug: enshu-academy/page-contact
 * Categories: enshu-academy
 * Keywords: contact, enquiry
 * Viewport Width: 1440
 * Inserter: no
 * Description: Contact form slot with a mailto fallback.
 */
?>
<?php
ob_start(); ?>
<!-- wp:buttons {"className":"ea-btns"} -->
<div class="wp-block-buttons ea-btns"><!-- wp:button {"className":"ea-btn"} -->
<div class="wp-block-button ea-btn"><a class="wp-block-button__link wp-element-button" href="mailto:hello@enshu-academy.example?subject=<?php echo rawurlencode( enshu_academy_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( enshu_academy_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
?>
<!-- wp:group {"className":"ea-sec ea-formpage","layout":{"type":"default"}} -->
<div class="wp-block-group ea-sec ea-formpage"><!-- wp:group {"className":"ea-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ea-wrap"><!-- wp:paragraph {"className":"ea-body"} -->
<p class="ea-body"><?php echo esc_html( enshu_academy_t( 'fc_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"ea-formslot","layout":{"type":"default"}} -->
<div class="wp-block-group ea-formslot"><?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
