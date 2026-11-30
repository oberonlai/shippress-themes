<?php
/**
 * Title: Home: Lift first, sticky photo beside the narrative
 * Slug: kuren-college/front-lift
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Description: A 4:5 yard photograph that stays in view beside the caps title, an italic tagline, four narrative paragraphs and two inline photographs.
 */
?>
<!-- wp:group {"className":"kc-lift","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-lift"><!-- wp:group {"className":"kc-in kc-in--wide kc-lift__grid","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-in--wide kc-lift__grid"><!-- wp:group {"className":"kc-lift__media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-lift__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-photo--45"} -->
<figure class="wp-block-image size-full kc-photo kc-photo--45"><img src="<?php echo kuren_college_img( 'p04-ground-probe.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-lift__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-lift__text"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'lift_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-tagline"} -->
<p class="kc-tagline"><?php echo esc_html( kuren_college_t( 'lift_tag' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'lift_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'lift_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-photo--32"} -->
<figure class="wp-block-image size-full kc-photo kc-photo--32"><img src="<?php echo kuren_college_img( 'p05-sling-hook.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p05' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'lift_p3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-photo--32"} -->
<figure class="wp-block-image size-full kc-photo kc-photo--32"><img src="<?php echo kuren_college_img( 'p06-hand-signal.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p06' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'lift_p4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"kc-actions"} -->
<div class="wp-block-buttons kc-actions"><!-- wp:button {"className":"kc-btn kc-btn--line"} -->
<div class="wp-block-button kc-btn kc-btn--line"><a class="wp-block-button__link wp-element-button" href="<?php echo kuren_college_url( '/course-week/' ); ?>"><?php echo esc_html( kuren_college_t( 'lift_btn' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
