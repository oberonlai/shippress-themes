<?php
/**
 * Title: Template: posts page
 * Slug: kimeru-academy/tpl-home
 * Categories: kimeru-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Page head and the list of posts.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ki-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-pagehead"><!-- wp:group {"className":"ki-in ki-in--1140","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1140"><!-- wp:paragraph {"className":"ki-kicker ki-kicker--dark"} -->
<p class="ki-kicker ki-kicker--dark"><?php echo esc_html( kimeru_academy_t( 'tpl_news_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"ki-pagehead__h"} -->
<h1 class="wp-block-heading ki-pagehead__h has-xx-large-font-size"><?php echo esc_html( kimeru_academy_t( 'tpl_news_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-lede"} -->
<p class="ki-lede"><?php echo esc_html( kimeru_academy_t( 'nw_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ki-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec"><!-- wp:group {"className":"ki-in ki-in--960","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--960"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ki-qrows"} -->
<div class="wp-block-query ki-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"ki-qrow","layout":{"type":"default"}} -->
<div class="wp-block-group ki-qrow"><!-- wp:post-date {"format":"j M Y","className":"ki-qrow__d"} /-->
<!-- wp:post-terms {"term":"category","className":"ki-chip ki-chip--wash"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"ki-qrow__t"} /-->
<!-- wp:post-excerpt {"moreText":"","className":"ki-qrow__e"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ki-sec ki-sec--ground ki-newsnote","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec ki-sec--ground ki-newsnote"><!-- wp:group {"className":"ki-in ki-in--1140 ki-split ki-split--57 ki-pg","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1140 ki-split ki-split--57 ki-pg"><!-- wp:group {"className":"ki-pg__l","layout":{"type":"default"}} -->
<div class="wp-block-group ki-pg__l"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ki-sh__h"} -->
<h2 class="wp-block-heading ki-sh__h has-x-large-font-size"><?php echo esc_html( kimeru_academy_t( 'nw_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-pg__r","layout":{"type":"default"}} -->
<div class="wp-block-group ki-pg__r"><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'nw_s1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'nw_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ki-sh__h ki-sh__h--gap"} -->
<h2 class="wp-block-heading ki-sh__h ki-sh__h--gap has-x-large-font-size"><?php echo esc_html( kimeru_academy_t( 'nw_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'nw_s2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'nw_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
