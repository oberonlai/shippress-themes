<?php
/**
 * Title: Swatches: ask for a swatch card
 * Slug: tanmono-fabrics/inner-swatches
 * Categories: tanmono-fabrics
 * Inserter: no
 * Viewport Width: 1440
 * Description: The Swatches page: how a swatch card works, the enquiry form slot with the email fallback, and cutting requests.
 */
?>
<!-- wp:group {"className":"tf-win sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group tf-win sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tanmono_fabrics_img( 'p08-silk-crepe.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p08' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"tf-sec tf-inner","layout":{"type":"default"}} -->
<section class="wp-block-group tf-sec tf-inner"><!-- wp:group {"className":"tf-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group tf-wrap"><!-- wp:heading {"level":1,"className":"tf-h1 tf-h1--inner"} -->
<h1 class="wp-block-heading tf-h1 tf-h1--inner"><?php echo esc_html( tanmono_fabrics_t( 'swatches_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-lede"} -->
<p class="tf-lede"><?php echo esc_html( tanmono_fabrics_t( 'swatches_i' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"tf-h2"} -->
<h2 class="wp-block-heading tf-h2"><?php echo esc_html( tanmono_fabrics_t( 'swatches_h1' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'swatches_b1_1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'swatches_b1_2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'swatches_b1_3' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"tf-h2"} -->
<h2 class="wp-block-heading tf-h2"><?php echo esc_html( tanmono_fabrics_t( 'swatches_h2' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'swatches_b2_1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'swatches_b2_2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'swatches_b2_3' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"tf-form-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group tf-form-wrap">
<?php
ob_start(); ?>
<!-- wp:buttons {"className":"tf-btn"} -->
<div class="wp-block-buttons tf-btn"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:swatches@tanmono-fabrics.example?subject=<?php echo rawurlencode( tanmono_fabrics_t( 'forms_swatch_subject' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'swatch_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?>
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"tf-note"} -->
<p class="tf-note"><?php echo esc_html( tanmono_fabrics_t( 'forms_swatch_note' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"tf-duo tf-duo--one","layout":{"type":"default"}} -->
<div class="wp-block-group tf-duo tf-duo--one"><!-- wp:group {"className":"tf-fig sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tf-fig sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tanmono_fabrics_img( 'p04-rose-crepe.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":2,"className":"tf-h2"} -->
<h2 class="wp-block-heading tf-h2"><?php echo esc_html( tanmono_fabrics_t( 'swatches_h3' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'swatches_b3_1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'swatches_b3_2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'swatches_b3_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
