<?php
/**
 * Title: The Cloth Letter: subscribe page
 * Slug: tanmono-fabrics/inner-newsletter
 * Categories: tanmono-fabrics
 * Inserter: no
 * Viewport Width: 1440
 * Description: The newsletter page: a photograph of a thread being pulled, what the monthly letter holds and the subscription slot.
 */
?>
<!-- wp:group {"className":"tf-win sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group tf-win sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tanmono_fabrics_img( 'p17-pulled-thread.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p17' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"tf-sec tf-inner","layout":{"type":"default"}} -->
<section class="wp-block-group tf-sec tf-inner"><!-- wp:group {"className":"tf-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group tf-wrap"><!-- wp:heading {"level":1,"className":"tf-h1 tf-h1--inner"} -->
<h1 class="wp-block-heading tf-h1 tf-h1--inner"><?php echo esc_html( tanmono_fabrics_t( 'nlp_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-lede"} -->
<p class="tf-lede"><?php echo esc_html( tanmono_fabrics_t( 'nlp_lede' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<ul class="tf-list"><li><?php echo esc_html( tanmono_fabrics_t( 'nlp_1' ) ); ?></li><li><?php echo esc_html( tanmono_fabrics_t( 'nlp_2' ) ); ?></li><li><?php echo esc_html( tanmono_fabrics_t( 'nlp_3' ) ); ?></li></ul>
<!-- /wp:html -->

<!-- wp:pattern {"slug":"tanmono-fabrics/newsletter-form"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
