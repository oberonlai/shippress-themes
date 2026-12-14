<?php
/**
 * Title: Form: apply
 * Slug: kekka-society/form-apply
 * Categories: kekka-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Application form slot with an "Apply by email" button as the fallback.
 */
?>
<?php
ob_start(); ?>
<a class="wp-element-button kk-btn-apply" href="mailto:hello@kekka-society.example?subject=<?php echo rawurlencode( kekka_society_t( 'apply_mail_subject' ) ); ?>"><?php echo esc_html( kekka_society_t( 'apply_email' ) ); ?></a>
<?php
$fallback = ob_get_clean();
echo "<!-- wp:html -->\n<div class=\"kk-form\">" . shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ) . "</div>\n<!-- /wp:html -->";
?>
