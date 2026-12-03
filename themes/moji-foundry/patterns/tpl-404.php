<?php
/**
 * Title: Template: not found
 * Slug: moji-foundry/tpl-404
 * Categories: moji-foundry
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Page not found with a way home.
 */
?>
<!-- wp:group {"tagName":"main","className":"mj-main","layout":{"type":"default"}} -->
<main class="wp-block-group mj-main"><!-- wp:group {"className":"mj-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-phead"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:heading {"level":1,"className":"mj-h1 mj-h1--page"} -->
<h1 class="wp-block-heading mj-h1 mj-h1--page"><?php echo esc_html( moji_foundry_t( 't_404_h' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"mj-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-sec"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:paragraph {"className":"mj-intro"} -->
<p class="mj-intro"><?php echo esc_html( moji_foundry_t( 't_404_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"mj-btn mj-btn--fill"} -->
<div class="wp-block-button mj-btn mj-btn--fill"><a class="wp-block-button__link wp-element-button" href="<?php echo moji_foundry_url( '/' ); ?>"><?php echo esc_html( moji_foundry_t( 't_home' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
