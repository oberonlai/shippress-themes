<?php
/**
 * Title: Page: contact
 * Slug: henshu-studio/page-contact
 * Categories: henshu-studio
 * Viewport Width: 1440
 * Description: Contact page with the form slot and studio details.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-pagehead ","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-pagehead "><!-- wp:group {"className":"hs-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pagehead__in"><!-- wp:paragraph {"className":"hs-eyebrow hs-eyebrow--light"} -->
<p class="hs-eyebrow hs-eyebrow--light">Contact</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"hs-pagehead__h1"} -->
<h1 class="wp-block-heading hs-pagehead__h1">Write to the studio.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-lede"} -->
<p class="hs-lede">Unit 4, Canal Works, 18 Tannery Row, Eastmere. Tram 4 to Tannery Row, then three minutes on foot.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"hs-page","layout":{"type":"default"}} -->
<section class="wp-block-group hs-page"><!-- wp:paragraph {"className":"hs-body"} -->
<p class="hs-body">The studio is open Monday to Friday, 09:30 to 18:00. Visits are by appointment; we are closed on weekends and public holidays. Write to studio@henshu-studio.example or call +00 20 7946 0412. Bicycle racks are in the yard.</p>
<!-- /wp:paragraph -->
<?php
ob_start(); ?>
<!-- wp:buttons {"className":"hs-cta"} -->
<div class="wp-block-buttons hs-cta"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:studio@henshu-studio.example?subject=<?php echo rawurlencode( henshu_studio_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( henshu_studio_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?>
</section>
<!-- /wp:group -->
