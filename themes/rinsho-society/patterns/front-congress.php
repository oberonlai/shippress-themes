<?php
/**
 * Title: Front: annual congress
 * Slug: rinsho-society/front-congress
 * Categories: rinsho-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed parallax photograph of the plenary hall with no text on it, then the ink statement panel repeated: inset 12 percent, bleeding right, with the congress dates and the registration link.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rs-congress","layout":{"type":"default"},"anchor":"congress"} -->
<section id="congress" class="wp-block-group alignfull rs-congress"><!-- wp:group {"className":"rs-congress__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group rs-congress__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo rinsho_society_img( 'plenary-hall.webp' ); ?>" alt="<?php echo esc_attr( 'Audience silhouettes face a softly lit congress hall stage.' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-inkpanel rs-inkpanel--congress","layout":{"type":"default"}} -->
<div class="wp-block-group rs-inkpanel rs-inkpanel--congress"><!-- wp:paragraph {"className":"rs-eyebrow"} -->
<p class="rs-eyebrow"><?php echo wp_kses_post( rinsho_society_t( 'k98d51c94' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"rs-h2 rs-h2--onink"} -->
<h2 class="wp-block-heading rs-h2 rs-h2--onink"><?php echo wp_kses_post( rinsho_society_t( 'kfa114317' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-lede"} -->
<p class="rs-lede"><?php echo wp_kses_post( rinsho_society_t( 'kdc5443a8' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-lede rs-lede--small"} -->
<p class="rs-lede rs-lede--small"><?php echo wp_kses_post( rinsho_society_t( 'k47c73ac0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"rs-inkpanel__row","layout":{"type":"default"}} -->
<div class="wp-block-group rs-inkpanel__row"><!-- wp:buttons {"className":"rs-cta"} -->
<div class="wp-block-buttons rs-cta"><!-- wp:button {"className":"rs-pill"} -->
<div class="wp-block-button rs-pill"><a class="wp-block-button__link wp-element-button" href="/congress/"><?php echo wp_kses_post( rinsho_society_t( 'k5f692bc6' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
