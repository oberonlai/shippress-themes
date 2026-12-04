<?php
/**
 * Title: Front: what twelve weeks change
 * Slug: koeage-academy/front-change
 * Categories: koeage-academy
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Chevron, centred heading and narrative, three icon columns, and two captioned 525 px photo cards.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-change","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-change"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:html -->
<p class="ka-chevwrap"><?php echo koeage_academy_icon( 'chevron' ); ?></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"ka-h2"} -->
<h2 class="wp-block-heading ka-h2"><?php echo esc_html( koeage_academy_t( 'change_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ka-narr"} -->
<p class="ka-narr"><?php echo esc_html( koeage_academy_t( 'change_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ka-cols sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ka-cols sp-stagger"><!-- wp:group {"className":"ka-col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ka-col sp-reveal sp-reveal--up"><!-- wp:html -->
<?php echo koeage_academy_icon( 'doc' ); ?>
<!-- /wp:html --><!-- wp:heading {"level":3,"className":"ka-col__h"} -->
<h3 class="wp-block-heading ka-col__h"><?php echo esc_html( koeage_academy_t( 'col1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ka-col__p"} -->
<p class="ka-col__p"><?php echo esc_html( koeage_academy_t( 'col1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ka-col sp-reveal sp-reveal--up"><!-- wp:html -->
<?php echo koeage_academy_icon( 'stand' ); ?>
<!-- /wp:html --><!-- wp:heading {"level":3,"className":"ka-col__h"} -->
<h3 class="wp-block-heading ka-col__h"><?php echo esc_html( koeage_academy_t( 'col2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ka-col__p"} -->
<p class="ka-col__p"><?php echo esc_html( koeage_academy_t( 'col2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ka-col sp-reveal sp-reveal--up"><!-- wp:html -->
<?php echo koeage_academy_icon( 'camera' ); ?>
<!-- /wp:html --><!-- wp:heading {"level":3,"className":"ka-col__h"} -->
<h3 class="wp-block-heading ka-col__h"><?php echo esc_html( koeage_academy_t( 'col3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ka-col__p"} -->
<p class="ka-col__p"><?php echo esc_html( koeage_academy_t( 'col3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ka-cards sp-stagger"><!-- wp:group {"className":"ka-card2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ka-card2 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ka-card2__img"} -->
<figure class="wp-block-image size-full ka-card2__img"><img src="<?php echo koeage_academy_img( 'p1.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_p1' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ka-card2__cap"} -->
<p class="ka-card2__cap"><?php echo esc_html( koeage_academy_t( 'card1_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-card2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ka-card2 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ka-card2__img"} -->
<figure class="wp-block-image size-full ka-card2__img"><img src="<?php echo koeage_academy_img( 'p2.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_p2' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ka-card2__cap"} -->
<p class="ka-card2__cap"><?php echo esc_html( koeage_academy_t( 'card2_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
