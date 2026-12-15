<?php
/**
 * Title: Page: Contact
 * Slug: kessan-editor/page-contact
 * Categories: kessan-editor
 * Inserter: no
 * Viewport Width: 1440
 * Description: Address, hours and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ke-sec ke-sec--white ke-sec--page","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ke-sec ke-sec--white ke-sec--page"><!-- wp:group {"className":"ke-in","layout":{"type":"default"}} -->
<div class="wp-block-group ke-in"><!-- wp:heading {"level":1,"className":"ke-h1 ke-h1--inner"} -->
<h1 class="wp-block-heading ke-h1 ke-h1--inner"><?php echo esc_html( kessan_editor_t( 'nav_contact' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-prose"} -->
<p class="ke-prose"><?php echo esc_html( kessan_editor_t( 'close_addr' ) ); ?><br><?php echo esc_html( kessan_editor_t( 'close_hours' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"ke-btns"} -->
<div class="wp-block-buttons ke-btns"><!-- wp:button {"className":"ke-btn ke-btn--ink"} -->
<div class="wp-block-button ke-btn ke-btn--ink"><a class="wp-block-button__link wp-element-button" href="mailto:hello@kessan-editor.example"><?php echo esc_html( kessan_editor_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
