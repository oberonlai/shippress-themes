<?php
/**
 * Title: Home: format pair and four photo-top track cards
 * Slug: kasetsu-cohort/front-tracks
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Centred twin-format pair with line icons, then four soft-shadow cards with a photo flush on top, an amber week chip and a cobalt Learn more link.
 */
?>
<!-- wp:group {"className":"kc-sec kc-tracks","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-tracks" id="tracks"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-shead kc-shead--c","layout":{"type":"default"}} -->
<div class="wp-block-group kc-shead kc-shead--c"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2 has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'tr_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-sub"} -->
<p class="kc-sub"><?php echo esc_html( kasetsu_cohort_t( 'tr_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-pair","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pair"><!-- wp:group {"className":"kc-pair__cell","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pair__cell"><!-- wp:group {"className":"kc-ico kc-ico--cal","layout":{"type":"default"}} -->
<div class="wp-block-group kc-ico kc-ico--cal"></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-pair__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pair__txt"><!-- wp:paragraph {"className":"kc-pair__l"} -->
<p class="kc-pair__l"><?php echo esc_html( kasetsu_cohort_t( 'f1_l' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-pair__s"} -->
<p class="kc-pair__s"><?php echo esc_html( kasetsu_cohort_t( 'f1_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-pair__cell","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pair__cell"><!-- wp:group {"className":"kc-ico kc-ico--clock","layout":{"type":"default"}} -->
<div class="wp-block-group kc-ico kc-ico--clock"></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-pair__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pair__txt"><!-- wp:paragraph {"className":"kc-pair__l"} -->
<p class="kc-pair__l"><?php echo esc_html( kasetsu_cohort_t( 'f2_l' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-pair__s"} -->
<p class="kc-pair__s"><?php echo esc_html( kasetsu_cohort_t( 'f2_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group kc-cards sp-stagger"><!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"1.96/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"kc-card__img"} -->
<figure class="wp-block-image size-full kc-card__img"><img src="<?php echo kasetsu_cohort_img( 'track-question.webp' ); ?>" alt="<?php echo kasetsu_cohort_a( 'alt_p02' ); ?>" style="aspect-ratio:1.96/1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kc-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card__body"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'c1_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kc-card__t"} -->
<h3 class="wp-block-heading kc-card__t"><?php echo esc_html( kasetsu_cohort_t( 'c1_t' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-card__p"} -->
<p class="kc-card__p"><?php echo esc_html( kasetsu_cohort_t( 'c1_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/tracks/"><?php echo esc_html( kasetsu_cohort_t( 'learn_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"1.96/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"kc-card__img"} -->
<figure class="wp-block-image size-full kc-card__img"><img src="<?php echo kasetsu_cohort_img( 'track-power.webp' ); ?>" alt="<?php echo kasetsu_cohort_a( 'alt_p03' ); ?>" style="aspect-ratio:1.96/1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kc-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card__body"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'c2_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kc-card__t"} -->
<h3 class="wp-block-heading kc-card__t"><?php echo esc_html( kasetsu_cohort_t( 'c2_t' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-card__p"} -->
<p class="kc-card__p"><?php echo esc_html( kasetsu_cohort_t( 'c2_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/tracks/"><?php echo esc_html( kasetsu_cohort_t( 'learn_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"1.96/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"kc-card__img"} -->
<figure class="wp-block-image size-full kc-card__img"><img src="<?php echo kasetsu_cohort_img( 'track-reading.webp' ); ?>" alt="<?php echo kasetsu_cohort_a( 'alt_p04' ); ?>" style="aspect-ratio:1.96/1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kc-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card__body"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'c3_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kc-card__t"} -->
<h3 class="wp-block-heading kc-card__t"><?php echo esc_html( kasetsu_cohort_t( 'c3_t' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-card__p"} -->
<p class="kc-card__p"><?php echo esc_html( kasetsu_cohort_t( 'c3_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/tracks/"><?php echo esc_html( kasetsu_cohort_t( 'learn_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"1.96/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"kc-card__img"} -->
<figure class="wp-block-image size-full kc-card__img"><img src="<?php echo kasetsu_cohort_img( 'track-readout.webp' ); ?>" alt="<?php echo kasetsu_cohort_a( 'alt_p05' ); ?>" style="aspect-ratio:1.96/1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kc-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card__body"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'c4_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kc-card__t"} -->
<h3 class="wp-block-heading kc-card__t"><?php echo esc_html( kasetsu_cohort_t( 'c4_t' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-card__p"} -->
<p class="kc-card__p"><?php echo esc_html( kasetsu_cohort_t( 'c4_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/tracks/"><?php echo esc_html( kasetsu_cohort_t( 'learn_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"kc-more kc-more--c"} -->
<p class="kc-more kc-more--c"><a href="/formats/"><?php echo esc_html( kasetsu_cohort_t( 'tr_compare' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
