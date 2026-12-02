<?php
/**
 * Title: Home: tutors, text left and three portraits
 * Slug: miru-academy/front-tutors
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Home: tutors, text left and three portraits
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mi-sec mi-tutors","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mi-sec mi-tutors"><!-- wp:group {"className":"mi-wrap mi-tutors__grid","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap mi-tutors__grid"><!-- wp:group {"className":"mi-tutors__text","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tutors__text"><!-- wp:heading {"className":"mi-h2"} -->
<h2 class="wp-block-heading mi-h2"><?php echo esc_html( miru_academy_t( 'tut_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'tut_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'tut_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-textlink mi-textlink--big"} -->
<p class="mi-textlink mi-textlink--big"><a href="<?php echo miru_academy_url( '/tutors/' ); ?>"><?php echo esc_html( miru_academy_t( 'tut_cta' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-tutors__cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tutors__cards sp-stagger"><!-- wp:group {"className":"mi-tutor sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tutor sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mi-tutor__img"} -->
<figure class="wp-block-image size-full mi-tutor__img"><img src="<?php echo miru_academy_img( 'img-09.webp' ); ?>" alt="<?php echo miru_academy_a( 'alt_img09' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"mi-tutor__n"} -->
<h3 class="wp-block-heading mi-tutor__n"><?php echo esc_html( miru_academy_t( 'tut1_n' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-tutor__r"} -->
<p class="mi-tutor__r"><?php echo esc_html( miru_academy_t( 'tut1_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-tutor sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tutor sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mi-tutor__img"} -->
<figure class="wp-block-image size-full mi-tutor__img"><img src="<?php echo miru_academy_img( 'img-10.webp' ); ?>" alt="<?php echo miru_academy_a( 'alt_img10' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"mi-tutor__n"} -->
<h3 class="wp-block-heading mi-tutor__n"><?php echo esc_html( miru_academy_t( 'tut2_n' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-tutor__r"} -->
<p class="mi-tutor__r"><?php echo esc_html( miru_academy_t( 'tut2_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-tutor sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tutor sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mi-tutor__img"} -->
<figure class="wp-block-image size-full mi-tutor__img"><img src="<?php echo miru_academy_img( 'img-11.webp' ); ?>" alt="<?php echo miru_academy_a( 'alt_img11' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"mi-tutor__n"} -->
<h3 class="wp-block-heading mi-tutor__n"><?php echo esc_html( miru_academy_t( 'tut3_n' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-tutor__r"} -->
<p class="mi-tutor__r"><?php echo esc_html( miru_academy_t( 'tut3_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
