<?php
/**
 * Title: Inner: booking call to action
 * Slug: jikai-audio/inner-cta
 * Categories: jikai-audio
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: A deep wine band that closes an inner page with the one booking pill.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ja-cta","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-cta"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-cta__in","layout":{"type":"default"}} -->
<div class="wp-block-group ja-cta__in"><!-- wp:heading {"level":2,"className":"ja-cta__h"} -->
<h2 class="wp-block-heading ja-cta__h"><?php echo esc_html( jikai_audio_t( 'bk_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-cta__p"} -->
<p class="ja-cta__p"><?php echo esc_html( jikai_audio_t( 'bk_facts' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="ja-pd ja-pd--light" href="<?php echo jikai_audio_url( '/book/' ); ?>"><span class="ja-pd__pill"><?php echo esc_html( jikai_audio_t( 'cta_book' ) ); ?></span><span class="ja-pd__disc"><svg viewBox="0 0 22 22" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h15M12.5 5.5L18 11l-5.5 5.5"/></svg></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
