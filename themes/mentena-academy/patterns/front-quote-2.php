<?php
/**
 * Title: Home: pull quote, portrait right
 * Slug: mentena-academy/front-quote-2
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Pull quote with a highlighter-marked phrase and a 140px circular portrait breaking out on the right.
 */
?>
<!-- wp:group {"tagName":"section","className":"ma-sec ma-sec--quote","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-sec ma-sec--quote"><!-- wp:group {"className":"ma-quote ma-quote--r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ma-quote ma-quote--r sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"1/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ma-portrait"} -->
<figure class="wp-block-image size-full ma-portrait"><img src="<?php echo mentena_academy_img( 'p08-marcus.webp' ); ?>" alt="<?php echo mentena_academy_a( 'alt_p08' ); ?>" style="aspect-ratio:1/1;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ma-quote__t","layout":{"type":"default"}} -->
<div class="wp-block-group ma-quote__t"><!-- wp:paragraph {"className":"ma-qmark"} -->
<p class="ma-qmark"><?php echo esc_html( mentena_academy_t( 'q2_mark' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-qtext"} -->
<p class="ma-qtext"><?php echo esc_html( mentena_academy_t( 'q2_a' ) ); ?><mark style="background-color:rgba(0,0,0,0)" class="ma-hl has-inline-color"><?php echo esc_html( mentena_academy_t( 'q2_b' ) ); ?></mark><?php echo esc_html( mentena_academy_t( 'q2_c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-qby"} -->
<p class="ma-qby"><?php echo esc_html( mentena_academy_t( 'q2_by' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
