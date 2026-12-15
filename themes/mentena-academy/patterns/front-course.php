<?php
/**
 * Title: Home: how the course works
 * Slug: mentena-academy/front-course
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Column heading and two paragraphs, a 928px 16:9 figure with caption and a five-line ruled list of the twelve weeks.
 */
?>
<!-- wp:group {"tagName":"section","className":"ma-sec ma-sec--course","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-sec ma-sec--course"><!-- wp:group {"className":"ma-col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ma-col sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ma-h2"} -->
<h2 class="wp-block-heading ma-h2 has-x-large-font-size"><?php echo esc_html( mentena_academy_t( 'course_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ma-body"} -->
<p class="ma-body"><?php echo esc_html( mentena_academy_t( 'course_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-body"} -->
<p class="ma-body"><?php echo esc_html( mentena_academy_t( 'course_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-fig sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ma-fig sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ma-fig__ph"} -->
<figure class="wp-block-image size-full ma-fig__ph"><img src="<?php echo mentena_academy_img( 'p06-hands-keyboard.webp' ); ?>" alt="<?php echo mentena_academy_a( 'alt_p06' ); ?>" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ma-cap"} -->
<p class="ma-cap"><?php echo esc_html( mentena_academy_t( 'course_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-col","layout":{"type":"default"}} -->
<div class="wp-block-group ma-col"><!-- wp:list {"className":"ma-weeks"} -->
<ul class="wp-block-list ma-weeks"><!-- wp:list-item -->
<li><strong><?php echo esc_html( mentena_academy_t( 'wk_0_a' ) ); ?></strong> <?php echo esc_html( mentena_academy_t( 'wk_0_b' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong><?php echo esc_html( mentena_academy_t( 'wk_1_a' ) ); ?></strong> <?php echo esc_html( mentena_academy_t( 'wk_1_b' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong><?php echo esc_html( mentena_academy_t( 'wk_4_a' ) ); ?></strong> <?php echo esc_html( mentena_academy_t( 'wk_4_b' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong><?php echo esc_html( mentena_academy_t( 'wk_7_a' ) ); ?></strong> <?php echo esc_html( mentena_academy_t( 'wk_7_b' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong><?php echo esc_html( mentena_academy_t( 'wk_10_a' ) ); ?></strong> <?php echo esc_html( mentena_academy_t( 'wk_10_b' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
