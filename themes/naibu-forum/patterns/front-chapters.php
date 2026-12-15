<?php
/**
 * Title: Home: chapter portrait strip
 * Slug: naibu-forum/front-chapters
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Four tall 9:16 photos on the dark band, 24px gap, chapter name below each; horizontal scroll row on mobile.
 */
?>
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--dark","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-sec nf-sec--dark"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:group {"className":"nf-head","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head"><!-- wp:group {"className":"nf-head__l","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head__l"><!-- wp:paragraph {"className":"nf-pill"} -->
<p class="nf-pill"><?php echo esc_html( naibu_forum_t( 'ch_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"display-m","className":"nf-h2"} -->
<h2 class="wp-block-heading nf-h2 has-display-m-font-size"><?php echo esc_html( naibu_forum_t( 'ch_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-head__r","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head__r"><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ch_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-strip","layout":{"type":"default"}} -->
<div class="wp-block-group nf-strip"><!-- wp:group {"className":"nf-chap","layout":{"type":"default"}} -->
<div class="wp-block-group nf-chap"><!-- wp:image {"aspectRatio":"9/16","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"nf-ph nf-ph--tall"} -->
<figure class="wp-block-image size-full nf-ph nf-ph--tall"><img src="<?php echo naibu_forum_img( 'chapter-amsterdam.webp' ); ?>" alt="<?php echo naibu_forum_a( 'alt_img04' ); ?>" style="aspect-ratio:9/16;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:heading {"level":3,"fontSize":"chapter","className":"nf-chap__h"} -->
<h3 class="wp-block-heading nf-chap__h has-chapter-font-size"><?php echo esc_html( naibu_forum_t( 'ch_1' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-chap__l"} -->
<p class="nf-chap__l"><?php echo esc_html( naibu_forum_t( 'ch_1_l' ) ); ?> · <?php echo esc_html( naibu_forum_t( 'ch_line' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-chap","layout":{"type":"default"}} -->
<div class="wp-block-group nf-chap"><!-- wp:image {"aspectRatio":"9/16","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"nf-ph nf-ph--tall"} -->
<figure class="wp-block-image size-full nf-ph nf-ph--tall"><img src="<?php echo naibu_forum_img( 'chapter-toronto.webp' ); ?>" alt="<?php echo naibu_forum_a( 'alt_img05' ); ?>" style="aspect-ratio:9/16;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:heading {"level":3,"fontSize":"chapter","className":"nf-chap__h"} -->
<h3 class="wp-block-heading nf-chap__h has-chapter-font-size"><?php echo esc_html( naibu_forum_t( 'ch_2' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-chap__l"} -->
<p class="nf-chap__l"><?php echo esc_html( naibu_forum_t( 'ch_2_l' ) ); ?> · <?php echo esc_html( naibu_forum_t( 'ch_line' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-chap","layout":{"type":"default"}} -->
<div class="wp-block-group nf-chap"><!-- wp:image {"aspectRatio":"9/16","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"nf-ph nf-ph--tall"} -->
<figure class="wp-block-image size-full nf-ph nf-ph--tall"><img src="<?php echo naibu_forum_img( 'chapter-singapore.webp' ); ?>" alt="<?php echo naibu_forum_a( 'alt_img06' ); ?>" style="aspect-ratio:9/16;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:heading {"level":3,"fontSize":"chapter","className":"nf-chap__h"} -->
<h3 class="wp-block-heading nf-chap__h has-chapter-font-size"><?php echo esc_html( naibu_forum_t( 'ch_3' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-chap__l"} -->
<p class="nf-chap__l"><?php echo esc_html( naibu_forum_t( 'ch_3_l' ) ); ?> · <?php echo esc_html( naibu_forum_t( 'ch_line' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-chap","layout":{"type":"default"}} -->
<div class="wp-block-group nf-chap"><!-- wp:image {"aspectRatio":"9/16","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"nf-ph nf-ph--tall"} -->
<figure class="wp-block-image size-full nf-ph nf-ph--tall"><img src="<?php echo naibu_forum_img( 'chapter-chicago.webp' ); ?>" alt="<?php echo naibu_forum_a( 'alt_img07' ); ?>" style="aspect-ratio:9/16;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:heading {"level":3,"fontSize":"chapter","className":"nf-chap__h"} -->
<h3 class="wp-block-heading nf-chap__h has-chapter-font-size"><?php echo esc_html( naibu_forum_t( 'ch_4' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-chap__l"} -->
<p class="nf-chap__l"><?php echo esc_html( naibu_forum_t( 'ch_4_l' ) ); ?> · <?php echo esc_html( naibu_forum_t( 'ch_line' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
