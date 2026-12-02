<?php
/**
 * Title: First-run facts: four figures, a note and the price list
 * Slug: mitsuba-cargo/front-facts
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, launch, landing
 * Viewport Width: 1440
 * Description: Four figures on a tint band that count up once, a short paragraph and the full-width price list.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"range","align":"full","className":"mc-sec mc-facts","layout":{"type":"default"}} -->
<section id="range" class="wp-block-group alignfull mc-sec mc-facts"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'facts_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"mc-figs sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mc-figs sp-stagger"><!-- wp:group {"className":"mc-fact","layout":{"type":"default"}} -->
<div class="wp-block-group mc-fact"><!-- wp:paragraph {"className":"mc-num sp-reveal sp-count"} -->
<p class="mc-num sp-reveal sp-count">70<span class="mc-unit"> <?php echo esc_html( mitsuba_cargo_t( 'u_km' ) ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-lab"} -->
<p class="mc-lab"><?php echo esc_html( mitsuba_cargo_t( 'f_range' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-fact","layout":{"type":"default"}} -->
<div class="wp-block-group mc-fact"><!-- wp:paragraph {"className":"mc-num sp-reveal sp-count"} -->
<p class="mc-num sp-reveal sp-count">120<span class="mc-unit"> <?php echo esc_html( mitsuba_cargo_t( 'u_kg' ) ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-lab"} -->
<p class="mc-lab"><?php echo esc_html( mitsuba_cargo_t( 'f_load' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-fact","layout":{"type":"default"}} -->
<div class="wp-block-group mc-fact"><!-- wp:paragraph {"className":"mc-num sp-reveal sp-count"} -->
<p class="mc-num sp-reveal sp-count">3.5<span class="mc-unit"> <?php echo esc_html( mitsuba_cargo_t( 'u_h' ) ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-lab"} -->
<p class="mc-lab"><?php echo esc_html( mitsuba_cargo_t( 'f_charge' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-fact","layout":{"type":"default"}} -->
<div class="wp-block-group mc-fact"><!-- wp:paragraph {"className":"mc-num sp-reveal sp-count"} -->
<p class="mc-num sp-reveal sp-count">25<span class="mc-unit"> <?php echo esc_html( mitsuba_cargo_t( 'u_kmh' ) ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-lab"} -->
<p class="mc-lab"><?php echo esc_html( mitsuba_cargo_t( 'f_assist' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"mc-prose mc-prose--narrow"} -->
<p class="mc-prose mc-prose--narrow"><?php echo esc_html( mitsuba_cargo_t( 'facts_note' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"className":"mc-prices","hasFixedLayout":true} -->
<figure class="wp-block-table mc-prices"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( mitsuba_cargo_t( 'pl_item' ) ); ?></th><th class="mc-price"><?php echo esc_html( mitsuba_cargo_t( 'pl_price' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl1' ) ); ?></td><td class="mc-price"><?php echo esc_html( mitsuba_cargo_t( 'pl1p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl2' ) ); ?></td><td class="mc-price"><?php echo esc_html( mitsuba_cargo_t( 'pl2p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl3' ) ); ?></td><td class="mc-price"><?php echo esc_html( mitsuba_cargo_t( 'pl3p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl4' ) ); ?></td><td class="mc-price"><?php echo esc_html( mitsuba_cargo_t( 'pl4p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl5' ) ); ?></td><td class="mc-price"><?php echo esc_html( mitsuba_cargo_t( 'pl5p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl6' ) ); ?></td><td class="mc-price"><?php echo esc_html( mitsuba_cargo_t( 'pl6p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl7' ) ); ?></td><td class="mc-price"><?php echo esc_html( mitsuba_cargo_t( 'pl7p' ) ); ?></td></tr></tbody></table><figcaption class="wp-element-caption"><?php echo esc_html( mitsuba_cargo_t( 'pl_cap' ) ); ?></figcaption></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
