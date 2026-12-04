<?php
/**
 * Title: Front: coaches
 * Slug: koeage-academy/front-coaches
 * Categories: koeage-academy
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Heading, a paragraph and a two-column text list of seven people with teal ticks; a coach photograph bleeds to the right edge.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-coaches","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-coaches"><!-- wp:group {"className":"ka-wrap ka-split ka-split--coach","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-split ka-split--coach"><!-- wp:group {"className":"ka-split__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ka-split__tx"><!-- wp:paragraph {"className":"ka-eyebrow"} -->
<p class="ka-eyebrow"><?php echo esc_html( koeage_academy_t( 'coaches_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--left"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--left"><?php echo esc_html( koeage_academy_t( 'coaches_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'coaches_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="ka-people"><li><strong><?php echo esc_html( koeage_academy_t( 'pp_1_n' ) ); ?></strong><span><?php echo esc_html( koeage_academy_t( 'pp_1_r' ) ); ?></span></li><li><strong><?php echo esc_html( koeage_academy_t( 'pp_2_n' ) ); ?></strong><span><?php echo esc_html( koeage_academy_t( 'pp_2_r' ) ); ?></span></li><li><strong><?php echo esc_html( koeage_academy_t( 'pp_3_n' ) ); ?></strong><span><?php echo esc_html( koeage_academy_t( 'pp_3_r' ) ); ?></span></li><li><strong><?php echo esc_html( koeage_academy_t( 'pp_4_n' ) ); ?></strong><span><?php echo esc_html( koeage_academy_t( 'pp_4_r' ) ); ?></span></li><li><strong><?php echo esc_html( koeage_academy_t( 'pp_5_n' ) ); ?></strong><span><?php echo esc_html( koeage_academy_t( 'pp_5_r' ) ); ?></span></li><li><strong><?php echo esc_html( koeage_academy_t( 'pp_6_n' ) ); ?></strong><span><?php echo esc_html( koeage_academy_t( 'pp_6_r' ) ); ?></span></li><li><strong><?php echo esc_html( koeage_academy_t( 'pp_7_n' ) ); ?></strong><span><?php echo esc_html( koeage_academy_t( 'pp_7_r' ) ); ?></span></li></ul>
<!-- /wp:html --><!-- wp:paragraph {"className":"ka-textlink"} -->
<p class="ka-textlink"><a href="<?php echo koeage_academy_url( '/coaches/' ); ?>"><?php echo esc_html( koeage_academy_t( 'coaches_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-bleed","layout":{"type":"default"}} -->
<div class="wp-block-group ka-bleed"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo koeage_academy_img( 'c1.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_c1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
