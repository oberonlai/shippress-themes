<?php
/**
 * Title: Page: sites
 * Slug: kukan-studio/page-sites
 * Categories: kukan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Sites: branch-type discs filtering five wiped site photographs, then dated case rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--violet kk-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--violet kk-phead"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:paragraph {"className":"kk-eyebrow"} -->
<p class="kk-eyebrow"><?php echo esc_html( kukan_studio_t( 'sites_e' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kk-h1 kk-h1--page"} -->
<h1 class="wp-block-heading kk-h1 kk-h1--page"><?php echo esc_html( kukan_studio_t( 'nav_sites' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-lead"} -->
<p class="kk-lead"><?php echo esc_html( kukan_studio_t( 'sites_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--violet kk-fx kk-fx--inner","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--violet kk-fx kk-fx--inner"><!-- wp:group {"className":"kk-arc","layout":{"type":"default"}} -->
<div class="wp-block-group kk-arc"></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-in kk-fx__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-fx__in"><!-- wp:heading {"level":2,"className":"kk-caps kk-caps--white kk-fx__h"} -->
<h2 class="wp-block-heading kk-caps kk-caps--white kk-fx__h"><?php echo esc_html( kukan_studio_t( 'sites_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-fx__line"} -->
<p class="kk-fx__line"><?php echo esc_html( kukan_studio_t( 'sites_fxline' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"kk-library","layout":{"type":"default"}} -->
<div class="wp-block-group kk-library"><!-- wp:html -->
<div class="kk-discs" role="radiogroup" aria-label="<?php echo kukan_studio_a( 'fx_filter' ); ?>"><input class="kk-radio" type="radio" name="kk-type" id="kk-f-all" checked><label class="kk-dlabel" for="kk-f-all"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_all' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-type" id="kk-f-flagship"><label class="kk-dlabel" for="kk-f-flagship"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V6l8-3 8 3v14M4 20h16M9 20v-5h6v5M9 9h6"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_flagship' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-type" id="kk-f-station"><label class="kk-dlabel" for="kk-f-station"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h12v14H6zM6 11h12M9 21l-2-4M15 21l2-4M9 14h.01M15 14h.01"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_station' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-type" id="kk-f-popup"><label class="kk-dlabel" for="kk-f-popup"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9l8-5 8 5v10H4zM12 4v15M4 9l8 5 8-5"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_popup' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-type" id="kk-f-mall"><label class="kk-dlabel" for="kk-f-mall"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9h18l-1 11H4zM8 9V6a4 4 0 018 0v3"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_mall' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-type" id="kk-f-outlet"><label class="kk-dlabel" for="kk-f-outlet"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h16M4 8l2-4h12l2 4M5 8v12h14V8M10 20v-6h4v6"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_outlet' ) ); ?></span></label></div>
<!-- /wp:html --><!-- wp:group {"className":"kk-tiles","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tiles"><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-station","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-station"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'site-station.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p05' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'st_c1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-popup","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-popup"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'site-popup.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p06' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'st_c2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-flagship","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-flagship"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'site-flagship.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'st_c3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-mall","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-mall"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'site-mall.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p08' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'st_c4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-outlet","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-outlet"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'site-outlet.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p09' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'st_c5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--paper kk-cases","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--paper kk-cases"><!-- wp:html -->
<svg class="kk-wave kk-wave--top" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 0V40C240 80 480 80 720 40S1200 0 1440 40V0z" fill="currentColor"/></svg>
<!-- /wp:html --><!-- wp:group {"className":"kk-in kk-cases__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-cases__in"><!-- wp:heading {"level":2,"className":"kk-caps kk-caps--deep"} -->
<h2 class="wp-block-heading kk-caps kk-caps--deep"><?php echo esc_html( kukan_studio_t( 'cases_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'cm_site-no12' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'cd_site-no12' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:heading {"level":3,"className":"kk-case__h"} -->
<h3 class="wp-block-heading kk-case__h"><?php echo esc_html( kukan_studio_t( 'case_h1' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'case_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'cm_site-no11' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'cd_site-no11' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:heading {"level":3,"className":"kk-case__h"} -->
<h3 class="wp-block-heading kk-case__h"><?php echo esc_html( kukan_studio_t( 'case_h2' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'case_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'cm_site-no10' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'cd_site-no10' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:heading {"level":3,"className":"kk-case__h"} -->
<h3 class="wp-block-heading kk-case__h"><?php echo esc_html( kukan_studio_t( 'case_h3' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'case_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'cm_site-no09' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'cd_site-no09' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:heading {"level":3,"className":"kk-case__h"} -->
<h3 class="wp-block-heading kk-case__h"><?php echo esc_html( kukan_studio_t( 'case_h4' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'case_p4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'cm_site-no08' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'cd_site-no08' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:heading {"level":3,"className":"kk-case__h"} -->
<h3 class="wp-block-heading kk-case__h"><?php echo esc_html( kukan_studio_t( 'case_h5' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'case_p5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"kk-more kk-more--deep"} -->
<p class="kk-more kk-more--deep"><a href="/notes/"><?php echo esc_html( kukan_studio_t( 'cases_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"align":"full","className":"kk-bar","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-bar"><!-- wp:group {"className":"kk-in kk-bar__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-bar__in"><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-btn kk-btn--acid"} -->
<div class="wp-block-button kk-btn kk-btn--acid"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( kukan_studio_t( 'cta_book' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
