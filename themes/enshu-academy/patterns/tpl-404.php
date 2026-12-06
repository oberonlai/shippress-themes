<?php
/**
 * Title: 404
 * Slug: enshu-academy/tpl-404
 * Categories: enshu-academy
 * Keywords: college, apprenticeship, electrical
 * Viewport Width: 1440
 * Inserter: no
 * Description: Serif statement and a way back.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ea-sec ea-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ea-sec ea-pagehead"><!-- wp:paragraph {"className":"ea-label"} -->
<p class="ea-label"><?php echo esc_html( enshu_academy_t( 'nf_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"ea-h1 ea-h1--page"} -->
<h1 class="wp-block-heading ea-h1 ea-h1--page"><?php echo esc_html( enshu_academy_t( 'nf_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ea-body"} -->
<p class="ea-body"><?php echo esc_html( enshu_academy_t( 'nf_text' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ea-btns"} -->
<div class="wp-block-buttons ea-btns"><!-- wp:button {"className":"ea-btn"} -->
<div class="wp-block-button ea-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo enshu_academy_url( '/' ); ?>"><?php echo esc_html( enshu_academy_t( 'home_go' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->