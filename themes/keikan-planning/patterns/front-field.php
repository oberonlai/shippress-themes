<?php
/**
 * Title: Home: field notes (latest three posts)
 * Slug: keikan-planning/front-field
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Description: The newest post as a flat wisteria card on the left and two older posts as hairline-boxed cells.
 */
?>
<!-- wp:group {"className":"kp-sec kp-sec--field","tagName":"section","align":"full","anchor":"field-notes","layout":{"type":"default"}} -->
<section id="field-notes" class="wp-block-group alignfull kp-sec kp-sec--field"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-row","layout":{"type":"default"}} -->
<div class="wp-block-group kp-row"><!-- wp:group {"className":"kp-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group kp-row__t"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'field_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'field_no' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'field_h2' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"kp-chev"} -->
<p class="kp-chev"><a href="<?php echo keikan_planning_url( '/field-notes/' ); ?>"><span class="kp-chev__t"><?php echo esc_html( keikan_planning_t( 'field_more' ) ); ?></span><span class="kp-chev__c" aria-hidden="true"></span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"kp-fq sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-query kp-fq sp-reveal sp-reveal--up"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"kp-fcard","layout":{"type":"default"}} -->
<div class="wp-block-group kp-fcard"><!-- wp:group {"className":"kp-fcard__meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group kp-fcard__meta"><!-- wp:post-terms {"term":"category","className":"kp-label__t"} /-->

<!-- wp:post-date {"className":"kp-label__n"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true,"className":"kp-fcard__t"} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":28,"className":"kp-small"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
