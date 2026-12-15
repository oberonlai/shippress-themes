<?php
/**
 * Title: Home: fixture library
 * Slug: kukan-studio/front-fixtures
 * Categories: kukan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Violet dotted band under an arc crown: six 100px branch-type discs and a 5x2 grid of photo tiles and wordmark cards with a CSS-only filter.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--violet kk-fx","anchor":"fixtures","layout":{"type":"default"}} -->
<section id="fixtures" class="wp-block-group alignfull kk-sec kk-sec--violet kk-fx"><!-- wp:group {"className":"kk-arc","layout":{"type":"default"}} -->
<div class="wp-block-group kk-arc"></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-in kk-fx__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-fx__in"><!-- wp:heading {"level":2,"className":"kk-caps kk-caps--white kk-fx__h"} -->
<h2 class="wp-block-heading kk-caps kk-caps--white kk-fx__h"><?php echo esc_html( kukan_studio_t( 'fx_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-fx__line"} -->
<p class="kk-fx__line"><?php echo esc_html( kukan_studio_t( 'fx_line' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"kk-library","layout":{"type":"default"}} -->
<div class="wp-block-group kk-library"><!-- wp:html -->
<div class="kk-discs" role="radiogroup" aria-label="<?php echo kukan_studio_a( 'fx_filter' ); ?>"><input class="kk-radio" type="radio" name="kk-type" id="kk-f-all" checked><label class="kk-dlabel" for="kk-f-all"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_all' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-type" id="kk-f-flagship"><label class="kk-dlabel" for="kk-f-flagship"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V6l8-3 8 3v14M4 20h16M9 20v-5h6v5M9 9h6"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_flagship' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-type" id="kk-f-station"><label class="kk-dlabel" for="kk-f-station"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h12v14H6zM6 11h12M9 21l-2-4M15 21l2-4M9 14h.01M15 14h.01"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_station' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-type" id="kk-f-popup"><label class="kk-dlabel" for="kk-f-popup"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9l8-5 8 5v10H4zM12 4v15M4 9l8 5 8-5"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_popup' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-type" id="kk-f-mall"><label class="kk-dlabel" for="kk-f-mall"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9h18l-1 11H4zM8 9V6a4 4 0 018 0v3"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_mall' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-type" id="kk-f-outlet"><label class="kk-dlabel" for="kk-f-outlet"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h16M4 8l2-4h12l2 4M5 8v12h14V8M10 20v-6h4v6"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'type_outlet' ) ); ?></span></label></div>
<!-- /wp:html --><!-- wp:group {"className":"kk-tiles","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tiles"><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-station","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-station"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'lib-counter.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p10' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'cap_1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-mall","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-mall"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'wm_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'cap_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-station","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-station"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'lib-coffee-bar.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p11' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'cap_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-station","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-station"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'wm_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'cap_4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-outlet","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-outlet"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'lib-gondola.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p12' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'cap_5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-outlet","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-outlet"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'wm_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'cap_6' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-popup","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-popup"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'lib-paper-wall.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p13' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'cap_7' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-popup","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-popup"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'wm_4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'cap_8' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-flagship","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-flagship"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'lib-optics-table.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p14' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'cap_9' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-flagship","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-flagship"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'wm_5' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'cap_10' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"kk-more"} -->
<p class="kk-more"><a href="/fixtures/"><?php echo esc_html( kukan_studio_t( 'fx_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
