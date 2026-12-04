<?php
/**
 * Title: Template: 404
 * Slug: honshitsu-academy/tpl-404
 * Categories: honshitsu-academy
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: A plain head with a short note and a button back to the home page.
 */
?>
<!-- wp:group {"tagName":"main","className":"ha-main","layout":{"type":"default"}} -->
<main class="wp-block-group ha-main"><!-- wp:group {"tagName":"section","align":"full","className":"ha-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-phead"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:heading {"level":1,"className":"ha-h1 ha-h1--page"} -->
<h1 class="wp-block-heading ha-h1 ha-h1--page"><?php echo esc_html( honshitsu_academy_t( 'nf_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-phead__lede"} -->
<p class="ha-phead__lede"><?php echo esc_html( honshitsu_academy_t( 'nf_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ha-btns ha-btn--scarlet-wrap"} -->
<div class="wp-block-buttons ha-btns ha-btn--scarlet-wrap"><!-- wp:button {"className":"ha-btn ha-btn--scarlet"} -->
<div class="wp-block-button ha-btn ha-btn--scarlet"><a class="wp-block-button__link wp-element-button" href="<?php echo honshitsu_academy_url( '/' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nf_btn' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
