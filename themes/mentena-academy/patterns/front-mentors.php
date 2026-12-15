<?php
/**
 * Title: Home: mentors in the column
 * Slug: mentena-academy/front-mentors
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Heading and two mentor paragraphs, each with a 96px circular portrait floated left inside the 576px column.
 */
?>
<!-- wp:group {"tagName":"section","className":"ma-sec ma-sec--mentors","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-sec ma-sec--mentors"><!-- wp:group {"className":"ma-col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ma-col sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ma-h2"} -->
<h2 class="wp-block-heading ma-h2 has-x-large-font-size"><?php echo esc_html( mentena_academy_t( 'men_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ma-mentor","layout":{"type":"default"}} -->
<div class="wp-block-group ma-mentor"><!-- wp:image {"aspectRatio":"1/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ma-mentor__ph"} -->
<figure class="wp-block-image size-full ma-mentor__ph"><img src="<?php echo mentena_academy_img( 'p09-rafael.webp' ); ?>" alt="<?php echo mentena_academy_a( 'alt_p09' ); ?>" style="aspect-ratio:1/1;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ma-mentor__p"} -->
<p class="ma-mentor__p"><strong><?php echo esc_html( mentena_academy_t( 'm1_n' ) ); ?></strong> <?php echo esc_html( mentena_academy_t( 'm1_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-mentor","layout":{"type":"default"}} -->
<div class="wp-block-group ma-mentor"><!-- wp:image {"aspectRatio":"1/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ma-mentor__ph"} -->
<figure class="wp-block-image size-full ma-mentor__ph"><img src="<?php echo mentena_academy_img( 'p10-priya.webp' ); ?>" alt="<?php echo mentena_academy_a( 'alt_p10' ); ?>" style="aspect-ratio:1/1;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ma-mentor__p"} -->
<p class="ma-mentor__p"><strong><?php echo esc_html( mentena_academy_t( 'm2_n' ) ); ?></strong> <?php echo esc_html( mentena_academy_t( 'm2_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ma-more"} -->
<p class="ma-more"><a href="/mentors/"><?php echo esc_html( mentena_academy_t( 'men_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
