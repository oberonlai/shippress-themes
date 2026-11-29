<?php
/**
 * Title: At the counter: photograph, address and hours
 * Slug: tanmono-fabrics/front-counter
 * Categories: tanmono-fabrics
 * Viewport Width: 1440
 * Description: A wide photograph of the thread drawers beside the haberdashery counter text, the address and the opening hours as a definition list.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"counter","className":"tf-sec tf-sec--counter","layout":{"type":"default"}} -->
<section id="counter" class="wp-block-group tf-sec tf-sec--counter"><!-- wp:group {"className":"tf-wrap tf-counter","layout":{"type":"default"}} -->
<div class="wp-block-group tf-wrap tf-counter"><!-- wp:group {"className":"tf-counter__ph sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tf-counter__ph sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tanmono_fabrics_img( 'p14-thread-drawers.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p14' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tf-counter__tx sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tf-counter__tx sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"tf-h2"} -->
<h2 class="wp-block-heading tf-h2"><?php echo esc_html( tanmono_fabrics_t( 'ct_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'ct_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<dl class="tf-dl"><div><dt><?php echo esc_html( tanmono_fabrics_t( 'ct_addr_l' ) ); ?></dt><dd><?php echo esc_html( tanmono_fabrics_t( 'ct_addr' ) ); ?></dd></div><div><dt><?php echo esc_html( tanmono_fabrics_t( 'ct_hours_l' ) ); ?></dt><dd><span><b><?php echo esc_html( tanmono_fabrics_t( 'ct_h1' ) ); ?></b> <?php echo esc_html( tanmono_fabrics_t( 'ct_v1' ) ); ?></span><span><b><?php echo esc_html( tanmono_fabrics_t( 'ct_h2' ) ); ?></b> <?php echo esc_html( tanmono_fabrics_t( 'ct_v2' ) ); ?></span><span><b><?php echo esc_html( tanmono_fabrics_t( 'ct_h3' ) ); ?></b> <?php echo esc_html( tanmono_fabrics_t( 'ct_v3' ) ); ?></span><span><b><?php echo esc_html( tanmono_fabrics_t( 'ct_h4' ) ); ?></b> <?php echo esc_html( tanmono_fabrics_t( 'ct_v4' ) ); ?></span></dd></div></dl>
<!-- /wp:html -->

<!-- wp:html -->
<p class="tf-more"><a href="<?php echo esc_url( home_url( '/haberdashery/' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'ct_link' ) ); ?></a></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
