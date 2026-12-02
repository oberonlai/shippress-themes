<?php
/**
 * Title: Template: 404
 * Slug: nobasu-growth/tpl-404
 * Categories: nobasu-growth
 * Keywords: landing, audit
 * Viewport Width: 1440
 * Inserter: no
 * Description: Not found page with a pill home.
 */
?>
<!-- wp:group {"className":"nb-main","tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group nb-main"><!-- wp:group {"className":"nb-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-phead"><!-- wp:group {"className":"nb-in nb-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in nb-phead__in"><!-- wp:heading {"level":1,"className":"nb-h1 nb-h1--page"} -->
<h1 class="wp-block-heading nb-h1 nb-h1--page"><?php echo esc_html( nobasu_growth_t( 'nf_h1' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="nb-br nb-br--tl nb-br--ph2" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg><svg class="nb-br nb-br--bl nb-br--ph2" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg>
<!-- /wp:html --></section>
<!-- /wp:group --><!-- wp:group {"className":"nb-sec nb-sec--in ","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-sec nb-sec--in "><!-- wp:group {"className":"nb-in","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in"><!-- wp:group {"className":"nb-prose","layout":{"type":"default"}} -->
<div class="wp-block-group nb-prose"><!-- wp:paragraph {"className":"nb-body"} -->
<p class="nb-body"><?php echo esc_html( nobasu_growth_t( 'nf_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"nb-btns"} -->
<div class="wp-block-buttons nb-btns"><!-- wp:button {"className":"nb-pill"} -->
<div class="wp-block-button nb-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo nobasu_growth_url( '/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'back_home' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->