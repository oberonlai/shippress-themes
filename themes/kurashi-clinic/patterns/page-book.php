<?php
/**
 * Title: Page: book form
 * Slug: kurashi-clinic/page-book
 * Categories: kurashi-clinic
 * Keywords: clinic, book, form
 * Viewport Width: 1440
 * Inserter: no
 * Description: The booking form slot with a mailto button for a first visit as its fallback.
 */
?>
<?php ob_start(); ?>
<a class="wp-element-button kc-btn" href="mailto:book@kurashi-clinic.example?subject=<?php echo rawurlencode( kurashi_clinic_t( 'forms_book_subject' ) ); ?>"><?php echo esc_html( kurashi_clinic_t( 'book_email' ) ); ?></a>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?>
