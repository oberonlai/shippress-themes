<?php
/**
 * Title: Home: cabins and rates
 * Slug: ukifune-hotel/rates
 * Categories: ukifune-hotel
 * Viewport Width: 1440
 * Description: The six prices in a full-width ruled table, a four-cell facts row of the hours that matter, one line of notes and two buttons.
 */
?>
<!-- wp:group {"anchor":"rates","tagName":"section","align":"full","className":"uk-block uk-rates-block","layout":{"type":"default"}} -->
<section id="rates" class="wp-block-group alignfull uk-block uk-rates-block"><!-- wp:group {"className":"uk-box uk-box--960","layout":{"type":"default"}} -->
<div class="wp-block-group uk-box uk-box--960"><!-- wp:group {"className":"uk-cover sp-reveal sp-reveal--up sp-reveal--wipe","layout":{"type":"default"}} -->
<div class="wp-block-group uk-cover sp-reveal sp-reveal--up sp-reveal--wipe"><!-- wp:heading {"level":2,"className":"uk-h2"} -->
<h2 class="wp-block-heading uk-h2"><?php echo esc_html( ukifune_hotel_t( 'rates_h' ) ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:table {"className":"uk-rates"} -->
<figure class="wp-block-table uk-rates"><table><thead><tr><th><?php echo esc_html( ukifune_hotel_t( 'rates_th1' ) ); ?></th><th><?php echo esc_html( ukifune_hotel_t( 'rates_th2' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( ukifune_hotel_t( 'rate1_n' ) ); ?></td><td><?php echo esc_html( ukifune_hotel_t( 'rate1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( ukifune_hotel_t( 'rate2_n' ) ); ?></td><td><?php echo esc_html( ukifune_hotel_t( 'rate2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( ukifune_hotel_t( 'rate3_n' ) ); ?></td><td><?php echo esc_html( ukifune_hotel_t( 'rate3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( ukifune_hotel_t( 'rate4_n' ) ); ?></td><td><?php echo esc_html( ukifune_hotel_t( 'rate4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( ukifune_hotel_t( 'rate5_n' ) ); ?></td><td><?php echo esc_html( ukifune_hotel_t( 'rate5_p' ) ); ?></td></tr><tr><td><?php echo esc_html( ukifune_hotel_t( 'rate6_n' ) ); ?></td><td><?php echo esc_html( ukifune_hotel_t( 'rate6_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:group {"className":"uk-facts sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group uk-facts sp-stagger"><!-- wp:group {"className":"uk-fact sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group uk-fact sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"uk-fact__l"} -->
<p class="uk-fact__l"><?php echo esc_html( ukifune_hotel_t( 'hf1_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"uk-fact__v"} -->
<p class="uk-fact__v"><?php echo esc_html( ukifune_hotel_t( 'hf1_v' ) ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"uk-fact sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group uk-fact sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"uk-fact__l"} -->
<p class="uk-fact__l"><?php echo esc_html( ukifune_hotel_t( 'hf2_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"uk-fact__v"} -->
<p class="uk-fact__v"><?php echo esc_html( ukifune_hotel_t( 'hf2_v' ) ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"uk-fact sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group uk-fact sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"uk-fact__l"} -->
<p class="uk-fact__l"><?php echo esc_html( ukifune_hotel_t( 'hf3_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"uk-fact__v"} -->
<p class="uk-fact__v"><?php echo esc_html( ukifune_hotel_t( 'hf3_v' ) ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"uk-fact sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group uk-fact sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"uk-fact__l"} -->
<p class="uk-fact__l"><?php echo esc_html( ukifune_hotel_t( 'hf4_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"uk-fact__v"} -->
<p class="uk-fact__v"><?php echo esc_html( ukifune_hotel_t( 'hf4_v' ) ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"uk-notes"} -->
<p class="uk-notes"><?php echo esc_html( ukifune_hotel_t( 'rates_notes' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"uk-btns"} -->
<div class="wp-block-buttons uk-btns"><!-- wp:button {"className":"uk-btn-fill"} -->
<div class="wp-block-button uk-btn-fill"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/' ) ); ?>"><?php echo esc_html( ukifune_hotel_t( 'rates_cta' ) ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline uk-btn-line"} -->
<div class="wp-block-button is-style-outline uk-btn-line"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/rates/' ) ); ?>"><?php echo esc_html( ukifune_hotel_t( 'rates_cta2' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
