<?php
/**
 * Title: Home: full-bleed photo hero with the eight-week timeline foot
 * Slug: kasetsu-cohort/front-hero
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed documentary photograph (slow parallax), cohort chip, two-line headline and twin buttons overlay-left, caption bottom right and a drawn W1-W8 timeline along the foot.
 */
?>
<!-- wp:cover {"url":"<?php echo kasetsu_cohort_img( 'hero-wall.webp' ); ?>","dimRatio":100,"overlayColor":"navy","isUserOverlayColor":true,"minHeight":640,"minHeightUnit":"px","align":"full","className":"kc-hero sp-parallax","alt":"<?php echo kasetsu_cohort_a( 'alt_p01' ); ?>"} -->
<div class="wp-block-cover alignfull kc-hero sp-parallax" style="min-height:640px" id="top"><img class="wp-block-cover__image-background" alt="<?php echo kasetsu_cohort_a( 'alt_p01' ); ?>" src="<?php echo kasetsu_cohort_img( 'hero-wall.webp' ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-navy-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"kc-in kc-hero__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-hero__in"><!-- wp:group {"className":"kc-hero__main","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__main"><!-- wp:group {"className":"kc-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__text"><!-- wp:paragraph {"className":"kc-chip kc-chip--cream"} -->
<p class="kc-chip kc-chip--cream"><?php echo esc_html( kasetsu_cohort_t( 'hero_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"fontSize":"display-xl","className":"kc-h1"} -->
<h1 class="wp-block-heading kc-h1 has-display-xl-font-size"><?php echo kasetsu_cohort_lines( 'hero_h1' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-lead"} -->
<p class="kc-lead"><?php echo esc_html( kasetsu_cohort_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"kc-btns"} -->
<div class="wp-block-buttons kc-btns"><!-- wp:button {"className":"kc-btn"} -->
<div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="/enrol/"><?php echo esc_html( kasetsu_cohort_t( 'cta_enrol' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"kc-btn kc-btn--ghost"} -->
<div class="wp-block-button kc-btn kc-btn--ghost"><a class="wp-block-button__link wp-element-button" href="#arc"><?php echo esc_html( kasetsu_cohort_t( 'hero_see' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"kc-hero__cap"} -->
<p class="kc-hero__cap"><?php echo esc_html( kasetsu_cohort_t( 'hero_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-hero__foot","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__foot"><!-- wp:list {"ordered":true,"className":"kc-timeline"} -->
<ol class="wp-block-list kc-timeline"><!-- wp:list-item -->
<li><strong>W1</strong><br><em><?php echo esc_html( kasetsu_cohort_t( 'tl_1' ) ); ?></em></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>W2</strong><br><em><?php echo esc_html( kasetsu_cohort_t( 'tl_2' ) ); ?></em></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>W3</strong><br><em><?php echo esc_html( kasetsu_cohort_t( 'tl_3' ) ); ?></em></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>W4</strong><br><em><?php echo esc_html( kasetsu_cohort_t( 'tl_4' ) ); ?></em></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>W5</strong><br><em><?php echo esc_html( kasetsu_cohort_t( 'tl_5' ) ); ?></em></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>W6</strong><br><em><?php echo esc_html( kasetsu_cohort_t( 'tl_6' ) ); ?></em></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>W7</strong><br><em><?php echo esc_html( kasetsu_cohort_t( 'tl_7' ) ); ?></em></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>W8</strong><br><em><?php echo esc_html( kasetsu_cohort_t( 'tl_8' ) ); ?></em></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->
<!-- wp:paragraph {"className":"kc-chip kc-hero__hours"} -->
<p class="kc-chip kc-hero__hours"><?php echo esc_html( kasetsu_cohort_t( 'hero_hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
