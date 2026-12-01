<?php
/**
 * Title: Page: contact
 * Slug: hama-marine/page-contact
 * Categories: hama-marine
 * Keywords: chandlery, rope, coatings, hardware
 * Viewport Width: 1440
 * Inserter: no
 * Description: Page: contact
 */
?>
<!-- wp:group {"className":"hm-sec hm-sec--s hm-sec--first","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s hm-sec--first"><!-- wp:group {"className":"hm-in hm-in--wide","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-in--wide"><!-- wp:group {"className":"hm-wide2","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wide2"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-wide2__img"} -->
<figure class="wp-block-image size-full hm-wide2__img"><img src="<?php echo hama_marine_img( 'p16-shopfront.webp' ); ?>" alt="<?php echo hama_marine_a( 'alt_p16' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"hm-intro"} -->
<p class="hm-intro"><?php echo esc_html( hama_marine_t( 'contact_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec hm-sec--s","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s"><!-- wp:group {"className":"hm-in hm-split","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-split"><!-- wp:group {"className":"hm-news-l","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-l"><!-- wp:heading {"level":2,"className":"hm-h2 hm-h2--side"} -->
<h2 class="wp-block-heading hm-h2 hm-h2--side"><?php echo esc_html( hama_marine_t( 'contact_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-news-r","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-r"><!-- wp:html -->
<div class="hm-form"><?php
ob_start(); ?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:counter@hama-marine.example?subject=<?php echo rawurlencode( hama_marine_t( 'contact_subject' ) ); ?>"><?php echo esc_html( hama_marine_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec hm-sec--s","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s"><!-- wp:group {"className":"hm-in hm-split","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-split"><!-- wp:group {"className":"hm-news-l","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-l"><!-- wp:heading {"level":2,"className":"hm-h2 hm-h2--side"} -->
<h2 class="wp-block-heading hm-h2 hm-h2--side"><?php echo esc_html( hama_marine_t( 'contact_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-news-r","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-r"><!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'contact_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'contact_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"hm-facts","layout":{"type":"default"}} -->
<div class="wp-block-group hm-facts"><!-- wp:group {"className":"hm-fact","layout":{"type":"default"}} -->
<div class="wp-block-group hm-fact"><!-- wp:paragraph {"className":"hm-fact__d"} -->
<p class="hm-fact__d"><?php echo esc_html( hama_marine_t( 'contact_f1_d' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-fact__t"} -->
<p class="hm-fact__t"><?php echo esc_html( hama_marine_t( 'contact_f1_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-fact","layout":{"type":"default"}} -->
<div class="wp-block-group hm-fact"><!-- wp:paragraph {"className":"hm-fact__d"} -->
<p class="hm-fact__d"><?php echo esc_html( hama_marine_t( 'contact_f2_d' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-fact__t"} -->
<p class="hm-fact__t"><?php echo esc_html( hama_marine_t( 'contact_f2_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-fact","layout":{"type":"default"}} -->
<div class="wp-block-group hm-fact"><!-- wp:paragraph {"className":"hm-fact__d"} -->
<p class="hm-fact__d"><?php echo esc_html( hama_marine_t( 'contact_f3_d' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-fact__t"} -->
<p class="hm-fact__t"><?php echo esc_html( hama_marine_t( 'contact_f3_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec hm-sec--s hm-sec--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s hm-sec--pale"><!-- wp:group {"className":"hm-in hm-split","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-split"><!-- wp:group {"className":"hm-news-l","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-l"><!-- wp:heading {"level":2,"className":"hm-h2 hm-h2--side"} -->
<h2 class="wp-block-heading hm-h2 hm-h2--side"><?php echo esc_html( hama_marine_t( 'contact_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-news-r","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-r"><!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'contact_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'contact_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec hm-sec--s","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s"><!-- wp:group {"className":"hm-in hm-split","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-split"><!-- wp:group {"className":"hm-news-l","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-l"><!-- wp:heading {"level":2,"className":"hm-h2 hm-h2--side"} -->
<h2 class="wp-block-heading hm-h2 hm-h2--side"><?php echo esc_html( hama_marine_t( 'contact_s3_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-news-r","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-r"><!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'contact_s3_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'contact_s3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

