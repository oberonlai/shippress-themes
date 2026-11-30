<?php
/**
 * Title: 404: lost on the river
 * Slug: ukifune-hotel/tpl-404
 * Categories: ukifune-hotel
 * Inserter: no
 * Viewport Width: 1440
 * Description: The not-found page: a title, one line and a link home.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"uk-block uk-inner","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull uk-block uk-inner"><!-- wp:group {"className":"uk-box uk-box--1000","layout":{"type":"default"}} -->
<div class="wp-block-group uk-box uk-box--1000"><!-- wp:heading {"level":1,"className":"uk-h1 uk-h1--inner"} -->
<h1 class="wp-block-heading uk-h1 uk-h1--inner"><?php echo esc_html( ukifune_hotel_t( 'e404_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"uk-copy"} -->
<p class="uk-copy"><?php echo esc_html( ukifune_hotel_t( 'e404_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"uk-more"} -->
<p class="uk-more"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( ukifune_hotel_t( 'e404_l' ) ); ?></a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
