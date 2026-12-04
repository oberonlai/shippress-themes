<?php
/**
 * Title: Template: not found
 * Slug: jikai-audio/tpl-404
 * Categories: jikai-audio
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Page not found with a way home.
 */
?>
<!-- wp:group {"tagName":"main","className":"ja-main","layout":{"type":"default"}} -->
<main class="wp-block-group ja-main"><!-- wp:group {"className":"ja-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-phead"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:heading {"level":1,"className":"ja-h1 ja-h1--page"} -->
<h1 class="wp-block-heading ja-h1 ja-h1--page"><?php echo esc_html( jikai_audio_t( 't_404_h' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ja-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:paragraph {"className":"ja-intro"} -->
<p class="ja-intro"><?php echo esc_html( jikai_audio_t( 't_404_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"ja-btn ja-btn--fill"} -->
<div class="wp-block-button ja-btn ja-btn--fill"><a class="wp-block-button__link wp-element-button" href="<?php echo jikai_audio_url( '/' ); ?>"><?php echo esc_html( jikai_audio_t( 't_home' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
