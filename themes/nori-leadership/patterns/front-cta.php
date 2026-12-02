<?php
/**
 * Title: Home: closing call to action
 * Slug: nori-leadership/front-cta
 * Categories: nori-leadership
 * Keywords: coaching, leadership, manager
 * Viewport Width: 1440
 * Description: Home: ink band with sawtooth edge and booking details
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"nl-ink nl-cta","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nl-ink nl-cta"><!-- wp:html -->
<svg class="nori-seam nori-seam--up" viewBox="0 0 1000 75" preserveAspectRatio="none" aria-hidden="true" focusable="false"><polygon points="0,0 0,75 100,75"/><polygon points="100,0 100,75 200,75"/><polygon points="200,0 200,75 300,75"/><polygon points="300,0 300,75 400,75"/><polygon points="400,0 400,75 500,75"/><polygon points="500,0 500,75 600,75"/><polygon points="600,0 600,75 700,75"/><polygon points="700,0 700,75 800,75"/><polygon points="800,0 800,75 900,75"/><polygon points="900,0 900,75 1000,75"/></svg>
<!-- /wp:html -->

<!-- wp:group {"className":"nl-ink__body nl-cta__body","layout":{"type":"default"}} -->
<div class="wp-block-group nl-ink__body nl-cta__body"><!-- wp:group {"className":"nl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group nl-wrap"><!-- wp:group {"className":"nl-cta__grid","layout":{"type":"default"}} -->
<div class="wp-block-group nl-cta__grid"><!-- wp:group {"className":"nl-cta__l","layout":{"type":"default"}} -->
<div class="wp-block-group nl-cta__l"><!-- wp:heading {"level":2,"className":"nl-cta__h sp-reveal sp-reveal--up nl-rise"} -->
<h2 class="wp-block-heading nl-cta__h sp-reveal sp-reveal--up nl-rise"><span class="nl-l"><?php echo esc_html( nori_leadership_t( 'cta_h1' ) ); ?></span><span class="nl-l nl-step"><?php echo esc_html( nori_leadership_t( 'cta_h2' ) ); ?></span></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-cta__r","layout":{"type":"default"}} -->
<div class="wp-block-group nl-cta__r"><!-- wp:heading {"level":4,"className":"nl-cta__k"} -->
<h4 class="wp-block-heading nl-cta__k"><?php echo esc_html( nori_leadership_t( 'cta_hours_h' ) ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nl-cta__t"} -->
<p class="nl-cta__t"><?php echo esc_html( nori_leadership_t( 'cta_hours' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":4,"className":"nl-cta__k"} -->
<h4 class="wp-block-heading nl-cta__k"><?php echo esc_html( nori_leadership_t( 'cta_addr_h' ) ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nl-cta__t"} -->
<p class="nl-cta__t"><?php echo esc_html( nori_leadership_t( 'cta_addr' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"nl-btns"} -->
<div class="wp-block-buttons nl-btns"><!-- wp:button {"className":"nl-btn nl-btn--arrow nl-btn--on-ink"} -->
<div class="wp-block-button nl-btn nl-btn--arrow nl-btn--on-ink"><a class="wp-block-button__link wp-element-button" href="<?php echo nori_leadership_url( '/first-conversation/' ); ?>"><?php echo esc_html( nori_leadership_t( 'cta_btn' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
