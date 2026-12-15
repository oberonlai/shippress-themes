<?php
/**
 * Title: Page: services
 * Slug: saiyo-partners/page-services
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Services page: three tiles and three accounts.
 */
?>
<!-- wp:group {"className":"sy-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-phead"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:paragraph {"className":"sy-label"} -->
<p class="sy-label"><?php echo esc_html( saiyo_partners_t( 'c_services_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sy-h1 sy-h1--page"} -->
<h1 class="wp-block-heading sy-h1 sy-h1--page"><?php echo esc_html( saiyo_partners_t( 'c_services_t' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-lead"} -->
<p class="sy-lead"><?php echo esc_html( saiyo_partners_t( 'c_services_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-nbar","layout":{"type":"default"}} -->
<div class="wp-block-group sy-nbar"><!-- wp:paragraph {"className":"sy-chip sy-chip--line"} -->
<p class="sy-chip sy-chip--line"><?php echo esc_html( saiyo_partners_t( 'nx_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-nbar__t"} -->
<p class="sy-nbar__t"><a href="/hiring-breakfasts/"><?php echo esc_html( saiyo_partners_t( 'nx_services' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-bar__go"} -->
<p class="sy-bar__go"><a class="sy-disc" href="/hiring-breakfasts/" aria-label="<?php echo saiyo_partners_a( 'nx_go' ); ?>">→</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-tiles","tagName":"section","align":"full","layout":{"type":"default"}} -->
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
<p class="sy-tile__go"><a class="sy-disc sy-disc--w" href="/services/interviews/" aria-label="<?php echo saiyo_partners_a( 'a_tile1' ); ?>">→</a></p>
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
<p class="sy-tile__go"><a class="sy-disc sy-disc--w" href="/hiring-breakfasts/" aria-label="<?php echo saiyo_partners_a( 'a_tile3' ); ?>">→</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-csw","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-csw"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:group {"className":"sy-cs__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__in"><!-- wp:group {"className":"sy-cs__l","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__l"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s"><?php echo esc_html( saiyo_partners_t( 'c_services_s0_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_services_s0_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_services_s0_b2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-link"} -->
<p class="sy-link"><a href="/services/interviews/"><?php echo esc_html( saiyo_partners_t( 'more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__in"><!-- wp:group {"className":"sy-cs__l","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__l"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s"><?php echo esc_html( saiyo_partners_t( 'c_services_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_services_s1_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_services_s1_b2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-link"} -->
<p class="sy-link"><a href="/hiring-breakfasts/"><?php echo esc_html( saiyo_partners_t( 'more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__in"><!-- wp:group {"className":"sy-cs__l","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__l"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s"><?php echo esc_html( saiyo_partners_t( 'c_services_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_services_s2_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_services_s2_b2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-link"} -->
<p class="sy-link"><a href="/services/careers-pages/"><?php echo esc_html( saiyo_partners_t( 'more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-cta","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cta"><!-- wp:group {"className":"sy-in sy-cta__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-cta__in"><!-- wp:paragraph {"className":"sy-cta__t"} -->
<p class="sy-cta__t"><a href="/contact/"><?php echo esc_html( saiyo_partners_t( 'cta_t' ) ); ?><svg class="sy-arrow" viewBox="0 0 28 28" width="28" height="28" aria-hidden="true"><path d="M7 21 21 7M10 7h11v11" fill="none" stroke="currentColor" stroke-width="3"/></svg></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cta__s"} -->
<p class="sy-cta__s"><span><?php echo esc_html( saiyo_partners_t( 'cta_s' ) ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
