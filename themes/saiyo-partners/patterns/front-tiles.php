<?php
/**
 * Title: Home: three service tiles with a bottom scrim
 * Slug: saiyo-partners/front-tiles
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three abutting 4:5 photo tiles with a charcoal bottom scrim, title, two lines and a white arrow disc.
 */
?>
<!-- wp:group {"className":"sy-tiles","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-tiles"><!-- wp:group {"className":"sy-in sy-tiles__head","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-tiles__head"><!-- wp:paragraph {"className":"sy-label"} -->
<p class="sy-label"><?php echo esc_html( saiyo_partners_t( 'tiles_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"sy-h2"} -->
<h2 class="wp-block-heading sy-h2"><?php echo esc_html( saiyo_partners_t( 'tiles_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-tiles__row sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group sy-tiles__row sp-stagger"><!-- wp:cover {"url":"<?php echo saiyo_partners_img( 'tile-interview.webp' ); ?>","dimRatio":0,"minHeight":600,"minHeightUnit":"px","contentPosition":"bottom left","className":"sy-tile sp-reveal sp-reveal--up","alt":"<?php echo saiyo_partners_a( 'alt_p06' ); ?>"} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left sy-tile sp-reveal sp-reveal--up" style="min-height:600px"><img class="wp-block-cover__image-background" alt="<?php echo saiyo_partners_a( 'alt_p06' ); ?>" src="<?php echo saiyo_partners_img( 'tile-interview.webp' ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"sy-tile__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-tile__in"><!-- wp:heading {"level":3,"className":"sy-h3 sy-h3--w"} -->
<h3 class="wp-block-heading sy-h3 sy-h3--w"><?php echo esc_html( saiyo_partners_t( 'tile1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-tile__p"} -->
<p class="sy-tile__p"><?php echo esc_html( saiyo_partners_t( 'tile1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-tile__go"} -->
<p class="sy-tile__go"><a class="sy-disc sy-disc--w" href="/services/" aria-label="<?php echo saiyo_partners_a( 'a_tile1' ); ?>">→</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --><!-- wp:cover {"url":"<?php echo saiyo_partners_img( 'tile-breakfast-table.webp' ); ?>","dimRatio":0,"minHeight":600,"minHeightUnit":"px","contentPosition":"bottom left","className":"sy-tile sp-reveal sp-reveal--up","alt":"<?php echo saiyo_partners_a( 'alt_p07' ); ?>"} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left sy-tile sp-reveal sp-reveal--up" style="min-height:600px"><img class="wp-block-cover__image-background" alt="<?php echo saiyo_partners_a( 'alt_p07' ); ?>" src="<?php echo saiyo_partners_img( 'tile-breakfast-table.webp' ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"sy-tile__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-tile__in"><!-- wp:heading {"level":3,"className":"sy-h3 sy-h3--w"} -->
<h3 class="wp-block-heading sy-h3 sy-h3--w"><?php echo esc_html( saiyo_partners_t( 'tile2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-tile__p"} -->
<p class="sy-tile__p"><?php echo esc_html( saiyo_partners_t( 'tile2_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-tile__go"} -->
<p class="sy-tile__go"><a class="sy-disc sy-disc--w" href="/hiring-breakfasts/" aria-label="<?php echo saiyo_partners_a( 'a_tile2' ); ?>">→</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --><!-- wp:cover {"url":"<?php echo saiyo_partners_img( 'tile-proofs.webp' ); ?>","dimRatio":0,"minHeight":600,"minHeightUnit":"px","contentPosition":"bottom left","className":"sy-tile sp-reveal sp-reveal--up","alt":"<?php echo saiyo_partners_a( 'alt_p08' ); ?>"} -->
<div class="wp-block-cover has-custom-content-position is-position-bottom-left sy-tile sp-reveal sp-reveal--up" style="min-height:600px"><img class="wp-block-cover__image-background" alt="<?php echo saiyo_partners_a( 'alt_p08' ); ?>" src="<?php echo saiyo_partners_img( 'tile-proofs.webp' ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"sy-tile__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-tile__in"><!-- wp:heading {"level":3,"className":"sy-h3 sy-h3--w"} -->
<h3 class="wp-block-heading sy-h3 sy-h3--w"><?php echo esc_html( saiyo_partners_t( 'tile3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-tile__p"} -->
<p class="sy-tile__p"><?php echo esc_html( saiyo_partners_t( 'tile3_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-tile__go"} -->
<p class="sy-tile__go"><a class="sy-disc sy-disc--w" href="/services/" aria-label="<?php echo saiyo_partners_a( 'a_tile3' ); ?>">→</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
