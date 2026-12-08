<?php
/**
 * Title: Front: sample the syllabus
 * Slug: kimeru-academy/front-sampler
 * Categories: kimeru-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Cool-grey block: hahow-style course cards with type chips, a ribbon on the sampled session and the list of all twelve sessions.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"syllabus","className":"ki-sec ki-sec--ground ki-sampler","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec ki-sec--ground ki-sampler" id="syllabus"><!-- wp:group {"className":"ki-in ki-in--1140","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1140"><!-- wp:group {"className":"ki-sh","layout":{"type":"default"}} -->
<div class="wp-block-group ki-sh"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ki-sh__h"} -->
<h2 class="wp-block-heading ki-sh__h has-x-large-font-size"><?php echo esc_html( kimeru_academy_t( 'samp_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-sh__cap"} -->
<p class="ki-sh__cap"><?php echo esc_html( kimeru_academy_t( 'samp_cap' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-sh__more"} -->
<p class="ki-sh__more"><a href="/syllabus/"><?php echo esc_html( kimeru_academy_t( 'samp_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-cards ki-cards--3 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ki-cards ki-cards--3 sp-stagger"><!-- wp:group {"className":"ki-card ki-card--sample sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ki-card ki-card--sample sp-reveal sp-reveal--up"><!-- wp:group {"className":"ki-card__media","layout":{"type":"default"}} -->
<div class="wp-block-group ki-card__media"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ki-card__img"} -->
<figure class="wp-block-image size-large ki-card__img"><img src="<?php echo kimeru_academy_img( 'img-03.webp' ); ?>" alt="<?php echo kimeru_academy_a( 'alt_img03' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ki-ribbon"} -->
<p class="ki-ribbon"><?php echo esc_html( kimeru_academy_t( 'ribbon_sampled' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group ki-card__body"><!-- wp:paragraph {"className":"ki-chip ki-chip--mint"} -->
<p class="ki-chip ki-chip--mint"><?php echo esc_html( kimeru_academy_t( 'chip_discovery' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"fontSize":"card","className":"ki-card__t"} -->
<h3 class="wp-block-heading ki-card__t has-card-font-size"><?php echo esc_html( kimeru_academy_t( 'sess_1' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-by"} -->
<p class="ki-by"><?php echo esc_html( kimeru_academy_t( 'by_tomasz' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<p class="ki-cardmeta"><svg class="ki-ic" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><circle cx="8" cy="8" r="6.25"/><path d="M8 4.5V8l2.5 1.5" stroke-linecap="round"/></svg><?php echo esc_html( kimeru_academy_t( 'samp_m1' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-card ki-card--sample sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ki-card ki-card--sample sp-reveal sp-reveal--up"><!-- wp:group {"className":"ki-card__media","layout":{"type":"default"}} -->
<div class="wp-block-group ki-card__media"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ki-card__img"} -->
<figure class="wp-block-image size-large ki-card__img"><img src="<?php echo kimeru_academy_img( 'img-04.webp' ); ?>" alt="<?php echo kimeru_academy_a( 'alt_img04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group ki-card__body"><!-- wp:paragraph {"className":"ki-chip ki-chip--wash"} -->
<p class="ki-chip ki-chip--wash"><?php echo esc_html( kimeru_academy_t( 'chip_demo' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"fontSize":"card","className":"ki-card__t"} -->
<h3 class="wp-block-heading ki-card__t has-card-font-size"><?php echo esc_html( kimeru_academy_t( 'sess_5' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-by"} -->
<p class="ki-by"><?php echo esc_html( kimeru_academy_t( 'by_amara' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<p class="ki-cardmeta"><svg class="ki-ic" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><circle cx="8" cy="8" r="6.25"/><path d="M8 4.5V8l2.5 1.5" stroke-linecap="round"/></svg><?php echo esc_html( kimeru_academy_t( 'samp_m5' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-card ki-card--sample sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ki-card ki-card--sample sp-reveal sp-reveal--up"><!-- wp:group {"className":"ki-card__media","layout":{"type":"default"}} -->
<div class="wp-block-group ki-card__media"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ki-card__img"} -->
<figure class="wp-block-image size-large ki-card__img"><img src="<?php echo kimeru_academy_img( 'img-05.webp' ); ?>" alt="<?php echo kimeru_academy_a( 'alt_img05' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group ki-card__body"><!-- wp:paragraph {"className":"ki-chip ki-chip--warm"} -->
<p class="ki-chip ki-chip--warm"><?php echo esc_html( kimeru_academy_t( 'chip_scoping' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"fontSize":"card","className":"ki-card__t"} -->
<h3 class="wp-block-heading ki-card__t has-card-font-size"><?php echo esc_html( kimeru_academy_t( 'sess_9' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-by"} -->
<p class="ki-by"><?php echo esc_html( kimeru_academy_t( 'by_priya' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<p class="ki-cardmeta"><svg class="ki-ic" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><circle cx="8" cy="8" r="6.25"/><path d="M8 4.5V8l2.5 1.5" stroke-linecap="round"/></svg><?php echo esc_html( kimeru_academy_t( 'samp_m9' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ki-sessions__h"} -->
<p class="ki-sessions__h"><?php echo esc_html( kimeru_academy_t( 'samp_all' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"ki-sessions"} -->
<ul class="wp-block-list ki-sessions"><!-- wp:list-item -->
<li><span class="ki-sess__n">01</span><?php echo esc_html( kimeru_academy_t( 'sess_1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><span class="ki-sess__n">02</span><?php echo esc_html( kimeru_academy_t( 'sess_2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><span class="ki-sess__n">03</span><?php echo esc_html( kimeru_academy_t( 'sess_3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><span class="ki-sess__n">04</span><?php echo esc_html( kimeru_academy_t( 'sess_4' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><span class="ki-sess__n">05</span><?php echo esc_html( kimeru_academy_t( 'sess_5' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><span class="ki-sess__n">06</span><?php echo esc_html( kimeru_academy_t( 'sess_6' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><span class="ki-sess__n">07</span><?php echo esc_html( kimeru_academy_t( 'sess_7' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><span class="ki-sess__n">08</span><?php echo esc_html( kimeru_academy_t( 'sess_8' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><span class="ki-sess__n">09</span><?php echo esc_html( kimeru_academy_t( 'sess_9' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><span class="ki-sess__n">10</span><?php echo esc_html( kimeru_academy_t( 'sess_10' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><span class="ki-sess__n">11</span><?php echo esc_html( kimeru_academy_t( 'sess_11' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><span class="ki-sess__n">12</span><?php echo esc_html( kimeru_academy_t( 'sess_12' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
