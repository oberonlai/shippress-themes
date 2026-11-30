<?php
/**
 * Title: Home: split photo hero over a booking strip
 * Slug: keikan-planning/front-hero
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Description: White text column left, a documentary photograph with a slow two-still cross-fade bleeding off the right edge, dots and a pause toggle, and a three-cell hairline booking strip under the photo that carries the one request link.
 */
?>
<!-- wp:group {"className":"kp-hero","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-hero"><!-- wp:group {"className":"kp-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group kp-hero__text"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'hero_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'hero_since' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kp-h1"} -->
<h1 class="wp-block-heading kp-h1"><?php echo keikan_planning_lines( 'hero_h1' ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-lede"} -->
<p class="kp-lede"><?php echo esc_html( keikan_planning_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-chev kp-chev--solo"} -->
<p class="kp-chev kp-chev--solo"><a href="#note"><span class="kp-chev__c" aria-hidden="true"></span><span class="kp-chev__t"><?php echo esc_html( keikan_planning_t( 'hero_link' ) ); ?></span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="kp-hero__photo"><div class="kp-hero__stills"><img class="kp-still kp-still--a" src="<?php echo keikan_planning_img( 'p01-hero-plan.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p01' ); ?>"/><img class="kp-still kp-still--b" src="<?php echo keikan_planning_img( 'p02-hero-survey.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p02' ); ?>" aria-hidden="true"/></div><div class="kp-pager"><span class="kp-dot kp-dot--a" aria-hidden="true"></span><span class="kp-dot kp-dot--b" aria-hidden="true"></span><label class="kp-pause"><input type="checkbox" aria-label="<?php echo keikan_planning_a( 'pager_pause' ); ?>"/><span class="kp-pause__bars" aria-hidden="true"></span></label></div></div>
<!-- /wp:html --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-strip","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kp-strip"><!-- wp:group {"className":"kp-in kp-strip__in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in kp-strip__in"><!-- wp:group {"className":"kp-cell","layout":{"type":"default"}} -->
<div class="wp-block-group kp-cell"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'strip_1_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'strip_1_c' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><?php echo esc_html( keikan_planning_t( 'strip_1_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-cell","layout":{"type":"default"}} -->
<div class="wp-block-group kp-cell"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'strip_2_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'strip_2_c' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><?php echo esc_html( keikan_planning_t( 'strip_2_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-cell kp-cell--cta","layout":{"type":"default"}} -->
<div class="wp-block-group kp-cell kp-cell--cta"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'strip_3_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'strip_3_c' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><a class="kp-stretch" href="<?php echo keikan_planning_url( '/request/' ); ?>"><?php echo esc_html( keikan_planning_t( 'cta_request' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
