<?php
/**
 * Title: Page: Contact
 * Slug: hyoban-partners/page-contact
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Contact with the contact form slot.
 */
?>
<!-- wp:group {"className":"hp-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hp-phead"><!-- wp:group {"className":"hp-in","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in"><!-- wp:group {"className":"hp-strip","layout":{"type":"default"}} -->
<div class="wp-block-group hp-strip"><!-- wp:paragraph {"className":"hp-eyebrow"} -->
<p class="hp-eyebrow"><?php echo esc_html( hyoban_partners_t( 'contact_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"hp-h2"} -->
<h1 class="wp-block-heading hp-h2"><?php echo esc_html( hyoban_partners_t( 'contact_t' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"hp-lead"} -->
<p class="hp-lead"><?php echo esc_html( hyoban_partners_t( 'contact_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hp-in hp-sec hp-sec--pad","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in hp-sec hp-sec--pad"><!-- wp:group {"className":"hp-sheet","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet"><!-- wp:paragraph {"className":"hp-page-p"} -->
<p class="hp-page-p"><?php echo esc_html( hyoban_partners_t( 'contact_p' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:paragraph {"className":"hp-btn hp-btn--red"} -->
<p class="hp-btn hp-btn--red"><a href="mailto:hello@hyoban-partners.example?subject=<?php echo rawurlencode( hyoban_partners_t( 'contact_subject' ) ); ?>"><?php echo esc_html( hyoban_partners_t( 'contact_email' ) ); ?></a></p>
<!-- /wp:paragraph -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
