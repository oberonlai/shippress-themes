<?php
/**
 * Title: Front: twelve-week arc rail
 * Slug: koeage-academy/front-rail
 * Categories: koeage-academy
 * Keywords: front page, rail
 * Viewport Width: 1440
 * Inserter: no
 * Description: Dark rail docked flush under the hero: a bold line with a chevron link, twelve week ticks under three phase spans, and two white outline buttons.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-rail","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-rail"><!-- wp:group {"className":"ka-wrap ka-rail__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-rail__in"><!-- wp:group {"className":"ka-rail__l","layout":{"type":"default"}} -->
<div class="wp-block-group ka-rail__l"><!-- wp:paragraph {"className":"ka-rail__t"} -->
<p class="ka-rail__t"><?php echo esc_html( koeage_academy_t( 'rail_title' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ka-rail__more"} -->
<p class="ka-rail__more"><a href="<?php echo koeage_academy_url( '/program/' ); ?>#program"><?php echo esc_html( koeage_academy_t( 'rail_more' ) ); ?> <span aria-hidden="true">&#8595;</span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="ka-rail__m"><div class="ka-phases"><p class="ka-phase ka-phase--1"><?php echo esc_html( koeage_academy_t( 'phase_1' ) ); ?></p><p class="ka-phase ka-phase--2"><?php echo esc_html( koeage_academy_t( 'phase_2' ) ); ?></p><p class="ka-phase ka-phase--3"><?php echo esc_html( koeage_academy_t( 'phase_3' ) ); ?></p></div><ul class="ka-ticks" aria-label="<?php echo koeage_academy_a( 'rail_title' ); ?>"><li class="ka-tick ka-tick--key"><span class="ka-tick__m"></span><span class="ka-tick__l">W1</span></li><li class="ka-tick"><span class="ka-tick__m"></span><span class="ka-tick__l">W2</span></li><li class="ka-tick"><span class="ka-tick__m"></span><span class="ka-tick__l">W3</span></li><li class="ka-tick ka-tick--key"><span class="ka-tick__m"></span><span class="ka-tick__l">W4</span></li><li class="ka-tick"><span class="ka-tick__m"></span><span class="ka-tick__l">W5</span></li><li class="ka-tick"><span class="ka-tick__m"></span><span class="ka-tick__l">W6</span></li><li class="ka-tick"><span class="ka-tick__m"></span><span class="ka-tick__l">W7</span></li><li class="ka-tick ka-tick--key"><span class="ka-tick__m"></span><span class="ka-tick__l">W8</span></li><li class="ka-tick"><span class="ka-tick__m"></span><span class="ka-tick__l">W9</span></li><li class="ka-tick"><span class="ka-tick__m"></span><span class="ka-tick__l">W10</span></li><li class="ka-tick"><span class="ka-tick__m"></span><span class="ka-tick__l">W11</span></li><li class="ka-tick ka-tick--key"><span class="ka-tick__m"></span><span class="ka-tick__l">W12</span></li></ul></div>
<!-- /wp:html --><!-- wp:group {"className":"ka-rail__r","layout":{"type":"default"}} -->
<div class="wp-block-group ka-rail__r"><!-- wp:buttons {"className":"ka-outbtns"} -->
<div class="wp-block-buttons ka-outbtns"><!-- wp:button {"className":"ka-outbtn"} -->
<div class="wp-block-button ka-outbtn"><a class="wp-block-button__link wp-element-button" href="#hours"><?php echo esc_html( koeage_academy_t( 'rail_btn_hours' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"ka-outbtn"} -->
<div class="wp-block-button ka-outbtn"><a class="wp-block-button__link wp-element-button" href="<?php echo koeage_academy_url( '/fees/' ); ?>"><?php echo esc_html( koeage_academy_t( 'rail_btn_fees' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
