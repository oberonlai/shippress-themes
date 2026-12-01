<?php
/**
 * Title: Home: sample tray, a two-up gallery and a parallax bench band
 * Slug: fuda-signworks/front-samples
 * Categories: fuda-signworks
 * Keywords: signage, samples, fixings, parallax
 * Viewport Width: 1440
 * Description: Two 5:4 photographs with small captions, then a full-width bench photograph that moves slowly under a still white card at the bottom left.
 */
?>
<!-- wp:group {"className":"fs-sec fs-samples","tagName":"section","align":"full","anchor":"samples","layout":{"type":"default"}} -->
<section id="samples" class="wp-block-group alignfull fs-sec fs-samples"><!-- wp:group {"className":"fs-in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:html -->
<?php echo fuda_signworks_icon( 'flourish' ); ?>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'samples_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-two sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group fs-two sp-stagger"><!-- wp:group {"className":"fs-two__i sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-two__i sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"fs-photo fs-photo--54"} -->
<figure class="wp-block-image size-full fs-photo fs-photo--54"><img src="<?php echo fuda_signworks_img( 'p11.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p11' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"fs-cap"} -->
<p class="fs-cap"><?php echo esc_html( fuda_signworks_t( 'samples_cap1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-two__i sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-two__i sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"fs-photo fs-photo--54"} -->
<figure class="wp-block-image size-full fs-photo fs-photo--54"><img src="<?php echo fuda_signworks_img( 'p12.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p12' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"fs-cap"} -->
<p class="fs-cap"><?php echo esc_html( fuda_signworks_t( 'samples_cap2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:cover {"url":"<?php echo fuda_signworks_img( 'p13.webp' ); ?>","dimRatio":0,"isUserOverlayColor":true,"minHeight":72,"minHeightUnit":"vh","contentPosition":"bottom left","align":"full","className":"fs-band sp-parallax","style":{"color":{}}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left fs-band sp-parallax" style="min-height:72vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo fuda_signworks_a( 'alt_p13' ); ?>" src="<?php echo fuda_signworks_img( 'p13.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"fs-band__card","layout":{"type":"default"}} -->
<div class="wp-block-group fs-band__card"><!-- wp:group {"className":"fs-word","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word"><!-- wp:heading {"level":3,"className":"fs-h3 fs-h3--word"} -->
<h3 class="wp-block-heading fs-h3 fs-h3--word"><?php echo esc_html( fuda_signworks_t( 'samples_card_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"fs-band__p"} -->
<p class="fs-band__p"><?php echo esc_html( fuda_signworks_t( 'samples_card' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-textlink"} -->
<p class="fs-textlink"><a href="#visit"><?php echo esc_html( fuda_signworks_t( 'samples_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></section>
<!-- /wp:group -->
