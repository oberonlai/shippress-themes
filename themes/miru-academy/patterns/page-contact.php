<?php
/**
 * Title: Page: Contact
 * Slug: miru-academy/page-contact
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Page: Contact
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mi-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mi-sec"><!-- wp:group {"className":"mi-wrap mi-prose","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap mi-prose"><!-- wp:heading {"className":"mi-h2"} -->
<h2 class="wp-block-heading mi-h2"><?php echo esc_html( miru_academy_t( 'ct_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'ct_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mi-form-col","layout":{"type":"default"}} -->
<div class="wp-block-group mi-form-col"><?php
ob_start(); ?>
<div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@miru-academy.example?subject=<?php echo rawurlencode( miru_academy_t( 'ct_mail' ) ); ?>"><?php echo esc_html( miru_academy_t( 'ct_mail' ) ); ?></a></div></div>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
