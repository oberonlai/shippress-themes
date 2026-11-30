<?php
/**
 * Title: 404
 * Slug: keisan-actuaries/tpl-404
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, notes
 * Viewport Width: 1440
 * Inserter: no
 * Description: Not-found statement and a way back.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kz-sec kz-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kz-sec kz-pagehead"><!-- wp:paragraph {"className":"kz-label kz-label--left"} -->
<p class="kz-label kz-label--left"><?php echo esc_html( keisan_actuaries_t( 'nf_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"kz-h1 kz-h1--page"} -->
<h1 class="wp-block-heading kz-h1 kz-h1--page"><?php echo esc_html( keisan_actuaries_t( 'nf_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-body"} -->
<p class="kz-body"><?php echo esc_html( keisan_actuaries_t( 'nf_text' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"kz-btns"} -->
<div class="wp-block-buttons kz-btns">
<!-- wp:button {"className":"kz-pill kz-pill--solid"} -->
<div class="wp-block-button kz-pill kz-pill--solid"><a class="wp-block-button__link wp-element-button" href="<?php echo keisan_actuaries_url( '/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'nf_home' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
