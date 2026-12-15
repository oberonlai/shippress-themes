<?php
/**
 * Title: Page: Fees
 * Slug: genko-coach/page-fees
 * Categories: genko-coach
 * Keywords: fees
 * Viewport Width: 1440
 * Description: The full six-row fee table at full width (stacked on a phone), payment and cancellation, and what is not included.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"gk-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-phead"><!-- wp:group {"className":"gk-phead__band","layout":{"type":"default"}} -->
<div class="wp-block-group gk-phead__band"><!-- wp:group {"className":"gk-phead__txt","layout":{"type":"default"}} -->
<div class="wp-block-group gk-phead__txt"><!-- wp:paragraph {"className":"gk-eyebrow"} -->
<p class="gk-eyebrow"><?php echo esc_html( genko_coach_t( 'eyebrow_page' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"gk-h1 gk-h1--page"} -->
<h1 class="wp-block-heading gk-h1 gk-h1--page"><?php echo esc_html( genko_coach_t( 'p_fees_h1' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-lead"} -->
<p class="gk-lead"><?php echo esc_html( genko_coach_t( 'p_fees_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-sheet gk-sheet--p","layout":{"type":"default"}} -->
<div class="wp-block-group gk-sheet gk-sheet--p"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-window"} -->
<figure class="wp-block-image size-full gk-window"><img src="<?php echo genko_coach_img( 'fees-proof.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p15' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"gk-vert gk-vert--l"} -->
<p class="gk-vert gk-vert--l"><?php echo esc_html( genko_coach_t( 'pair_fees_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-vert gk-vert--r gk-ring"} -->
<p class="gk-vert gk-vert--r gk-ring"><?php echo esc_html( genko_coach_t( 'pair_fees_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gk-pairline gk-ring"} -->
<p class="gk-pairline gk-ring"><?php echo esc_html( genko_coach_t( 'pair_fees_line' ) ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","anchor":"fees","className":"gk-sec gk-fees gk-fees--page","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull gk-sec gk-fees gk-fees--page"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'lbl_fees' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"gk-h2"} -->
<h2 class="wp-block-heading gk-h2"><?php echo esc_html( genko_coach_t( 'p_fees_1_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":true,"className":"gk-feetable"} -->
<figure class="wp-block-table gk-feetable"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( genko_coach_t( 'fee_th1' ) ); ?></th><th><?php echo esc_html( genko_coach_t( 'fee_th2' ) ); ?></th><th><?php echo esc_html( genko_coach_t( 'fee_th3' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( genko_coach_t( 'fee1_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee1_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'fee2_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee2_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'fee3_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee3_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'fee4_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee4_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'fee5_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee5_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee5_p' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'fee6_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee6_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee6_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:group {"className":"gk-feenote","layout":{"type":"default"}} -->
<div class="wp-block-group gk-feenote"><!-- wp:paragraph {"className":"gk-small"} -->
<p class="gk-small"><?php echo esc_html( genko_coach_t( 'p_fees_1_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-textlink"} -->
<p class="gk-textlink"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'cta_arrow' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"gk-sec gk-rows gk-rows--mist","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-sec gk-rows gk-rows--mist"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap"><!-- wp:group {"className":"gk-prow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"gk-h2 gk-prow__h"} -->
<h2 class="wp-block-heading gk-h2 gk-prow__h"><?php echo esc_html( genko_coach_t( 'p_fees_2_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gk-prow__b","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow__b"><!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_fees_2_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_fees_2_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-prow","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow"><!-- wp:heading {"level":2,"className":"gk-h2 gk-prow__h"} -->
<h2 class="wp-block-heading gk-h2 gk-prow__h"><?php echo esc_html( genko_coach_t( 'p_fees_3_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gk-prow__b","layout":{"type":"default"}} -->
<div class="wp-block-group gk-prow__b"><!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_fees_3_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'p_fees_3_b2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-figure"} -->
<figure class="wp-block-image size-full gk-figure"><img src="<?php echo genko_coach_img( 'card-edit.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --></div>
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
