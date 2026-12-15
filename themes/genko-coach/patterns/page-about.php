<?php
/**
 * Title: Page: About
 * Slug: genko-coach/page-about
 * Categories: genko-coach
 * Keywords: about
 * Viewport Width: 1440
 * Description: The studio page: a page sheet with a U-window, founding story and the studio room, a parallax photograph band with a white sheet, and hairline rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"gk-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-phead"><!-- wp:group {"className":"gk-phead__band","layout":{"type":"default"}} -->
<div class="wp-block-group gk-phead__band"><!-- wp:group {"className":"gk-phead__txt","layout":{"type":"default"}} -->
<div class="wp-block-group gk-phead__txt"><!-- wp:paragraph {"className":"gk-eyebrow"} -->
<p class="gk-eyebrow"><?php echo esc_html( genko_coach_t( 'eyebrow_page' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"gk-h1 gk-h1--page"} -->
<h1 class="wp-block-heading gk-h1 gk-h1--page"><?php echo esc_html( genko_coach_t( 'p_about_h1' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-lead"} -->
<p class="gk-lead"><?php echo esc_html( genko_coach_t( 'p_about_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-sheet gk-sheet--p","layout":{"type":"default"}} -->
<div class="wp-block-group gk-sheet gk-sheet--p"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-window"} -->
<figure class="wp-block-image size-full gk-window"><img src="<?php echo genko_coach_img( 'about-studio.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p13' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"gk-vert gk-vert--l"} -->
<p class="gk-vert gk-vert--l"><?php echo esc_html( genko_coach_t( 'pair_about_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-vert gk-vert--r gk-ring"} -->
<p class="gk-vert gk-vert--r gk-ring"><?php echo esc_html( genko_coach_t( 'pair_about_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gk-pairline gk-ring"} -->
<p class="gk-pairline gk-ring"><?php echo esc_html( genko_coach_t( 'pair_about_line' ) ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"gk-sec gk-rows","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-sec gk-rows"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap"><!-- wp:group {"className":"gk-prow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"gk-h2 gk-prow__h"} -->
<h2 class="wp-block-heading gk-h2 gk-prow__h"><?php echo esc_html( genko_coach_t( 'p_about_1_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gk-prow__b","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow__b"><!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_about_1_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_about_1_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-prow","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow"><!-- wp:heading {"level":2,"className":"gk-h2 gk-prow__h"} -->
<h2 class="wp-block-heading gk-h2 gk-prow__h"><?php echo esc_html( genko_coach_t( 'p_about_2_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gk-prow__b","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow__b"><!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_about_2_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_about_2_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo genko_coach_img( 'band-table.webp' ); ?>","dimRatio":0,"isDark":false,"align":"full","className":"gk-longtable sp-parallax"} -->
<div class="wp-block-cover alignfull is-light gk-longtable sp-parallax"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo genko_coach_a( 'alt_p08' ); ?>" src="<?php echo genko_coach_img( 'band-table.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"gk-sheet2","layout":{"type":"default"}} -->
<div class="wp-block-group gk-sheet2"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'about_h2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-principle"} -->
<p class="gk-principle"><?php echo esc_html( genko_coach_t( 'about_sheet' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-attrib"} -->
<p class="gk-attrib"><?php echo esc_html( genko_coach_t( 'table_by' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"tagName":"section","align":"full","className":"gk-sec gk-rows","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-sec gk-rows"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap"><!-- wp:group {"className":"gk-prow","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow"><!-- wp:heading {"level":2,"className":"gk-h2 gk-prow__h"} -->
<h2 class="wp-block-heading gk-h2 gk-prow__h"><?php echo esc_html( genko_coach_t( 'p_about_3_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gk-prow__b","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow__b"><!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_about_3_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_about_3_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-prow","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow"><!-- wp:heading {"level":2,"className":"gk-h2 gk-prow__h"} -->
<h2 class="wp-block-heading gk-h2 gk-prow__h"><?php echo esc_html( genko_coach_t( 'p_about_4_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gk-prow__b","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow__b"><!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_about_4_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_about_4_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gk-infowrap","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull gk-infowrap"><!-- wp:group {"className":"gk-info","layout":{"type":"default"}} -->
<div class="wp-block-group gk-info"><!-- wp:group {"className":"gk-info__cell","layout":{"type":"default"}} -->
<div class="wp-block-group gk-info__cell"><!-- wp:paragraph {"className":"gk-info__k"} -->
<p class="gk-info__k"><?php echo esc_html( genko_coach_t( 'info_k1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-info__v"} -->
<p class="gk-info__v"><?php echo esc_html( genko_coach_t( 'next_window' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-info__cell","layout":{"type":"default"}} -->
<div class="wp-block-group gk-info__cell"><!-- wp:paragraph {"className":"gk-info__k"} -->
<p class="gk-info__k"><?php echo esc_html( genko_coach_t( 'info_k2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-info__v"} -->
<p class="gk-info__v"><?php echo esc_html( genko_coach_t( 'info_v2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-info__cell","layout":{"type":"default"}} -->
<div class="wp-block-group gk-info__cell"><!-- wp:paragraph {"className":"gk-info__k"} -->
<p class="gk-info__k"><?php echo esc_html( genko_coach_t( 'info_k3' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-info__v"} -->
<p class="gk-info__v"><?php echo esc_html( genko_coach_t( 'info_v3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"gk-btns gk-info__btn"} -->
<div class="wp-block-buttons gk-btns gk-info__btn"><!-- wp:button {"className":"gk-btn gk-btn--white"} -->
<div class="wp-block-button gk-btn gk-btn--white"><a class="wp-block-button__link wp-element-button" href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'cta_arrow' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
