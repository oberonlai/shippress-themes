<?php
/**
 * Title: Template: 404
 * Slug: toki-workshops/tpl-404
 * Categories: toki-workshops
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Not found page.
 */
?>
<!-- wp:group {"tagName":"main","className":"tk-main","layout":{"type":"default"}} -->
<main class="wp-block-group tk-main"><!-- wp:group {"className":"tk-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-phead"><!-- wp:group {"className":"tk-wide tk-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-phead__in"><!-- wp:heading {"level":1,"className":"tk-h1 tk-h1--page"} -->
<h1 class="wp-block-heading tk-h1 tk-h1--page"><?php echo esc_html( toki_workshops_t( 't_404' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-sec"><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 't_404_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":""} -->
<div class="wp-block-buttons "><!-- wp:button {"className":"tk-btn"} -->
<div class="wp-block-button tk-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo toki_workshops_url( '/' ); ?>"><?php echo esc_html( toki_workshops_t( 't_home' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
