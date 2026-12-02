<?php
/**
 * Title: The bike: spec cards, full-width specification table and a parallax band
 * Slug: mitsuba-cargo/page-the-bike
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: The bike: spec cards, full-width specification table and a parallax band
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mc-hero mc-ihead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-hero mc-ihead"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-hero__cols"} -->
<div class="wp-block-columns mc-hero__cols"><!-- wp:column {"width":"46%","className":"mc-hero__text"} -->
<div class="wp-block-column mc-hero__text" style="flex-basis:46%"><!-- wp:heading {"level":1,"className":"mc-h1 mc-h1--page mc-fade"} -->
<h1 class="wp-block-heading mc-h1 mc-h1--page mc-fade"><?php echo esc_html( mitsuba_cargo_t( 'bk_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-caps mc-fade mc-fade--2"} -->
<p class="mc-caps mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'bk_caps' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-lead mc-fade mc-fade--2"} -->
<p class="mc-lead mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'bk_intro' ) ); ?></p>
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
<figure class="wp-block-image size-full mc-hero__win"><img src="<?php echo mitsuba_cargo_img( 'bike-side-studio-kerb.webp' ); ?>" alt="<?php echo mitsuba_cargo_a( 'alt_bike_side' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"specs","align":"full","className":"mc-sec","layout":{"type":"default"}} -->
<section id="specs" class="wp-block-group alignfull mc-sec"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:group {"className":"mc-cards mc-cards--2 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mc-cards mc-cards--2 sp-stagger"><!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'bk_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'bk_s1_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'bk_c1_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'bk_s1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'bk_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'bk_s2_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'bk_c2_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'bk_s2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'bk_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'bk_s3_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'bk_c3_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'bk_s3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'bk_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'bk_s4_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'bk_c4_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'bk_s4_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec mc-sec--tint","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec mc-sec--tint"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'bk_s5_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-prose mc-prose--narrow"} -->
<p class="mc-prose mc-prose--narrow"><?php echo esc_html( mitsuba_cargo_t( 'bk_s5_b' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false,"className":"mc-prices"} -->
<figure class="wp-block-table mc-prices"><table><thead><tr><th><?php echo esc_html( mitsuba_cargo_t( 'sp_item' ) ); ?></th><th><?php echo esc_html( mitsuba_cargo_t( 'sp_value' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( mitsuba_cargo_t( 'sp1' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'sp1v' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'sp2' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'sp2v' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'sp3' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'sp3v' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'sp4' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'sp4v' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'sp5' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'sp5v' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'sp6' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'sp6v' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'sp7' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'sp7v' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'sp8' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'sp8v' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'sp9' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'sp9v' ) ); ?></td></tr></tbody></table><figcaption class="wp-element-caption"><?php echo esc_html( mitsuba_cargo_t( 'sp_cap' ) ); ?></figcaption></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo mitsuba_cargo_img( 'bike-box-detail.webp' ); ?>","dimRatio":0,"minHeight":620,"minHeightUnit":"px","contentPosition":"bottom left","isDark":true,"align":"full","className":"mc-band mc-band--inner sp-parallax"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left mc-band mc-band--inner sp-parallax" style="min-height:620px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo mitsuba_cargo_a( 'alt_bike_box' ); ?>" src="<?php echo mitsuba_cargo_img( 'bike-box-detail.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"mc-band__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-band__text sp-reveal sp-reveal--up"><!-- wp:heading {"className":"mc-band__h"} -->
<h2 class="wp-block-heading mc-band__h"><?php echo esc_html( mitsuba_cargo_t( 'bk_band_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-band__caps"} -->
<p class="mc-band__caps"><?php echo esc_html( mitsuba_cargo_t( 'bk_band_caps' ) ); ?></p>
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
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'bk_s6_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.34%","className":"mc-run__body"} -->
<div class="wp-block-column mc-run__body" style="flex-basis:58.34%"><!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'bk_s6_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
