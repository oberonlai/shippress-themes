<?php
/**
 * Title: Page: request a date
 * Slug: hamon-studio/page-request
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Description: Request a date: short text and the contact form slot with an email fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-formsec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-formsec"><!-- wp:group {"className":"hm-wrap hm-wrap--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--narrow"><!-- wp:heading {"className":"hm-title"} -->
<h2 class="wp-block-heading hm-title"><?php echo esc_html( hamon_studio_t( 'req_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'req_p' ) ); ?></p>
<!-- /wp:paragraph -->

<?php
ob_start(); ?>
<!-- wp:buttons {"className":"hm-btn-wrap","layout":{"type":"flex"}} -->
<div class="wp-block-buttons hm-btn-wrap"><!-- wp:button {"className":"hm-btn hm-btn--lamp"} -->
<div class="wp-block-button hm-btn hm-btn--lamp"><a class="wp-block-button__link wp-element-button" href="mailto:hello@hamon-studio.example?subject=<?php echo rawurlencode( hamon_studio_t( 'forms_request_subject' ) ); ?>"><?php echo esc_html( hamon_studio_t( 'request_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"hm-form-note"} -->
<p class="hm-form-note"><?php echo esc_html( hamon_studio_t( 'forms_request_note' ) ); ?></p>
<!-- /wp:paragraph -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
