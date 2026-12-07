<?php
/**
 * Title: Home: one diagnostic with its price
 * Slug: nedan-partners/front-diagnostic
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Description: Mist band: a photo on the left, the single way to start on the right with four rows, one price and a booking pill.
 */
?>
<!-- wp:group {"className":"np-diag","tagName":"section","anchor":"diagnostic","align":"full","layout":{"type":"default"}} -->
<section id="diagnostic" class="wp-block-group alignfull np-diag">
<!-- wp:group {"className":"np-wrap np-diag__grid","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-diag__grid"><!-- wp:group {"className":"np-diag__img sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group np-diag__img sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-photo"} -->
<figure class="wp-block-image size-full np-photo"><img src="<?php echo nedan_partners_img( 'd1.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_d1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-diag__txt","layout":{"type":"default"}} -->
<div class="wp-block-group np-diag__txt"><!-- wp:paragraph {"className":"np-label"} -->
<p class="np-label"><?php echo esc_html( nedan_partners_t( 'dg_label' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"np-h2"} -->
<h2 class="wp-block-heading np-h2"><?php echo esc_html( nedan_partners_t( 'dg_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'dg_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="np-ticks"><li><?php echo esc_html( nedan_partners_t( 'dg_r1' ) ); ?></li><li><?php echo esc_html( nedan_partners_t( 'dg_r2' ) ); ?></li><li><?php echo esc_html( nedan_partners_t( 'dg_r3' ) ); ?></li><li><?php echo esc_html( nedan_partners_t( 'dg_r4' ) ); ?></li></ul>
<!-- /wp:html -->
<!-- wp:group {"className":"np-price","layout":{"type":"default"}} -->
<div class="wp-block-group np-price"><!-- wp:paragraph {"className":"np-price__n"} -->
<p class="np-price__n"><?php echo esc_html( nedan_partners_t( 'dg_price' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-price__t"} -->
<p class="np-price__t"><?php echo esc_html( nedan_partners_t( 'dg_price_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-diag__act","layout":{"type":"default"}} -->
<div class="wp-block-group np-diag__act"><!-- wp:buttons {"className":"np-btns"} -->
<div class="wp-block-buttons np-btns"><!-- wp:button {"className":"np-pill"} -->
<div class="wp-block-button np-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo nedan_partners_url( '/diagnostic/' ); ?>"><?php echo esc_html( nedan_partners_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"np-uline np-uline--dark"} -->
<p class="np-uline np-uline--dark"><a href="<?php echo nedan_partners_url( '/fees/' ); ?>"><?php echo esc_html( nedan_partners_t( 'dg_fees' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
