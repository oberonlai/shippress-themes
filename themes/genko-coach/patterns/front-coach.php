<?php
/**
 * Title: Home: the coach
 * Slug: genko-coach/front-coach
 * Categories: genko-coach
 * Keywords: coach, portrait, bench
 * Viewport Width: 1440
 * Description: A white sheet with a U-shaped window holding the coach's portrait and a vertical pair; the bio and the bench as hairline rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"coach","className":"gk-sec gk-coach","layout":{"type":"default"}} -->
<section id="coach" class="wp-block-group alignfull gk-sec gk-coach"><!-- wp:group {"className":"gk-coach__grid","layout":{"type":"default"}} -->
<div class="wp-block-group gk-coach__grid"><!-- wp:group {"className":"gk-coach__panel sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group gk-coach__panel sp-reveal sp-reveal--up"><!-- wp:group {"className":"gk-coach__stick","layout":{"type":"default"}} -->
<div class="wp-block-group gk-coach__stick"><!-- wp:group {"className":"gk-sheet gk-sheet--coach","layout":{"type":"default"}} -->
<div class="wp-block-group gk-sheet gk-sheet--coach"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-window"} -->
<figure class="wp-block-image size-full gk-window"><img src="<?php echo genko_coach_img( 'coach-ilse.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p09' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"gk-vert gk-vert--l"} -->
<p class="gk-vert gk-vert--l"><?php echo esc_html( genko_coach_t( 'coach_pair_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-vert gk-vert--r gk-ring"} -->
<p class="gk-vert gk-vert--r gk-ring"><?php echo esc_html( genko_coach_t( 'coach_pair_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gk-pairline gk-ring gk-pairline--coach"} -->
<p class="gk-pairline gk-ring gk-pairline--coach"><?php echo esc_html( genko_coach_t( 'coach_pair_line' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-coach__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group gk-coach__text sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"gk-h2"} -->
<h2 class="wp-block-heading gk-h2"><?php echo esc_html( genko_coach_t( 'coach_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'coach_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'coach_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"gk-bench","layout":{"type":"default"}} -->
<div class="wp-block-group gk-bench"><!-- wp:heading {"level":3,"className":"gk-bench__h"} -->
<h3 class="wp-block-heading gk-bench__h"><?php echo esc_html( genko_coach_t( 'bench_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"gk-bench__row","layout":{"type":"default"}} -->
<div class="wp-block-group gk-bench__row"><!-- wp:paragraph {"className":"gk-bench__n"} -->
<p class="gk-bench__n"><?php echo esc_html( genko_coach_t( 'b1_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-bench__r"} -->
<p class="gk-bench__r"><?php echo esc_html( genko_coach_t( 'b1_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-bench__row","layout":{"type":"default"}} -->
<div class="wp-block-group gk-bench__row"><!-- wp:paragraph {"className":"gk-bench__n"} -->
<p class="gk-bench__n"><?php echo esc_html( genko_coach_t( 'b2_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-bench__r"} -->
<p class="gk-bench__r"><?php echo esc_html( genko_coach_t( 'b2_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-bench__row","layout":{"type":"default"}} -->
<div class="wp-block-group gk-bench__row"><!-- wp:paragraph {"className":"gk-bench__n"} -->
<p class="gk-bench__n"><?php echo esc_html( genko_coach_t( 'b3_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-bench__r"} -->
<p class="gk-bench__r"><?php echo esc_html( genko_coach_t( 'b3_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-bench__row","layout":{"type":"default"}} -->
<div class="wp-block-group gk-bench__row"><!-- wp:paragraph {"className":"gk-bench__n"} -->
<p class="gk-bench__n"><?php echo esc_html( genko_coach_t( 'b4_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-bench__r"} -->
<p class="gk-bench__r"><?php echo esc_html( genko_coach_t( 'b4_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-bench__row","layout":{"type":"default"}} -->
<div class="wp-block-group gk-bench__row"><!-- wp:paragraph {"className":"gk-bench__n"} -->
<p class="gk-bench__n"><?php echo esc_html( genko_coach_t( 'b5_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-bench__r"} -->
<p class="gk-bench__r"><?php echo esc_html( genko_coach_t( 'b5_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-bench__row","layout":{"type":"default"}} -->
<div class="wp-block-group gk-bench__row"><!-- wp:paragraph {"className":"gk-bench__n"} -->
<p class="gk-bench__n"><?php echo esc_html( genko_coach_t( 'b6_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-bench__r"} -->
<p class="gk-bench__r"><?php echo esc_html( genko_coach_t( 'b6_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
