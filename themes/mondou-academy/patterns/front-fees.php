<?php
/**
 * Title: Home: fees and dates
 * Slug: mondou-academy/front-fees
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: White price section: a full-width fee table (price column never clipped), the next three lab dates and one reserve pill.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mo-sec mo-sec--light","anchor":"fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull mo-sec mo-sec--light"><!-- wp:group {"className":"mo-in mo-fees","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-fees"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"mo-h2"} -->
<h2 class="wp-block-heading mo-h2 has-x-large-font-size"><?php echo esc_html( mondou_academy_t( 'fees_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-body mo-fees__lede"} -->
<p class="mo-body mo-fees__lede"><?php echo esc_html( mondou_academy_t( 'fees_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:table {"className":"mo-table"} -->
<figure class="wp-block-table mo-table"><table><tbody><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_1_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_1_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_1_p' ) ); ?></td></tr><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_2_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_2_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_2_p' ) ); ?></td></tr><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_3_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_3_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_3_p' ) ); ?></td></tr><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_4_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_4_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_4_p' ) ); ?></td></tr><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_5_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_5_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_5_p' ) ); ?></td></tr><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_6_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_6_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_6_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:group {"className":"mo-dates","layout":{"type":"default"}} -->
<div class="wp-block-group mo-dates"><!-- wp:paragraph {"className":"mo-cap mo-dates__h"} -->
<p class="mo-cap mo-dates__h"><?php echo esc_html( mondou_academy_t( 'dates_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="mo-datelist"><li><span class="mo-date__l"><?php echo esc_html( mondou_academy_t( 'date_1_l' ) ); ?></span><span class="mo-date__d"><?php echo esc_html( mondou_academy_t( 'date_1_d' ) ); ?></span><span class="mo-date__s"><?php echo esc_html( mondou_academy_t( 'date_1_s' ) ); ?></span></li><li><span class="mo-date__l"><?php echo esc_html( mondou_academy_t( 'date_2_l' ) ); ?></span><span class="mo-date__d"><?php echo esc_html( mondou_academy_t( 'date_2_d' ) ); ?></span><span class="mo-date__s"><?php echo esc_html( mondou_academy_t( 'date_2_s' ) ); ?></span></li><li><span class="mo-date__l"><?php echo esc_html( mondou_academy_t( 'date_3_l' ) ); ?></span><span class="mo-date__d"><?php echo esc_html( mondou_academy_t( 'date_3_d' ) ); ?></span><span class="mo-date__s"><?php echo esc_html( mondou_academy_t( 'date_3_s' ) ); ?></span></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"mo-body mo-fees__note"} -->
<p class="mo-body mo-fees__note"><?php echo esc_html( mondou_academy_t( 'fees_note' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"mo-btns"} -->
<div class="wp-block-buttons mo-btns"><!-- wp:button {"className":"mo-pill"} -->
<div class="wp-block-button mo-pill"><a class="wp-block-button__link wp-element-button" href="#reserve"><?php echo esc_html( mondou_academy_t( 'cta_reserve' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
