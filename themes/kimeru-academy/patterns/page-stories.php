<?php
/**
 * Title: Page: Stories
 * Slug: kimeru-academy/page-stories
 * Categories: kimeru-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Inner page: tag-box head, the dark band with two rotated story cards, three alumni stories with track chips and the booking bar.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ki-hero ki-hero--inner","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-hero ki-hero--inner"><!-- wp:group {"className":"ki-in ki-in--1248","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1248"><!-- wp:group {"className":"ki-banner ki-banner--head","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner ki-banner--head"><!-- wp:group {"className":"ki-banner__panel","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner__panel"><!-- wp:paragraph {"className":"ki-kicker"} -->
<p class="ki-kicker"><?php echo esc_html( kimeru_academy_t( 'tpl_news_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"ki-h1 ki-h1--head"} -->
<h1 class="wp-block-heading ki-h1 ki-h1--head has-xx-large-font-size"><span class="ki-box"><?php echo esc_html( kimeru_academy_t( 'st_ha' ) ); ?></span> <span class="ki-box"><?php echo esc_html( kimeru_academy_t( 'st_hb' ) ); ?><span class="ki-caret" aria-hidden="true"></span></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-lede"} -->
<p class="ki-lede"><?php echo esc_html( kimeru_academy_t( 'st_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-banner__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner__photo sp-parallax"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo kimeru_academy_img( 'img-11.webp' ); ?>" alt="<?php echo kimeru_academy_a( 'alt_img11' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ki-sec ki-sec--ink ki-stories","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec ki-sec--ink ki-stories"><!-- wp:group {"className":"ki-in ki-in--1140 ki-split ki-split--57","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1140 ki-split ki-split--57"><!-- wp:group {"className":"ki-stories__l sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ki-stories__l sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ki-quote"} -->
<p class="ki-quote"><?php echo esc_html( kimeru_academy_t( 'story_q' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-quote__by"} -->
<p class="ki-quote__by"><?php echo esc_html( kimeru_academy_t( 'story_q_by' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-stories__r","layout":{"type":"default"}} -->
<div class="wp-block-group ki-stories__r"><!-- wp:group {"className":"ki-scard ki-scard--a","layout":{"type":"default"}} -->
<div class="wp-block-group ki-scard ki-scard--a"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ki-scard__img"} -->
<figure class="wp-block-image size-large ki-scard__img"><img src="<?php echo kimeru_academy_img( 'img-13.webp' ); ?>" alt="<?php echo kimeru_academy_a( 'alt_img13' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ki-scard__b","layout":{"type":"default"}} -->
<div class="wp-block-group ki-scard__b"><!-- wp:paragraph {"className":"ki-chip ki-chip--mint"} -->
<p class="ki-chip ki-chip--mint"><?php echo esc_html( kimeru_academy_t( 'chip_demo' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-scard__p"} -->
<p class="ki-scard__p"><?php echo esc_html( kimeru_academy_t( 'sc1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-scard__n"} -->
<p class="ki-scard__n"><b><?php echo esc_html( kimeru_academy_t( 'sc1_n' ) ); ?></b> <?php echo esc_html( kimeru_academy_t( 'sc1_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-scard ki-scard--b","layout":{"type":"default"}} -->
<div class="wp-block-group ki-scard ki-scard--b"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ki-scard__img"} -->
<figure class="wp-block-image size-large ki-scard__img"><img src="<?php echo kimeru_academy_img( 'img-12.webp' ); ?>" alt="<?php echo kimeru_academy_a( 'alt_img12' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ki-scard__b","layout":{"type":"default"}} -->
<div class="wp-block-group ki-scard__b"><!-- wp:paragraph {"className":"ki-chip ki-chip--warm"} -->
<p class="ki-chip ki-chip--warm"><?php echo esc_html( kimeru_academy_t( 'chip_scoping' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-scard__p"} -->
<p class="ki-scard__p"><?php echo esc_html( kimeru_academy_t( 'sc2_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-scard__n"} -->
<p class="ki-scard__n"><b><?php echo esc_html( kimeru_academy_t( 'sc2_n' ) ); ?></b> <?php echo esc_html( kimeru_academy_t( 'sc2_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ki-sec ki-pg ki-sec--wh","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec ki-pg ki-sec--wh"><!-- wp:group {"className":"ki-in ki-in--1140 ki-split ki-split--57","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1140 ki-split ki-split--57"><!-- wp:group {"className":"ki-pg__l","layout":{"type":"default"}} -->
<div class="wp-block-group ki-pg__l"><!-- wp:paragraph {"className":"ki-chip ki-chip--wash"} -->
<p class="ki-chip ki-chip--wash"><?php echo esc_html( kimeru_academy_t( 'chip_demo' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ki-sh__h"} -->
<h2 class="wp-block-heading ki-sh__h has-x-large-font-size"><?php echo esc_html( kimeru_academy_t( 'st_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-pg__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ki-pg__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'st_s1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'st_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ki-sec ki-pg ki-sec--ground","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec ki-pg ki-sec--ground"><!-- wp:group {"className":"ki-in ki-in--1140 ki-split ki-split--57","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1140 ki-split ki-split--57"><!-- wp:group {"className":"ki-pg__l","layout":{"type":"default"}} -->
<div class="wp-block-group ki-pg__l"><!-- wp:paragraph {"className":"ki-chip ki-chip--wash"} -->
<p class="ki-chip ki-chip--wash"><?php echo esc_html( kimeru_academy_t( 'chip_scoping' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ki-sh__h"} -->
<h2 class="wp-block-heading ki-sh__h has-x-large-font-size"><?php echo esc_html( kimeru_academy_t( 'st_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-pg__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ki-pg__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'st_s2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'st_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ki-sec ki-pg ki-sec--wh","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec ki-pg ki-sec--wh"><!-- wp:group {"className":"ki-in ki-in--1140 ki-split ki-split--57","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1140 ki-split ki-split--57"><!-- wp:group {"className":"ki-pg__l","layout":{"type":"default"}} -->
<div class="wp-block-group ki-pg__l"><!-- wp:paragraph {"className":"ki-chip ki-chip--wash"} -->
<p class="ki-chip ki-chip--wash"><?php echo esc_html( kimeru_academy_t( 'chip_demo' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ki-sh__h"} -->
<h2 class="wp-block-heading ki-sh__h has-x-large-font-size"><?php echo esc_html( kimeru_academy_t( 'st_s3_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-pg__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ki-pg__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'st_s3_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'st_s3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ki-sec ki-sec--wash ki-barsec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec ki-sec--wash ki-barsec"><!-- wp:group {"className":"ki-in ki-in--1248","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1248"><!-- wp:group {"className":"ki-sh","layout":{"type":"default"}} -->
<div class="wp-block-group ki-sh"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ki-sh__h"} -->
<h2 class="wp-block-heading ki-sh__h has-x-large-font-size"><?php echo esc_html( kimeru_academy_t( 'pg_bar_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-sh__cap"} -->
<p class="ki-sh__cap"><?php echo esc_html( kimeru_academy_t( 'pg_bar_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-bar ki-bar--foot","layout":{"type":"default"}} -->
<div class="wp-block-group ki-bar ki-bar--foot"><!-- wp:group {"className":"ki-bar__when","layout":{"type":"default"}} -->
<div class="wp-block-group ki-bar__when"><!-- wp:paragraph {"className":"ki-bar__label"} -->
<p class="ki-bar__label"><?php echo esc_html( kimeru_academy_t( 'bar_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-bar__date"} -->
<p class="ki-bar__date"><time datetime="2027-01-07T17:00:00+01:00"><?php echo esc_html( kimeru_academy_t( 'bar_date' ) ); ?></time></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="ki-countdown" role="group"><span class="ki-tile" data-u="d" aria-hidden="true">06</span><span class="ki-unit" aria-hidden="true"><?php echo esc_html( kimeru_academy_t( 'cd_days' ) ); ?></span><span class="ki-tile" data-u="h" aria-hidden="true">14</span><span class="ki-unit" aria-hidden="true"><?php echo esc_html( kimeru_academy_t( 'cd_hours' ) ); ?></span><span class="ki-tile" data-u="m" aria-hidden="true">30</span><span class="ki-unit" aria-hidden="true"><?php echo esc_html( kimeru_academy_t( 'cd_min' ) ); ?></span><span class="ki-sr"><?php echo esc_html( kimeru_academy_t( 'cd_sr' ) ); ?></span></div>
<!-- /wp:html --><!-- wp:group {"className":"ki-bar__seat","layout":{"type":"default"}} -->
<div class="wp-block-group ki-bar__seat"><!-- wp:paragraph {"className":"ki-bar__seatline"} -->
<p class="ki-bar__seatline"><?php echo esc_html( kimeru_academy_t( 'bar_seats' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<span class="ki-seatbar" style="--ki-fill:78.6%" aria-hidden="true"><i></i></span>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"ki-bar__cta"} -->
<div class="wp-block-buttons ki-bar__cta"><!-- wp:button {"className":"ki-btn"} -->
<div class="wp-block-button ki-btn"><a class="wp-block-button__link wp-element-button" href="/#book"><?php echo esc_html( kimeru_academy_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
