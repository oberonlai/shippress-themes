<?php
/**
 * Title: Page: people
 * Slug: kukan-studio/page-people
 * Categories: kukan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: People: role discs filtering seven white name cards alternating with photographs, then short bios.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--violet kk-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--violet kk-phead"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:paragraph {"className":"kk-eyebrow"} -->
<p class="kk-eyebrow"><?php echo esc_html( kukan_studio_t( 'ppl_e' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kk-h1 kk-h1--page"} -->
<h1 class="wp-block-heading kk-h1 kk-h1--page"><?php echo esc_html( kukan_studio_t( 'pg_people' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-lead"} -->
<p class="kk-lead"><?php echo esc_html( kukan_studio_t( 'ppl_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--violet kk-fx kk-fx--inner","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--violet kk-fx kk-fx--inner"><!-- wp:group {"className":"kk-arc","layout":{"type":"default"}} -->
<div class="wp-block-group kk-arc"></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-in kk-fx__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-fx__in"><!-- wp:heading {"level":2,"className":"kk-caps kk-caps--white kk-fx__h"} -->
<h2 class="wp-block-heading kk-caps kk-caps--white kk-fx__h"><?php echo esc_html( kukan_studio_t( 'ppl_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-fx__line"} -->
<p class="kk-fx__line"><?php echo esc_html( kukan_studio_t( 'ppl_line' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"kk-library","layout":{"type":"default"}} -->
<div class="wp-block-group kk-library"><!-- wp:html -->
<div class="kk-discs" role="radiogroup" aria-label="<?php echo kukan_studio_a( 'ppl_filter' ); ?>"><input class="kk-radio" type="radio" name="kk-role" id="kk-f-all" checked><label class="kk-dlabel" for="kk-f-all"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'role_all' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-role" id="kk-f-design"><label class="kk-dlabel" for="kk-f-design"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20l4-1L19 8l-3-3L5 16zM14 7l3 3"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'role_design' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-role" id="kk-f-light"><label class="kk-dlabel" for="kk-f-light"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 21h4M12 3a6 6 0 00-4 10.5V15h8v-1.5A6 6 0 0012 3z"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'role_light' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-role" id="kk-f-signage"><label class="kk-dlabel" for="kk-f-signage"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18v8H3zM12 14v7M8 21h8"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'role_signage' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-role" id="kk-f-rollout"><label class="kk-dlabel" for="kk-f-rollout"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2M4 9l6-4 6 7"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'role_rollout' ) ); ?></span></label><input class="kk-radio" type="radio" name="kk-role" id="kk-f-production"><label class="kk-dlabel" for="kk-f-production"><span class="kk-disc"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h10l4 4v14H5zM15 3v4h4M8 12h8M8 16h6"/></svg></span><span class="kk-dlabel__t"><?php echo esc_html( kukan_studio_t( 'role_production' ) ); ?></span></label></div>
<!-- /wp:html --><!-- wp:group {"className":"kk-tiles","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tiles"><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-rollout","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-rollout"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'note-walkers.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p18' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'ppl_c1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-design","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-design"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'pn_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'pr_1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-design","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-design"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'hero-floor-plan.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p03' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'ppl_c2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-design","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-design"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'pn_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'pr_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-design","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-design"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'note-sample-board.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p17' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'ppl_c3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-light","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-light"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'pn_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'pr_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-signage","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-signage"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'hero-fascia.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'ppl_c4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-signage","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-signage"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'pn_4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'pr_4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-production","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-production"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'note-threshold.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p16' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'ppl_c5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-rollout","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-rollout"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'pn_5' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'pr_5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-light","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-light"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'lib-counter.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p10' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'ppl_c6' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-production","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-production"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'pn_6' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'pr_6' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-light","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-light"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'site-flagship.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'ppl_c7' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--w kk-type-production","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--w kk-type-production"><!-- wp:paragraph {"className":"kk-wm"} -->
<p class="kk-wm"><?php echo esc_html( kukan_studio_t( 'pn_7' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'pr_7' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-tile kk-tile--p kk-type-production","layout":{"type":"default"}} -->
<div class="wp-block-group kk-tile kk-tile--p kk-type-production"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-tile__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-tile__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'floor-night.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p15' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-tile__cap"} -->
<p class="kk-tile__cap"><?php echo esc_html( kukan_studio_t( 'ppl_c8' ) ); ?></p>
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
<h2 class="wp-block-heading kk-caps kk-caps--deep"><?php echo esc_html( kukan_studio_t( 'ppl_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'pr_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'pn_1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'pb_1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'pr_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'pn_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'pb_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'pr_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'pn_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'pb_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'pr_4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'pn_4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'pb_4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'pr_5' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'pn_5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'pb_5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'pr_6' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'pn_6' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'pb_6' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case sp-reveal sp-reveal--up"><!-- wp:group {"className":"kk-case__m","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__m"><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'pr_7' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-case__d"} -->
<p class="kk-case__d"><?php echo esc_html( kukan_studio_t( 'pn_7' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-case__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-case__t"><!-- wp:paragraph {"className":"kk-case__p"} -->
<p class="kk-case__p"><?php echo esc_html( kukan_studio_t( 'pb_7' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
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
