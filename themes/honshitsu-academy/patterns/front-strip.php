<?php
/**
 * Title: Front: pale call-to-action strip
 * Slug: honshitsu-academy/front-strip
 * Categories: honshitsu-academy
 * Keywords: front
 * Viewport Width: 1440
 * Inserter: no
 * Description: Pale grey strip with one line, the scarlet preview button and two ink chips (12 weeks, cohort of 24).
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ha-strip","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-strip"><!-- wp:group {"className":"ha-strip__in","layout":{"type":"default"}} -->
<div class="wp-block-group ha-strip__in"><!-- wp:paragraph {"className":"ha-strip__line"} -->
<p class="ha-strip__line"><?php echo esc_html( honshitsu_academy_t( 'strip_line' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ha-btns ha-btn--scarlet-wrap"} -->
<div class="wp-block-buttons ha-btns ha-btn--scarlet-wrap"><!-- wp:button {"className":"ha-btn ha-btn--scarlet"} -->
<div class="wp-block-button ha-btn ha-btn--scarlet"><a class="wp-block-button__link wp-element-button" href="<?php echo honshitsu_academy_url( '/#curriculum' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:html -->
<ul class="ha-chips"><li><?php echo esc_html( honshitsu_academy_t( 'chip_1' ) ); ?></li><li><?php echo esc_html( honshitsu_academy_t( 'chip_2' ) ); ?></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
