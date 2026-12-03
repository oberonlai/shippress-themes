<?php
/**
 * Title: Home: stories
 * Slug: kikitori-cohort/front-stories
 * Categories: kikitori-cohort
 * Keywords: home
 * Viewport Width: 1440
 * Description: Three alumni stories: two with a 3:2 photo and one text card on a sunflower tint.
 */
?>
<!-- wp:group {"className":"kc-sec kc-stories","tagName":"section","align":"full","anchor":"stories","layout":{"type":"default"}} -->
<section id="stories" class="wp-block-group alignfull kc-sec kc-stories"><!-- wp:group {"className":"kc-wide ","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide "><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'st_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kikitori_cohort_t( 'st_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"kc-stories__row sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group kc-stories__row sp-stagger"><!-- wp:group {"className":"kc-story sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-story sp-reveal sp-reveal--up"><!-- wp:html -->
<figure class="kc-story__fig"><img src="<?php echo kikitori_cohort_img( 'p11.webp' ); ?>" alt="<?php echo kikitori_cohort_a( 'alt_p11' ); ?>" width="1248" height="832" loading="lazy"/></figure>
<!-- /wp:html --><!-- wp:paragraph {"className":"kc-story__q"} -->
<p class="kc-story__q"><?php echo esc_html( kikitori_cohort_t( 'st1_q' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-story__who"} -->
<p class="kc-story__who"><?php echo esc_html( kikitori_cohort_t( 'st1_who' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-story sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-story sp-reveal sp-reveal--up"><!-- wp:html -->
<figure class="kc-story__fig"><img src="<?php echo kikitori_cohort_img( 'p12.webp' ); ?>" alt="<?php echo kikitori_cohort_a( 'alt_p12' ); ?>" width="1248" height="832" loading="lazy"/></figure>
<!-- /wp:html --><!-- wp:paragraph {"className":"kc-story__q"} -->
<p class="kc-story__q"><?php echo esc_html( kikitori_cohort_t( 'st2_q' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-story__who"} -->
<p class="kc-story__who"><?php echo esc_html( kikitori_cohort_t( 'st2_who' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-story kc-story--tint sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-story kc-story--tint sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kc-story__q"} -->
<p class="kc-story__q"><?php echo esc_html( kikitori_cohort_t( 'st3_q' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-story__who"} -->
<p class="kc-story__who"><?php echo esc_html( kikitori_cohort_t( 'st3_who' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->