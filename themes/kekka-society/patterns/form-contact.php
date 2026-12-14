<?php
/**
 * Title: Form: contact
 * Slug: kekka-society/form-contact
 * Categories: kekka-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Contact form slot (Contact Form 7 or WPForms when present) with an email button as the fallback.
 */
?>
<?php
ob_start(); ?>
<a class="wp-element-button kk-pill" href="mailto:hello@kekka-society.example?subject=<?php echo rawurlencode( kekka_society_t( 'contact_mail_subject' ) ); ?>"><?php echo esc_html( kekka_society_t( 'contact_email' ) ); ?></a>
<?php
$fallback = ob_get_clean();
echo "<!-- wp:html -->\n<div class=\"kk-form\">" . shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ) . "</div>\n<!-- /wp:html -->";
?>
