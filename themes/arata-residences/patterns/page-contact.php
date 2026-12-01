<?php
/**
 * Title: Page: Contact
 * Slug: arata-residences/page-contact
 * Categories: arata-residences
 * Keywords: hotel, crew, page-contact
 * Viewport Width: 1440
 * Inserter: no
 * Description: Address, desk hours and a contact form slot with a mailto fallback.
 */
?>
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html( arata_residences_t( 'pg_contact_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html( arata_residences_t( 'pg_contact_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'pg_contact_l1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'pg_contact_l2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'pg_contact_l3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'pg_contact_l4' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'pg_contact_l5' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html( arata_residences_t( 'pg_contact_h2' ) ); ?></h2>
<!-- /wp:heading -->
<?php
ob_start(); ?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"ar-btn ar-btn--amber"} -->
<div class="wp-block-button ar-btn ar-btn--amber"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( arata_residences_t( 'f_email' ) ); ?>?subject=<?php echo rawurlencode( arata_residences_t( 'pg_contact_subject' ) ); ?>"><?php echo esc_html( arata_residences_t( 'pg_contact_mail' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?>
