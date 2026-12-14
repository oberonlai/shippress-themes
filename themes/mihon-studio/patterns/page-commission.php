<?php
/**
 * Title: Page: Commission a deck
 * Slug: mihon-studio/page-commission
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Plain page with a photo strip, the page word and a short body.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-sec--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-sec--head"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:html -->
<div class="mh-strip"><figure><img src="<?php echo mihon_studio_img( 'img-04.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img04' ); ?>" width="1400" height="1050" loading="eager"/></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"mh-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead"><!-- wp:heading {"level":1,"className":"mh-h1 mh-h1--inner","fontSize":"xx-large"} -->
<h1 class="wp-block-heading mh-h1 mh-h1--inner has-xx-large-font-size"><?php echo esc_html( mihon_studio_t( 'pg_commission_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mh-lede","fontSize":"lead"} -->
<p class="mh-lede has-lead-font-size"><?php echo esc_html( mihon_studio_t( 'pg_commission_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-sec--basic","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-sec--basic"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:paragraph {"className":"mh-prose","fontSize":"lead"} -->
<p class="mh-prose has-lead-font-size"><?php echo esc_html( mihon_studio_t( 'pg_commission_p1' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"mh-btns"} -->
<div class="wp-block-buttons mh-btns"><!-- wp:button {"className":"mh-btn mh-btn--pill mh-mail"} -->
<div class="wp-block-button mh-btn mh-btn--pill mh-mail"><a class="wp-block-button__link wp-element-button" href="mailto:commission@mihon-studio.example?subject=<?php echo rawurlencode( mihon_studio_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( mihon_studio_t( 'contact_email_commission' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
