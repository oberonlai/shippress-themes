<?php
/**
 * Title: Page: commission
 * Slug: henshu-studio/page-commission
 * Categories: henshu-studio
 * Viewport Width: 1440
 * Description: Commission page with the enquiry form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-pagehead ","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-pagehead "><!-- wp:group {"className":"hs-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pagehead__in"><!-- wp:paragraph {"className":"hs-eyebrow hs-eyebrow--light"} -->
<p class="hs-eyebrow hs-eyebrow--light">Commissions</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"hs-pagehead__h1"} -->
<h1 class="wp-block-heading hs-pagehead__h1">Start with one issue.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-lede"} -->
<p class="hs-lede">Write to us with the title, a recent issue or a sketch of the idea, and the date you need to go to press.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"hs-page","layout":{"type":"default"}} -->
<section class="wp-block-group hs-page"><!-- wp:heading {"level":2,"className":"hs-h3"} -->
<h2 class="wp-block-heading hs-h3">What to send</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-body"} -->
<p class="hs-body">Three things: the title, a recent issue or a sketch of the idea, and the date you need to go to press. Yusuf Demir replies within two working days. The first call is free; most commissions begin with a title review and a flat-plan audit.</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"hs-h3"} -->
<h2 class="wp-block-heading hs-h3">The first two weeks</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-body"} -->
<p class="hs-body">We read the last six issues, meet the editors and agree what the first flat-plan has to answer. Print, paper and postage are not included in our fees; payment is 40% on start and 60% on handover.</p>
<!-- /wp:paragraph -->
<?php
ob_start(); ?>
<!-- wp:buttons {"className":"hs-cta"} -->
<div class="wp-block-buttons hs-cta"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:commissions@henshu-studio.example?subject=<?php echo rawurlencode( henshu_studio_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( henshu_studio_t( 'contact_commission' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?>
</section>
<!-- /wp:group -->
