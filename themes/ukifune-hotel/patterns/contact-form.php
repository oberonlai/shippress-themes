<?php
/**
 * Title: Contact form slot
 * Slug: ukifune-hotel/contact-form
 * Categories: ukifune-hotel
 * Inserter: no
 * Viewport Width: 1440
 * Description: The form slot: the first Contact Form 7 or WPForms form when one exists, otherwise a button that opens the mail app with the subject filled in.
 */
?>
<!-- wp:group {"className":"uk-formcol","layout":{"type":"default"}} -->
<div class="wp-block-group uk-formcol"><?php
ob_start(); ?>
<!-- wp:paragraph {"className":"uk-copy"} -->
<p class="uk-copy"><?php echo esc_html( ukifune_hotel_t( 'forms_contact_note' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"uk-btns"} -->
<div class="wp-block-buttons uk-btns"><!-- wp:button {"className":"uk-btn-fill"} -->
<div class="wp-block-button uk-btn-fill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@ukifune-hotel.example?subject=<?php echo rawurlencode( ukifune_hotel_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( ukifune_hotel_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group -->
