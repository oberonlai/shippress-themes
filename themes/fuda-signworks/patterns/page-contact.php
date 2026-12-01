<?php
/**
 * Title: Page: Contact
 * Slug: fuda-signworks/page-contact
 * Categories: fuda-signworks
 * Keywords: signage, contact, request
 * Viewport Width: 1440
 * Inserter: no
 * Description: Contact: the request intro and a contact form slot with a mailto fallback.
 */
?>
<?php
ob_start(); ?>
<div class="wp-block-buttons">
<div class="wp-block-button fs-btn fs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( fuda_signworks_t( 'f_email' ) ); ?>?subject=<?php echo rawurlencode( fuda_signworks_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( fuda_signworks_t( 'contact_email' ) ); ?></a></div>
</div>
<?php
$fallback = ob_get_clean();
?>
<!-- wp:group {"className":"fs-pagehead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-pagehead"><!-- wp:group {"className":"fs-in fs-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-pagehead__in"><!-- wp:heading {"level":1,"className":"fs-h1 fs-h1--page"} -->
<h1 class="wp-block-heading fs-h1 fs-h1--page"><?php echo esc_html( fuda_signworks_t( 'contact_title' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"fs-lead"} -->
<p class="fs-lead"><?php echo esc_html( fuda_signworks_t( 'contact_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-formsec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-sec fs-formsec"><!-- wp:group {"className":"fs-in fs-read","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-read"><?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
