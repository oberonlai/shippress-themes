<?php
/**
 * Title: Page: contact
 * Slug: senryaku-partners/page-contact
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Contact page: head, the studio address and desk hours, and the contact form slot with the mailto fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-ihead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-ihead"><!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in"><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"sk-h1"} -->
<h1 class="wp-block-heading sk-h1 has-xx-large-font-size"><?php echo esc_html( senryaku_partners_t( 'nav_contact' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-lede"} -->
<p class="sk-lede"><?php echo senryaku_partners_lines( 'foot_address' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-formsec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-formsec"><!-- wp:group {"className":"sk-in sk-formsec__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-formsec__in"><!-- wp:paragraph -->
<p><?php echo senryaku_partners_lines( 'foot_hours' ); ?></p>
<!-- /wp:paragraph -->
<?php
ob_start(); ?>
<a class="wp-element-button" href="mailto:hello@senryaku-partners.example?subject=<?php echo rawurlencode( senryaku_partners_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( senryaku_partners_t( 'contact_email' ) ); ?></a>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
