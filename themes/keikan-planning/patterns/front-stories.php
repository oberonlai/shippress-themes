<?php
/**
 * Title: Home: three site stories (row that bleeds off the right edge)
 * Slug: keikan-planning/front-stories
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Description: Three 3:2 case cards in a scroll-snap row that runs past the right viewport edge with the third card peeking.
 */
?>
<!-- wp:group {"className":"kp-sec kp-sec--stories","tagName":"section","align":"full","anchor":"stories","layout":{"type":"default"}} -->
<section id="stories" class="wp-block-group alignfull kp-sec kp-sec--stories"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-row","layout":{"type":"default"}} -->
<div class="wp-block-group kp-row"><!-- wp:group {"className":"kp-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group kp-row__t"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'stories_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'stories_no' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'stories_h2' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"kp-chev"} -->
<p class="kp-chev"><a href="<?php echo keikan_planning_url( '/field-notes/' ); ?>"><span class="kp-chev__t"><?php echo esc_html( keikan_planning_t( 'stories_more' ) ); ?></span><span class="kp-chev__c" aria-hidden="true"></span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-bleed sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bleed sp-reveal sp-reveal--up"><!-- wp:group {"className":"kp-bleed__row","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bleed__row"><!-- wp:group {"className":"kp-case","layout":{"type":"default"}} -->
<div class="wp-block-group kp-case"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-case__photo"} -->
<figure class="wp-block-image size-full kp-case__photo"><img src="<?php echo keikan_planning_img( 'p11-corner-shop.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p11' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kp-label kp-label--sm"} -->
<p class="kp-label kp-label--sm"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'case_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'case_date' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"kp-case__t"} -->
<h3 class="wp-block-heading kp-case__t"><?php echo esc_html( keikan_planning_t( 'case1_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small"><?php echo esc_html( keikan_planning_t( 'case1_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-case","layout":{"type":"default"}} -->
<div class="wp-block-group kp-case"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-case__photo"} -->
<figure class="wp-block-image size-full kp-case__photo"><img src="<?php echo keikan_planning_img( 'p12-rear-extension.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p12' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kp-label kp-label--sm"} -->
<p class="kp-label kp-label--sm"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'case_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'case_date' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"kp-case__t"} -->
<h3 class="wp-block-heading kp-case__t"><?php echo esc_html( keikan_planning_t( 'case2_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small"><?php echo esc_html( keikan_planning_t( 'case2_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-case","layout":{"type":"default"}} -->
<div class="wp-block-group kp-case"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-case__photo"} -->
<figure class="wp-block-image size-full kp-case__photo"><img src="<?php echo keikan_planning_img( 'p13-warehouse.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p13' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kp-label kp-label--sm"} -->
<p class="kp-label kp-label--sm"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'case_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'case_date' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"kp-case__t"} -->
<h3 class="wp-block-heading kp-case__t"><?php echo esc_html( keikan_planning_t( 'case3_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small"><?php echo esc_html( keikan_planning_t( 'case3_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
