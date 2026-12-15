<?php
/**
 * Title: Home: the drawer
 * Slug: genko-coach/front-drawer
 * Categories: genko-coach
 * Keywords: essay, drawer, narrative
 * Viewport Width: 1440
 * Description: A vertical section label, a three-paragraph essay with a drop cap and one photograph with a caption.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"drawer","className":"gk-sec gk-drawer","layout":{"type":"default"}} -->
<section id="drawer" class="wp-block-group alignfull gk-sec gk-drawer"><!-- wp:group {"className":"gk-drawer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group gk-drawer__grid"><!-- wp:paragraph {"className":"gk-vlabel"} -->
<p class="gk-vlabel"><?php echo esc_html( genko_coach_t( 'lbl_drawer' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"gk-essay sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group gk-essay sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"gk-h2 gk-essay__h"} -->
<h2 class="wp-block-heading gk-h2 gk-essay__h"><?php echo esc_html( genko_coach_t( 'drawer_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-dropcap"} -->
<p class="gk-dropcap"><?php echo esc_html( genko_coach_t( 'drawer_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'drawer_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'drawer_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-drawer__fig sp-reveal sp-reveal--up"} -->
<figure class="wp-block-image size-full gk-drawer__fig sp-reveal sp-reveal--up"><img src="<?php echo genko_coach_img( 'drawer.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p03' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html( genko_coach_t( 'drawer_cap' ) ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
