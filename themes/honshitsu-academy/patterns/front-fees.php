<?php
/**
 * Title: Front: one fee card
 * Slug: honshitsu-academy/front-fees
 * Categories: honshitsu-academy
 * Keywords: front
 * Viewport Width: 1440
 * Inserter: no
 * Description: A centred 720px white card on pale grey with the cohort dates and a four-row fee table whose prices never wrap, and the one scarlet preview button.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ha-sec ha-sec--fees","anchor":"fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull ha-sec ha-sec--fees"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:group {"className":"ha-fees__card","layout":{"type":"default"}} -->
<div class="wp-block-group ha-fees__card"><!-- wp:paragraph {"className":"ha-eyebrow"} -->
<p class="ha-eyebrow"><?php echo esc_html( honshitsu_academy_t( 'fee_eb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ha-h3"} -->
<h2 class="wp-block-heading ha-h3"><?php echo esc_html( honshitsu_academy_t( 'fee_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-prose"} -->
<p class="ha-prose"><?php echo esc_html( honshitsu_academy_t( 'fee_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ha-prose"} -->
<p class="ha-prose"><?php echo esc_html( honshitsu_academy_t( 'fee_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:table {"className":"ha-fees__table"} -->
<figure class="wp-block-table ha-fees__table"><table><thead><tr><th><?php echo esc_html( honshitsu_academy_t( 'fee_th_a' ) ); ?></th><th><?php echo esc_html( honshitsu_academy_t( 'fee_th_b' ) ); ?></th></tr></thead><tbody><tr><th scope="row"><?php echo esc_html( honshitsu_academy_t( 'fee_1' ) ); ?></th><td><?php echo esc_html( honshitsu_academy_t( 'fee_1_v' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( honshitsu_academy_t( 'fee_2' ) ); ?></th><td><?php echo esc_html( honshitsu_academy_t( 'fee_2_v' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( honshitsu_academy_t( 'fee_3' ) ); ?></th><td><?php echo esc_html( honshitsu_academy_t( 'fee_3_v' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( honshitsu_academy_t( 'fee_4' ) ); ?></th><td><?php echo esc_html( honshitsu_academy_t( 'fee_4_v' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:buttons {"className":"ha-btns ha-btn--scarlet-wrap"} -->
<div class="wp-block-buttons ha-btns ha-btn--scarlet-wrap"><!-- wp:button {"className":"ha-btn ha-btn--scarlet"} -->
<div class="wp-block-button ha-btn ha-btn--scarlet"><a class="wp-block-button__link wp-element-button" href="<?php echo honshitsu_academy_url( '/#curriculum' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
