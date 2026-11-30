<?php
/**
 * Title: Home: practice intro in a narrow column
 * Slug: keikan-planning/front-site
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Description: Label, H2, two narrative paragraphs and a 3:2 photograph with a caption in a 720px column.
 */
?>
<!-- wp:group {"className":"kp-sec kp-sec--col","tagName":"section","align":"full","anchor":"site-read","layout":{"type":"default"}} -->
<section id="site-read" class="wp-block-group alignfull kp-sec kp-sec--col"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'site_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'site_since' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'site_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'site_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'site_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-photo kp-photo--32"} -->
<figure class="wp-block-image size-full kp-photo kp-photo--32"><img src="<?php echo keikan_planning_img( 'p03-pavement.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p03' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html( keikan_planning_t( 'site_cap' ) ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
