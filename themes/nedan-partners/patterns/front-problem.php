<?php
/**
 * Title: Home: the problem, photo, text, photo
 * Slug: nedan-partners/front-problem
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Description: On the glow ground: a photo, a text column and a second photo set higher, with the problem in three short paragraphs.
 */
?>
<!-- wp:group {"className":"np-problem","tagName":"section","anchor":"problem","align":"full","layout":{"type":"default"}} -->
<section id="problem" class="wp-block-group alignfull np-problem">
<!-- wp:group {"className":"np-wrap np-problem__row sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-problem__row sp-stagger"><!-- wp:group {"className":"np-problem__a1 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group np-problem__a1 sp-reveal sp-reveal--up"><!-- wp:group {"className":"np-par np-par--a1 sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group np-par np-par--a1 sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-photo"} -->
<figure class="wp-block-image size-full np-photo"><img src="<?php echo nedan_partners_img( 'a1.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_a1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-problem__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group np-problem__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"np-eyebrow"} -->
<p class="np-eyebrow"><?php echo esc_html( nedan_partners_t( 'pr_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"np-h2"} -->
<h2 class="wp-block-heading np-h2"><?php echo esc_html( nedan_partners_t( 'pr_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'pr_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'pr_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'pr_p3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"np-btns"} -->
<div class="wp-block-buttons np-btns"><!-- wp:button {"className":"np-btn"} -->
<div class="wp-block-button np-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo nedan_partners_url( '/about/' ); ?>"><?php echo esc_html( nedan_partners_t( 'pr_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-problem__a2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group np-problem__a2 sp-reveal sp-reveal--up"><!-- wp:group {"className":"np-par np-par--a2 sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group np-par np-par--a2 sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-photo"} -->
<figure class="wp-block-image size-full np-photo"><img src="<?php echo nedan_partners_img( 'a2.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_a2' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
