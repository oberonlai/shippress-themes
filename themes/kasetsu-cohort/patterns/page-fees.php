<?php
/**
 * Title: Page: Fees
 * Slug: kasetsu-cohort/page-fees
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Head with photo window, twin pair, the six-fee table, four photo-top inclusion cards and invoice terms.
 */
?>
<!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'fees_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"fontSize":"display-l","className":"kc-h1d"} -->
<h1 class="wp-block-heading kc-h1d has-display-l-font-size"><?php echo esc_html( kasetsu_cohort_t( 'fees_h1' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-lead kc-lead--dark"} -->
<p class="kc-lead kc-lead--dark"><?php echo esc_html( kasetsu_cohort_t( 'fees_lead' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-in kc-in--win","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-in--win"><!-- wp:group {"className":"kc-hwin","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hwin"><!-- wp:image {"aspectRatio":"2.2/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"kc-hwin__img"} -->
<figure class="wp-block-image size-full kc-hwin__img"><img src="<?php echo kasetsu_cohort_img( 'fees-desk.webp' ); ?>" alt="<?php echo kasetsu_cohort_a( 'alt_p17' ); ?>" style="aspect-ratio:2.2/1;object-fit:cover"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-pairsec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-pairsec"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-pair","layout":{"type":"default"}} -->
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
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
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
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-fees-sec kc-fees-sec--p","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-fees-sec kc-fees-sec--p"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2 has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'fees_table_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-sub"} -->
<p class="kc-sub"><?php echo esc_html( kasetsu_cohort_t( 'fee_sub' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:table {"className":"kc-fees"} -->
<figure class="wp-block-table kc-fees"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( kasetsu_cohort_t( 'fee_th1' ) ); ?></th><th><?php echo esc_html( kasetsu_cohort_t( 'fee_th2' ) ); ?></th><th><?php echo esc_html( kasetsu_cohort_t( 'fee_th3' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee1_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee1_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee2_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee2_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee3_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee3_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee4_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee4_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee5_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee5_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee5_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee6_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee6_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee6_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-sec--tint kc-tracks","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-sec--tint kc-tracks"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2 has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'fees_inc_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-cards kc-cards--4 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group kc-cards kc-cards--4 sp-stagger"><!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"1.96/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"kc-card__img"} -->
<figure class="wp-block-image size-full kc-card__img"><img src="<?php echo kasetsu_cohort_img( 'track-question.webp' ); ?>" alt="<?php echo kasetsu_cohort_a( 'alt_p02' ); ?>" style="aspect-ratio:1.96/1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kc-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card__body"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'fees_i0_c' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kc-card__t"} -->
<h3 class="wp-block-heading kc-card__t"><?php echo esc_html( kasetsu_cohort_t( 'fees_i0_t' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-card__p"} -->
<p class="kc-card__p"><?php echo esc_html( kasetsu_cohort_t( 'fees_i0_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/the-arc/"><?php echo esc_html( kasetsu_cohort_t( 'learn_more' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"1.96/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"kc-card__img"} -->
<figure class="wp-block-image size-full kc-card__img"><img src="<?php echo kasetsu_cohort_img( 'track-power.webp' ); ?>" alt="<?php echo kasetsu_cohort_a( 'alt_p03' ); ?>" style="aspect-ratio:1.96/1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kc-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card__body"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'fees_i1_c' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kc-card__t"} -->
<h3 class="wp-block-heading kc-card__t"><?php echo esc_html( kasetsu_cohort_t( 'fees_i1_t' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-card__p"} -->
<p class="kc-card__p"><?php echo esc_html( kasetsu_cohort_t( 'fees_i1_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/the-arc/"><?php echo esc_html( kasetsu_cohort_t( 'learn_more' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"1.96/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"kc-card__img"} -->
<figure class="wp-block-image size-full kc-card__img"><img src="<?php echo kasetsu_cohort_img( 'track-reading.webp' ); ?>" alt="<?php echo kasetsu_cohort_a( 'alt_p04' ); ?>" style="aspect-ratio:1.96/1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kc-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card__body"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'fees_i2_c' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kc-card__t"} -->
<h3 class="wp-block-heading kc-card__t"><?php echo esc_html( kasetsu_cohort_t( 'fees_i2_t' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-card__p"} -->
<p class="kc-card__p"><?php echo esc_html( kasetsu_cohort_t( 'fees_i2_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/the-arc/"><?php echo esc_html( kasetsu_cohort_t( 'learn_more' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"1.96/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"kc-card__img"} -->
<figure class="wp-block-image size-full kc-card__img"><img src="<?php echo kasetsu_cohort_img( 'track-readout.webp' ); ?>" alt="<?php echo kasetsu_cohort_a( 'alt_p05' ); ?>" style="aspect-ratio:1.96/1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kc-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card__body"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'fees_i3_c' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kc-card__t"} -->
<h3 class="wp-block-heading kc-card__t"><?php echo esc_html( kasetsu_cohort_t( 'fees_i3_t' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-card__p"} -->
<p class="kc-card__p"><?php echo esc_html( kasetsu_cohort_t( 'fees_i3_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/the-arc/"><?php echo esc_html( kasetsu_cohort_t( 'learn_more' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-pg","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-pg"><!-- wp:group {"className":"kc-in kc-pg__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pg__in"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2 kc-pg__h"} -->
<h2 class="wp-block-heading kc-h2 kc-pg__h has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'fees_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-pg__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pg__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'fees_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'fees_s1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-pg kc-sec--tint","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-pg kc-sec--tint"><!-- wp:group {"className":"kc-in kc-pg__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pg__in"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2 kc-pg__h"} -->
<h2 class="wp-block-heading kc-h2 kc-pg__h has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'fees_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-pg__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pg__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'fees_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'fees_s2_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"kasetsu-cohort/page-cta"} /-->
