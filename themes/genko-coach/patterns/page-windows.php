<?php
/**
 * Title: Page: Windows
 * Slug: genko-coach/page-windows
 * Categories: genko-coach
 * Keywords: windows
 * Viewport Width: 1440
 * Description: Coaching windows: the page sheet, tab row, four square cards with ochre label bars and a three-row window calendar.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"gk-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-phead"><!-- wp:group {"className":"gk-phead__band","layout":{"type":"default"}} -->
<div class="wp-block-group gk-phead__band"><!-- wp:group {"className":"gk-phead__txt","layout":{"type":"default"}} -->
<div class="wp-block-group gk-phead__txt"><!-- wp:paragraph {"className":"gk-eyebrow"} -->
<p class="gk-eyebrow"><?php echo esc_html( genko_coach_t( 'eyebrow_page' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"gk-h1 gk-h1--page"} -->
<h1 class="wp-block-heading gk-h1 gk-h1--page"><?php echo esc_html( genko_coach_t( 'p_windows_h1' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-lead"} -->
<p class="gk-lead"><?php echo esc_html( genko_coach_t( 'p_windows_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-sheet gk-sheet--p","layout":{"type":"default"}} -->
<div class="wp-block-group gk-sheet gk-sheet--p"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-window"} -->
<figure class="wp-block-image size-full gk-window"><img src="<?php echo genko_coach_img( 'card-read.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"gk-vert gk-vert--l"} -->
<p class="gk-vert gk-vert--l"><?php echo esc_html( genko_coach_t( 'pair_windows_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-vert gk-vert--r gk-ring"} -->
<p class="gk-vert gk-vert--r gk-ring"><?php echo esc_html( genko_coach_t( 'pair_windows_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gk-pairline gk-ring"} -->
<p class="gk-pairline gk-ring"><?php echo esc_html( genko_coach_t( 'pair_windows_line' ) ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"gk-sec gk-windows-p","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-sec gk-windows-p"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap"><!-- wp:group {"tagName":"nav","className":"gk-tabs","layout":{"type":"default"}} -->
<nav class="wp-block-group gk-tabs" aria-label="<?php echo genko_coach_a( 'tabs_aria' ); ?>"><!-- wp:paragraph {"className":"gk-tab is-active"} -->
<p class="gk-tab is-active"><a href="<?php echo genko_coach_url( '/windows/' ); ?>" aria-current="true"><?php echo esc_html( genko_coach_t( 'tab_windows' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/method/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_method' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/notes/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_notes' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_book' ) ); ?></a></p>
<!-- /wp:paragraph --></nav>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-grid2 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group gk-grid2 sp-stagger"><!-- wp:group {"className":"sp-reveal sp-reveal--up gk-cardwrap","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up gk-cardwrap"><!-- wp:group {"className":"gk-card","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'fee2_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-card__t"} -->
<h3 class="wp-block-heading gk-card__t"><?php echo esc_html( genko_coach_t( 'p_windows_1_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-card__price"} -->
<p class="gk-card__price"><?php echo esc_html( genko_coach_t( 'fee2_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'p_windows_1_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'p_windows_1_b2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-textlink"} -->
<p class="gk-textlink"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'cta_arrow' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sp-reveal sp-reveal--up gk-cardwrap","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up gk-cardwrap"><!-- wp:group {"className":"gk-card","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'fee3_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-card__t"} -->
<h3 class="wp-block-heading gk-card__t"><?php echo esc_html( genko_coach_t( 'p_windows_2_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-card__price"} -->
<p class="gk-card__price"><?php echo esc_html( genko_coach_t( 'fee3_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'p_windows_2_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'p_windows_2_b2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-textlink"} -->
<p class="gk-textlink"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'cta_arrow' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sp-reveal sp-reveal--up gk-cardwrap","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up gk-cardwrap"><!-- wp:group {"className":"gk-card","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'fee4_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-card__t"} -->
<h3 class="wp-block-heading gk-card__t"><?php echo esc_html( genko_coach_t( 'p_windows_3_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-card__price"} -->
<p class="gk-card__price"><?php echo esc_html( genko_coach_t( 'fee4_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'p_windows_3_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'p_windows_3_b2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-textlink"} -->
<p class="gk-textlink"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'cta_arrow' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sp-reveal sp-reveal--up gk-cardwrap","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up gk-cardwrap"><!-- wp:group {"className":"gk-card","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'fee5_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-card__t"} -->
<h3 class="wp-block-heading gk-card__t"><?php echo esc_html( genko_coach_t( 'p_windows_4_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-card__price"} -->
<p class="gk-card__price"><?php echo esc_html( genko_coach_t( 'fee5_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'p_windows_4_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'p_windows_4_b2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-textlink"} -->
<p class="gk-textlink"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'cta_arrow' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","anchor":"calendar","className":"gk-sec gk-cal","layout":{"type":"default"}} -->
<section id="calendar" class="wp-block-group alignfull gk-sec gk-cal"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap"><!-- wp:group {"className":"gk-prow","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow"><!-- wp:heading {"level":2,"className":"gk-h2 gk-prow__h"} -->
<h2 class="wp-block-heading gk-h2 gk-prow__h"><?php echo esc_html( genko_coach_t( 'p_windows_5_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gk-prow__b","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow__b"><!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_windows_5_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_windows_5_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":true,"className":"gk-feetable gk-caltable"} -->
<figure class="wp-block-table gk-feetable gk-caltable"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( genko_coach_t( 'win_th1' ) ); ?></th><th><?php echo esc_html( genko_coach_t( 'win_th2' ) ); ?></th><th><?php echo esc_html( genko_coach_t( 'win_th3' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( genko_coach_t( 'win1_n' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'win1_d' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'win_seats' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'win2_n' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'win2_d' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'win_seats' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'win3_n' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'win3_d' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'win_seats' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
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
