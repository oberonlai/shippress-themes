<?php
/**
 * Title: Archive: field notes
 * Slug: keikan-planning/archive-notes
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Description: Plain header and the latest field notes as a flat card beside boxed cells, with pagination and three short notes on how to read the entries.
 */
?>
<!-- wp:group {"className":"kp-ph kp-ph--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-ph kp-ph--plain"><!-- wp:group {"className":"kp-ph__text","layout":{"type":"default"}} -->
<div class="wp-block-group kp-ph__text"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'fn_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'fn_label_n' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kp-h1 kp-h1--ph"} -->
<h1 class="wp-block-heading kp-h1 kp-h1--ph"><?php echo esc_html( keikan_planning_t( 'fn_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-lede"} -->
<p class="kp-lede"><?php echo esc_html( keikan_planning_t( 'fn_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec kp-sec--pale kp-archive","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec kp-sec--pale kp-archive"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"kp-fq","layout":{"type":"default"}} -->
<div class="wp-block-query kp-fq"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"kp-fcard","layout":{"type":"default"}} -->
<div class="wp-block-group kp-fcard"><!-- wp:group {"className":"kp-fcard__meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group kp-fcard__meta"><!-- wp:post-terms {"term":"category","className":"kp-label__t"} /-->

<!-- wp:post-date {"className":"kp-label__n"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true,"className":"kp-fcard__t"} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":28,"className":"kp-small"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"className":"kp-pager-nav","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( keikan_planning_t( 'fn_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'fn_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'no_01' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'fn_1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fn_1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fn_1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'fn_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'no_02' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'fn_2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fn_2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fn_2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'fn_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'no_03' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'fn_3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fn_3_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fn_3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
