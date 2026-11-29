<?php
/**
 * Title: From the journal: three post tiles
 * Slug: tanmono-fabrics/front-journal
 * Categories: tanmono-fabrics
 * Viewport Width: 1440
 * Description: Three post tiles on the same module with dropped offsets and the hover mask, each with a date and a title beneath.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"journal","className":"tf-sec tf-sec--journal","layout":{"type":"default"}} -->
<section id="journal" class="wp-block-group tf-sec tf-sec--journal"><!-- wp:group {"className":"tf-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group tf-wrap"><!-- wp:heading {"level":2,"className":"tf-h2"} -->
<h2 class="wp-block-heading tf-h2"><?php echo esc_html( tanmono_fabrics_t( 'jr_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"tf-posts","layout":{"type":"default"}} -->
<div class="wp-block-group tf-posts"><!-- wp:group {"className":"tf-post tf-post--1 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tf-post tf-post--1 sp-reveal sp-reveal--up"><!-- wp:group {"className":"tf-tile tf-tile--post","layout":{"type":"default"}} -->
<div class="wp-block-group tf-tile tf-tile--post"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tanmono_fabrics_img( 'p15-wrapped-coating.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p15' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:html -->
<a class="tf-mask" href="<?php echo esc_url( home_url( '/a-first-coat-2-6-metres/' ) ); ?>"><?php echo tanmono_fabrics_icon( 'roll', 'tf-glyph' ); ?><span class="tf-mask__t"><?php echo esc_html( tanmono_fabrics_t( 'jr1_t' ) ); ?></span><span class="tf-mask__l"><?php echo esc_html( tanmono_fabrics_t( 'jr1_c' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:html -->
<p class="tf-post__d"><?php echo esc_html( tanmono_fabrics_t( 'jr1_d' ) ); ?></p><h3 class="tf-post__t"><a href="<?php echo esc_url( home_url( '/a-first-coat-2-6-metres/' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'jr1_t' ) ); ?></a></h3>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tf-post tf-post--2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tf-post tf-post--2 sp-reveal sp-reveal--up"><!-- wp:group {"className":"tf-tile tf-tile--post","layout":{"type":"default"}} -->
<div class="wp-block-group tf-tile tf-tile--post"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tanmono_fabrics_img( 'p16-bolt-end-thursday.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p16' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:html -->
<a class="tf-mask" href="<?php echo esc_url( home_url( '/thursdays-at-the-bolt-end-table/' ) ); ?>"><?php echo tanmono_fabrics_icon( 'button', 'tf-glyph' ); ?><span class="tf-mask__t"><?php echo esc_html( tanmono_fabrics_t( 'jr2_t' ) ); ?></span><span class="tf-mask__l"><?php echo esc_html( tanmono_fabrics_t( 'jr2_c' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:html -->
<p class="tf-post__d"><?php echo esc_html( tanmono_fabrics_t( 'jr2_d' ) ); ?></p><h3 class="tf-post__t"><a href="<?php echo esc_url( home_url( '/thursdays-at-the-bolt-end-table/' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'jr2_t' ) ); ?></a></h3>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tf-post tf-post--3 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tf-post tf-post--3 sp-reveal sp-reveal--up"><!-- wp:group {"className":"tf-tile tf-tile--post","layout":{"type":"default"}} -->
<div class="wp-block-group tf-tile tf-tile--post"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tanmono_fabrics_img( 'p17-pulled-thread.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p17' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:html -->
<a class="tf-mask" href="<?php echo esc_url( home_url( '/pulling-a-thread-to-square-linen/' ) ); ?>"><?php echo tanmono_fabrics_icon( 'thread', 'tf-glyph' ); ?><span class="tf-mask__t"><?php echo esc_html( tanmono_fabrics_t( 'jr3_t' ) ); ?></span><span class="tf-mask__l"><?php echo esc_html( tanmono_fabrics_t( 'jr3_c' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:html -->
<p class="tf-post__d"><?php echo esc_html( tanmono_fabrics_t( 'jr3_d' ) ); ?></p><h3 class="tf-post__t"><a href="<?php echo esc_url( home_url( '/pulling-a-thread-to-square-linen/' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'jr3_t' ) ); ?></a></h3>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<p class="tf-more"><a href="<?php echo esc_url( home_url( '/journal/' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'jr_link' ) ); ?></a></p>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
