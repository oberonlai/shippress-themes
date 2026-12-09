<?php
/**
 * Title: Page: pricing
 * Slug: mondou-academy/page-pricing
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Field head, the cohort seat text beside a mini seat wall, a full-width fee table with a never-clipped price column, and refund rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mo-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-pagehead"><!-- wp:group {"className":"mo-in mo-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-pagehead__in"><!-- wp:paragraph {"className":"mo-eyebrow"} -->
<p class="mo-eyebrow"><?php echo esc_html( mondou_academy_t( 'ph_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"x-large","className":"mo-btitle mo-btitle--page"} -->
<h1 class="wp-block-heading mo-btitle mo-btitle--page has-x-large-font-size"><?php echo esc_html( mondou_academy_t( 'p_pricing_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-bstrap"} -->
<p class="mo-bstrap"><?php echo esc_html( mondou_academy_t( 'p_pricing_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mo-sec mo-sec--light","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-sec mo-sec--light"><!-- wp:group {"className":"mo-in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in"><!-- wp:group {"className":"mo-pricetop","layout":{"type":"default"}} -->
<div class="wp-block-group mo-pricetop"><!-- wp:group {"className":"mo-pricetop__l","layout":{"type":"default"}} -->
<div class="wp-block-group mo-pricetop__l"><!-- wp:heading {"level":2,"className":"mo-h3"} -->
<h2 class="wp-block-heading mo-h3"><?php echo esc_html( mondou_academy_t( 'p_pricing_1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-body"} -->
<p class="mo-body"><?php echo esc_html( mondou_academy_t( 'p_pricing_1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-pricetop__r","layout":{"type":"default"}} -->
<div class="wp-block-group mo-pricetop__r"><!-- wp:group {"className":"mo-wallbox","layout":{"type":"default"}} -->
<div class="wp-block-group mo-wallbox"><!-- wp:html -->
<div class="mo-wall mo-wall--mini" role="img" aria-label="<?php echo mondou_academy_a( 'sched_aria1' ); ?>"><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--o"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--o"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--o"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--o"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--o"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--y"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--o"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--o"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--o"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--o"></span><span class="mo-seat mo-seat--t"></span><span class="mo-seat mo-seat--o"></span></div>
<!-- /wp:html --><!-- wp:paragraph {"className":"mo-cap mo-wallbox__c"} -->
<p class="mo-cap mo-wallbox__c"><?php echo esc_html( mondou_academy_t( 'price_wall_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:table {"className":"mo-table"} -->
<figure class="wp-block-table mo-table"><table><tbody><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_1_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_1_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_1_p' ) ); ?></td></tr><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_2_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_2_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_2_p' ) ); ?></td></tr><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_3_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_3_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_3_p' ) ); ?></td></tr><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_4_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_4_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_4_p' ) ); ?></td></tr><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_5_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_5_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_5_p' ) ); ?></td></tr><tr><td class="mo-fee__n"><?php echo esc_html( mondou_academy_t( 'fee_6_n' ) ); ?></td><td class="mo-fee__d"><?php echo esc_html( mondou_academy_t( 'fee_6_d' ) ); ?></td><td class="mo-fee__p"><?php echo esc_html( mondou_academy_t( 'fee_6_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:group {"className":"mo-prows","layout":{"type":"default"}} -->
<div class="wp-block-group mo-prows"><!-- wp:group {"className":"mo-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mo-prow"><!-- wp:heading {"level":2,"className":"mo-h3"} -->
<h2 class="wp-block-heading mo-h3"><?php echo esc_html( mondou_academy_t( 'p_pricing_2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-body"} -->
<p class="mo-body"><?php echo esc_html( mondou_academy_t( 'p_pricing_2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mo-prow"><!-- wp:heading {"level":2,"className":"mo-h3"} -->
<h2 class="wp-block-heading mo-h3"><?php echo esc_html( mondou_academy_t( 'p_pricing_3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-body"} -->
<p class="mo-body"><?php echo esc_html( mondou_academy_t( 'p_pricing_3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"mo-btns"} -->
<div class="wp-block-buttons mo-btns"><!-- wp:button {"className":"mo-pill"} -->
<div class="wp-block-button mo-pill"><a class="wp-block-button__link wp-element-button" href="/booking/"><?php echo esc_html( mondou_academy_t( 'cta_reserve' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
