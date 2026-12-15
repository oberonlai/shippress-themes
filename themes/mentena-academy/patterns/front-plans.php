<?php
/**
 * Title: Home: ruled plan rows and comparison
 * Slug: mentena-academy/front-plans
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three ruled plan rows (5/12 name and price, 7/12 text, list and pill) and a full-width comparison table that stacks on mobile.
 */
?>
<!-- wp:group {"tagName":"section","className":"ma-sec ma-sec--plans","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-sec ma-sec--plans"><!-- wp:group {"className":"ma-col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ma-col sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ma-h2"} -->
<h2 class="wp-block-heading ma-h2 has-x-large-font-size"><?php echo esc_html( mentena_academy_t( 'plans_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ma-body"} -->
<p class="ma-body"><?php echo esc_html( mentena_academy_t( 'plans_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-in","layout":{"type":"default"}} -->
<div class="wp-block-group ma-in"><!-- wp:group {"className":"ma-plans sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ma-plans sp-stagger"><!-- wp:group {"className":"ma-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ma-row sp-reveal sp-reveal--up"><!-- wp:group {"className":"ma-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group ma-row__t"><!-- wp:heading {"level":3,"fontSize":"row-title","className":"ma-row__h"} -->
<h3 class="wp-block-heading ma-row__h has-row-title-font-size"><?php echo esc_html( mentena_academy_t( 'plan1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ma-price"} -->
<p class="ma-price"><?php echo esc_html( mentena_academy_t( 'plan1_price' ) ); ?><small><?php echo esc_html( mentena_academy_t( 'plan1_per' ) ); ?></small></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-row__b","layout":{"type":"default"}} -->
<div class="wp-block-group ma-row__b"><!-- wp:paragraph {"className":"ma-lead"} -->
<p class="ma-lead"><?php echo esc_html( mentena_academy_t( 'plan1_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-txt"} -->
<p class="ma-txt"><?php echo esc_html( mentena_academy_t( 'plan1_txt' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"ma-list"} -->
<ul class="wp-block-list ma-list"><!-- wp:list-item -->
<li><?php echo esc_html( mentena_academy_t( 'plan1_i1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( mentena_academy_t( 'plan1_i2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( mentena_academy_t( 'plan1_i3' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --><!-- wp:buttons {"className":"ma-btns"} -->
<div class="wp-block-buttons ma-btns"><!-- wp:button {"className":"ma-pill"} -->
<div class="wp-block-button ma-pill"><a class="wp-block-button__link wp-element-button" href="/enrol/"><?php echo esc_html( mentena_academy_t( 'plan1_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ma-row sp-reveal sp-reveal--up"><!-- wp:group {"className":"ma-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group ma-row__t"><!-- wp:heading {"level":3,"fontSize":"row-title","className":"ma-row__h"} -->
<h3 class="wp-block-heading ma-row__h has-row-title-font-size"><?php echo esc_html( mentena_academy_t( 'plan2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ma-price"} -->
<p class="ma-price"><?php echo esc_html( mentena_academy_t( 'plan2_price' ) ); ?><small><?php echo esc_html( mentena_academy_t( 'plan2_per' ) ); ?></small></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-row__b","layout":{"type":"default"}} -->
<div class="wp-block-group ma-row__b"><!-- wp:paragraph {"className":"ma-lead"} -->
<p class="ma-lead"><?php echo esc_html( mentena_academy_t( 'plan2_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-txt"} -->
<p class="ma-txt"><?php echo esc_html( mentena_academy_t( 'plan2_txt' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"ma-list"} -->
<ul class="wp-block-list ma-list"><!-- wp:list-item -->
<li><?php echo esc_html( mentena_academy_t( 'plan2_i1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( mentena_academy_t( 'plan2_i2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( mentena_academy_t( 'plan2_i3' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --><!-- wp:buttons {"className":"ma-btns"} -->
<div class="wp-block-buttons ma-btns"><!-- wp:button {"className":"ma-pill"} -->
<div class="wp-block-button ma-pill"><a class="wp-block-button__link wp-element-button" href="/enrol/"><?php echo esc_html( mentena_academy_t( 'plan2_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ma-row sp-reveal sp-reveal--up"><!-- wp:group {"className":"ma-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group ma-row__t"><!-- wp:heading {"level":3,"fontSize":"row-title","className":"ma-row__h"} -->
<h3 class="wp-block-heading ma-row__h has-row-title-font-size"><?php echo esc_html( mentena_academy_t( 'plan3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ma-price"} -->
<p class="ma-price"><?php echo esc_html( mentena_academy_t( 'plan3_price' ) ); ?><small><?php echo esc_html( mentena_academy_t( 'plan3_per' ) ); ?></small></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-row__b","layout":{"type":"default"}} -->
<div class="wp-block-group ma-row__b"><!-- wp:paragraph {"className":"ma-lead"} -->
<p class="ma-lead"><?php echo esc_html( mentena_academy_t( 'plan3_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-txt"} -->
<p class="ma-txt"><?php echo esc_html( mentena_academy_t( 'plan3_txt' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"ma-list"} -->
<ul class="wp-block-list ma-list"><!-- wp:list-item -->
<li><?php echo esc_html( mentena_academy_t( 'plan3_i1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( mentena_academy_t( 'plan3_i2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( mentena_academy_t( 'plan3_i3' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --><!-- wp:buttons {"className":"ma-btns"} -->
<div class="wp-block-buttons ma-btns"><!-- wp:button {"className":"ma-pill"} -->
<div class="wp-block-button ma-pill"><a class="wp-block-button__link wp-element-button" href="/enrol/"><?php echo esc_html( mentena_academy_t( 'plan3_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-cmp","layout":{"type":"default"}} -->
<div class="wp-block-group ma-cmp"><!-- wp:table {"hasFixedLayout":true,"className":"ma-compare"} -->
<figure class="wp-block-table ma-compare"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( mentena_academy_t( 'cmp_h0' ) ); ?></th><th><?php echo esc_html( mentena_academy_t( 'cmp_h1' ) ); ?></th><th><?php echo esc_html( mentena_academy_t( 'cmp_h2' ) ); ?></th><th><?php echo esc_html( mentena_academy_t( 'cmp_h3' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( mentena_academy_t( 'cmp_r0_0' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r0_1' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r0_2' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r0_3' ) ); ?></td></tr><tr><td><?php echo esc_html( mentena_academy_t( 'cmp_r1_0' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r1_1' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r1_2' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r1_3' ) ); ?></td></tr><tr><td><?php echo esc_html( mentena_academy_t( 'cmp_r2_0' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r2_1' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r2_2' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r2_3' ) ); ?></td></tr><tr><td><?php echo esc_html( mentena_academy_t( 'cmp_r3_0' ) ); ?></td><td>✓</td><td>✓</td><td>✓</td></tr><tr><td><?php echo esc_html( mentena_academy_t( 'cmp_r4_0' ) ); ?></td><td>–</td><td>–</td><td><?php echo esc_html( mentena_academy_t( 'cmp_r4_3' ) ); ?></td></tr><tr><td><?php echo esc_html( mentena_academy_t( 'cmp_r5_0' ) ); ?></td><td>–</td><td>–</td><td><?php echo esc_html( mentena_academy_t( 'cmp_r5_3' ) ); ?></td></tr><tr><td><?php echo esc_html( mentena_academy_t( 'cmp_r6_0' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r6_1' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r6_2' ) ); ?></td><td><?php echo esc_html( mentena_academy_t( 'cmp_r6_3' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:group {"className":"ma-stack","layout":{"type":"default"}} -->
<div class="wp-block-group ma-stack"><!-- wp:group {"className":"ma-stack__p","layout":{"type":"default"}} -->
<div class="wp-block-group ma-stack__p"><!-- wp:heading {"level":4,"className":"ma-stack__h"} -->
<h4 class="wp-block-heading ma-stack__h"><?php echo esc_html( mentena_academy_t( 'cmp_h1' ) ); ?></h4>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r0_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r0_1' ) ); ?></strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r1_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r1_1' ) ); ?></strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r2_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r2_1' ) ); ?></strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r3_0' ) ); ?> <strong>✓</strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r4_0' ) ); ?> <strong>–</strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r5_0' ) ); ?> <strong>–</strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r6_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r6_1' ) ); ?></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-stack__p","layout":{"type":"default"}} -->
<div class="wp-block-group ma-stack__p"><!-- wp:heading {"level":4,"className":"ma-stack__h"} -->
<h4 class="wp-block-heading ma-stack__h"><?php echo esc_html( mentena_academy_t( 'cmp_h2' ) ); ?></h4>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r0_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r0_2' ) ); ?></strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r1_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r1_2' ) ); ?></strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r2_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r2_2' ) ); ?></strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r3_0' ) ); ?> <strong>✓</strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r4_0' ) ); ?> <strong>–</strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r5_0' ) ); ?> <strong>–</strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r6_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r6_2' ) ); ?></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-stack__p","layout":{"type":"default"}} -->
<div class="wp-block-group ma-stack__p"><!-- wp:heading {"level":4,"className":"ma-stack__h"} -->
<h4 class="wp-block-heading ma-stack__h"><?php echo esc_html( mentena_academy_t( 'cmp_h3' ) ); ?></h4>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r0_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r0_3' ) ); ?></strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r1_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r1_3' ) ); ?></strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r2_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r2_3' ) ); ?></strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r3_0' ) ); ?> <strong>✓</strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r4_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r4_3' ) ); ?></strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r5_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r5_3' ) ); ?></strong></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-stack__l"} -->
<p class="ma-stack__l"><?php echo esc_html( mentena_academy_t( 'cmp_r6_0' ) ); ?> <strong><?php echo esc_html( mentena_academy_t( 'cmp_r6_3' ) ); ?></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
