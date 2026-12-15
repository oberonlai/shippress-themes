<?php
/**
 * Title: Home: who we are
 * Slug: naibu-forum/front-intro
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Offset head (intro from 52%) and a 5:3 photo with caption at right 7/12.
 */
?>
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--paper","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-sec nf-sec--paper"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:group {"className":"nf-head","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head"><!-- wp:group {"className":"nf-head__l","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head__l"><!-- wp:paragraph {"className":"nf-pill"} -->
<p class="nf-pill"><?php echo esc_html( naibu_forum_t( 'intro_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"display-m","className":"nf-h2"} -->
<h2 class="wp-block-heading nf-h2 has-display-m-font-size"><?php echo esc_html( naibu_forum_t( 'intro_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-head__r","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head__r"><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'intro_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'intro_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-intro__fig","layout":{"type":"default"}} -->
<div class="wp-block-group nf-intro__fig"><!-- wp:image {"aspectRatio":"5/3","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"nf-ph"} -->
<figure class="wp-block-image size-full nf-ph"><img src="<?php echo naibu_forum_img( 'intro-template.webp' ); ?>" alt="<?php echo naibu_forum_a( 'alt_img02' ); ?>" style="aspect-ratio:5/3;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"nf-cap"} -->
<p class="nf-cap"><?php echo esc_html( naibu_forum_t( 'intro_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
