<?php
/**
 * Title: Form: prep call request
 * Slug: aida-counsel/form-prepcall
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Dynamic contact form slot with a literal mailto button fallback.
 */
?>
<!-- wp:group {"className":"ac-form","layout":{"type":"default"}} -->
<div class="wp-block-group ac-form"><?php
ob_start(); ?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="mailto:prep@aida-counsel.example?subject=<?php echo rawurlencode( aida_counsel_t( 'forms_prep_subject' ) ); ?>"><?php echo esc_html( aida_counsel_t( 'forms_prep_button' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group -->
