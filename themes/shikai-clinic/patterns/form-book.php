<?php
/**
 * Title: Form: ask for a morning
 * Slug: shikai-clinic/form-book
 * Categories: shikai-clinic
 * Keywords: eye clinic, form, first visit
 * Viewport Width: 1440
 * Description: The booking form slot with a mailto fallback to the front desk.
 */
?>
<!-- wp:group {"className":"sk-formwrap","layout":{"type":"default"}} -->
<div class="wp-block-group sk-formwrap"><?php
ob_start(); ?>
<p class="sk-form-fallback"><a class="wp-element-button sk-pill" href="mailto:visits@shikai-clinic.example?subject=<?php echo rawurlencode( shikai_clinic_t( 'forms_book_subject' ) ); ?>"><?php echo esc_html( shikai_clinic_t( 'book_email' ) ); ?></a></p>
<p class="sk-form-note"><?php echo esc_html( shikai_clinic_t( 'forms_book_note' ) ); ?></p>
<?php
$sk_fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $sk_fallback ) );
?></div>
<!-- /wp:group -->
