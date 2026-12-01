<?php
/**
 * Title: Home: sites we sign, three flush square tiles at stepped offsets
 * Slug: fuda-signworks/front-sites
 * Categories: fuda-signworks
 * Keywords: signage, hospital, school, retail
 * Viewport Width: 1440
 * Description: Three square photographs touching each other and both viewport edges at 0 / +44 / -50 px offsets, caption bottom-left and a thin arrow bottom-right, then a pill button.
 */
?>
<!-- wp:group {"className":"fs-sec fs-sites","tagName":"section","align":"full","anchor":"sites","layout":{"type":"default"}} -->
<section id="sites" class="wp-block-group alignfull fs-sec fs-sites"><!-- wp:group {"className":"fs-in fs-sites__head","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-sites__head"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:html -->
<?php echo fuda_signworks_icon( 'flourish' ); ?>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'sites_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"fs-sites__lead sp-reveal sp-reveal--up"} -->
<p class="fs-sites__lead sp-reveal sp-reveal--up"><?php echo esc_html( fuda_signworks_t( 'sites_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-tiles sp-stagger","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fs-tiles sp-stagger"><!-- wp:group {"className":"fs-tile fs-tile--1 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--1 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p08.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p08' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'site1_cat' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'site1_title' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-tile fs-tile--2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--2 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p09.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p09' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'site2_cat' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'site2_title' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-tile fs-tile--3 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--3 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p10.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p10' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'site3_cat' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'site3_title' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"fs-sites__more","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons fs-sites__more"><!-- wp:button {"className":"fs-btn fs-btn--arrow fs-btn--sm"} -->
<div class="wp-block-button fs-btn fs-btn--arrow fs-btn--sm"><a class="wp-block-button__link wp-element-button" href="<?php echo fuda_signworks_url( '/sites/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'sites_more' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
