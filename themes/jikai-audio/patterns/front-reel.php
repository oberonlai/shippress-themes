<?php
/**
 * Title: Front: inset reel box with a marquee word
 * Slug: jikai-audio/front-reel
 * Categories: jikai-audio
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: A control-room photograph in an inset box that drifts slowly (sp-parallax), a giant mauve marquee word crossing it, and a one-line caption.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--reel","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec ja-sec--reel"><!-- wp:group {"className":"ja-reel","layout":{"type":"default"}} -->
<div class="wp-block-group ja-reel"><!-- wp:group {"className":"ja-reel__box sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ja-reel__box sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ja-reel__fig"} -->
<figure class="wp-block-image size-full ja-reel__fig"><img src="<?php echo jikai_audio_img( 'p06.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p06' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-reel__word sp-marquee","layout":{"type":"default"}} -->
<div class="wp-block-group ja-reel__word sp-marquee"><!-- wp:paragraph {"className":"ja-reel__w"} -->
<p class="ja-reel__w"><?php echo esc_html( jikai_audio_t( 'reel_word' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-reel__w"} -->
<p class="ja-reel__w" aria-hidden="true"><?php echo esc_html( jikai_audio_t( 'reel_word' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ja-reel__cap"} -->
<p class="ja-reel__cap"><?php echo esc_html( jikai_audio_t( 'reel_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
