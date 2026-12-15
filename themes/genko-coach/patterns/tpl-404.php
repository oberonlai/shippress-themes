<?php
/**
 * Title: 404
 * Slug: genko-coach/tpl-404
 * Categories: genko-coach
 * Keywords: not found
 * Viewport Width: 1440
 * Inserter: no
 * Description: A short statement and a way back.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"gk-sec gk-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-sec gk-pagehead"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'nf_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"gk-h1 gk-h1--page"} -->
<h1 class="wp-block-heading gk-h1 gk-h1--page"><?php echo esc_html( genko_coach_t( 'nf_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-lead"} -->
<p class="gk-lead"><?php echo esc_html( genko_coach_t( 'nf_text' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"gk-btns"} -->
<div class="wp-block-buttons gk-btns"><!-- wp:button {"className":"gk-btn gk-btn--ink"} -->
<div class="wp-block-button gk-btn gk-btn--ink"><a class="wp-block-button__link wp-element-button" href="<?php echo genko_coach_url( '/' ); ?>"><?php echo esc_html( genko_coach_t( 'home_go' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
