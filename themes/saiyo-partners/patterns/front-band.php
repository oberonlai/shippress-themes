<?php
/**
 * Title: Home: parallax workshop band with a white quote card
 * Slug: saiyo-partners/front-band
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed workshop photo moving slowly behind a static white card.
 */
?>
<!-- wp:cover {"url":"<?php echo saiyo_partners_img( 'band-workshop.webp' ); ?>","dimRatio":15,"overlayColor":"charcoal","isUserOverlayColor":true,"minHeight":640,"minHeightUnit":"px","contentPosition":"center left","align":"full","className":"sy-band sp-parallax","alt":"<?php echo saiyo_partners_a( 'alt_p09' ); ?>"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-center-left sy-band sp-parallax" style="min-height:640px"><img class="wp-block-cover__image-background" alt="<?php echo saiyo_partners_a( 'alt_p09' ); ?>" src="<?php echo saiyo_partners_img( 'band-workshop.webp' ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-charcoal-background-color has-background-dim-15 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"sy-in sy-band__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-band__in"><!-- wp:group {"className":"sy-band__card","layout":{"type":"default"}} -->
<div class="wp-block-group sy-band__card"><!-- wp:paragraph {"className":"sy-label"} -->
<p class="sy-label"><?php echo esc_html( saiyo_partners_t( 'band_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sy-h3"} -->
<h3 class="wp-block-heading sy-h3"><?php echo esc_html( saiyo_partners_t( 'band_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-band__p"} -->
<p class="sy-band__p"><?php echo esc_html( saiyo_partners_t( 'band_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-band__who"} -->
<p class="sy-band__who"><?php echo esc_html( saiyo_partners_t( 'band_who' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
