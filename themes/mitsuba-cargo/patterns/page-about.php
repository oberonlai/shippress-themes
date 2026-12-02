<?php
/**
 * Title: About: workshop story, three cards, parallax band and people
 * Slug: mitsuba-cargo/page-about
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: About: workshop story, three cards, parallax band and people
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mc-hero mc-ihead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-hero mc-ihead"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-hero__cols"} -->
<div class="wp-block-columns mc-hero__cols"><!-- wp:column {"width":"46%","className":"mc-hero__text"} -->
<div class="wp-block-column mc-hero__text" style="flex-basis:46%"><!-- wp:heading {"level":1,"className":"mc-h1 mc-h1--page mc-fade"} -->
<h1 class="wp-block-heading mc-h1 mc-h1--page mc-fade"><?php echo esc_html( mitsuba_cargo_t( 'ab_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-caps mc-fade mc-fade--2"} -->
<p class="mc-caps mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'ab_caps' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-lead mc-fade mc-fade--2"} -->
<p class="mc-lead mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'ab_intro' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mc-hero__act mc-fade mc-fade--3","layout":{"type":"default"}} -->
<div class="wp-block-group mc-hero__act mc-fade mc-fade--3"><!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill"} -->
<div class="wp-block-button mc-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo mitsuba_cargo_url( '/reserve/' ); ?>"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%","className":"mc-hero__photo"} -->
<div class="wp-block-column mc-hero__photo" style="flex-basis:50%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mc-hero__win"} -->
<figure class="wp-block-image size-full mc-hero__win"><img src="<?php echo mitsuba_cargo_img( 'about-workshop.webp' ); ?>" alt="<?php echo mitsuba_cargo_a( 'alt_about_ws' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec mc-run","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec mc-run"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-run__cols"} -->
<div class="wp-block-columns mc-run__cols"><!-- wp:column {"width":"41.66%","className":"mc-run__head"} -->
<div class="wp-block-column mc-run__head" style="flex-basis:41.66%"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'ab_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.34%","className":"mc-run__body"} -->
<div class="wp-block-column mc-run__body" style="flex-basis:58.34%"><!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'ab_s1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec mc-sec--tint","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec mc-sec--tint"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:group {"className":"mc-cards mc-cards--3 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mc-cards mc-cards--3 sp-stagger"><!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'ab_eyebrow_ws' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'ab_s2_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'ab_card1_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'ab_s2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'ab_eyebrow_ts' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'ab_s3_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'ab_card2_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'ab_s3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'ab_eyebrow_fp' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'ab_s4_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'ab_card3_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'ab_s4_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo mitsuba_cargo_img( 'about-bench.webp' ); ?>","dimRatio":0,"minHeight":620,"minHeightUnit":"px","contentPosition":"bottom left","isDark":true,"align":"full","className":"mc-band mc-band--inner sp-parallax"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left mc-band mc-band--inner sp-parallax" style="min-height:620px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo mitsuba_cargo_a( 'alt_about_bench' ); ?>" src="<?php echo mitsuba_cargo_img( 'about-bench.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"mc-band__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-band__text sp-reveal sp-reveal--up"><!-- wp:heading {"className":"mc-band__h"} -->
<h2 class="wp-block-heading mc-band__h"><?php echo esc_html( mitsuba_cargo_t( 'ab_band_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-band__caps"} -->
<p class="mc-band__caps"><?php echo esc_html( mitsuba_cargo_t( 'ab_band_caps' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill mc-pill--light"} -->
<div class="wp-block-button mc-pill mc-pill--light"><a class="wp-block-button__link wp-element-button" href="<?php echo mitsuba_cargo_url( '/reserve/' ); ?>"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec mc-run mc-sec--after-band","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec mc-run mc-sec--after-band"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-run__cols"} -->
<div class="wp-block-columns mc-run__cols"><!-- wp:column {"width":"41.66%","className":"mc-run__head"} -->
<div class="wp-block-column mc-run__head" style="flex-basis:41.66%"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'ab_s5_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.34%","className":"mc-run__body"} -->
<div class="wp-block-column mc-run__body" style="flex-basis:58.34%"><!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'ab_s5_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec mc-lsec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec mc-lsec"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-run__cols"} -->
<div class="wp-block-columns mc-run__cols"><!-- wp:column {"width":"41.66%","className":"mc-run__head"} -->
<div class="wp-block-column mc-run__head" style="flex-basis:41.66%"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'ab_s6_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'ab_s6_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.34%","className":"mc-run__body"} -->
<div class="wp-block-column mc-run__body" style="flex-basis:58.34%"><!-- wp:group {"className":"mc-people","layout":{"type":"default"}} -->
<div class="wp-block-group mc-people"><!-- wp:group {"className":"mc-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mc-prow"><!-- wp:paragraph {"className":"mc-prow__n"} -->
<p class="mc-prow__n"><?php echo esc_html( mitsuba_cargo_t( 'p1_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-prow__r"} -->
<p class="mc-prow__r"><?php echo esc_html( mitsuba_cargo_t( 'p1_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mc-prow"><!-- wp:paragraph {"className":"mc-prow__n"} -->
<p class="mc-prow__n"><?php echo esc_html( mitsuba_cargo_t( 'p2_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-prow__r"} -->
<p class="mc-prow__r"><?php echo esc_html( mitsuba_cargo_t( 'p2_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mc-prow"><!-- wp:paragraph {"className":"mc-prow__n"} -->
<p class="mc-prow__n"><?php echo esc_html( mitsuba_cargo_t( 'p3_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-prow__r"} -->
<p class="mc-prow__r"><?php echo esc_html( mitsuba_cargo_t( 'p3_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mc-prow"><!-- wp:paragraph {"className":"mc-prow__n"} -->
<p class="mc-prow__n"><?php echo esc_html( mitsuba_cargo_t( 'p4_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-prow__r"} -->
<p class="mc-prow__r"><?php echo esc_html( mitsuba_cargo_t( 'p4_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mc-prow"><!-- wp:paragraph {"className":"mc-prow__n"} -->
<p class="mc-prow__n"><?php echo esc_html( mitsuba_cargo_t( 'p5_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-prow__r"} -->
<p class="mc-prow__r"><?php echo esc_html( mitsuba_cargo_t( 'p5_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mc-prow"><!-- wp:paragraph {"className":"mc-prow__n"} -->
<p class="mc-prow__n"><?php echo esc_html( mitsuba_cargo_t( 'p6_n' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-prow__r"} -->
<p class="mc-prow__r"><?php echo esc_html( mitsuba_cargo_t( 'p6_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
