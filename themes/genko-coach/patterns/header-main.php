<?php
/**
 * Title: Header: rule, wordmark, navigation and the draft-call button
 * Slug: genko-coach/header-main
 * Categories: genko-coach
 * Keywords: header, book coach, navigation
 * Viewport Width: 1440
 * Inserter: no
 * Description: The 4 px ochre rule, a 72 px white bar with the tagline above the wordmark, the top navigation and the Book a draft call button.
 */
?>
<!-- wp:group {"className":"gk-rule","layout":{"type":"default"}} -->
<div class="wp-block-group gk-rule"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-header__bar","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group gk-header__bar"><!-- wp:group {"className":"gk-brand","layout":{"type":"default"}} -->
<div class="wp-block-group gk-brand"><!-- wp:paragraph {"className":"gk-tagline"} -->
<p class="gk-tagline"><?php echo esc_html( genko_coach_t( 'tagline' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"className":"gk-wordmark"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-header__right","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group gk-header__right"><!-- wp:navigation {"overlayMenu":"mobile","className":"gk-nav","layout":{"type":"flex","orientation":"horizontal"}} /-->

<!-- wp:buttons {"className":"gk-btns gk-btns--head"} -->
<div class="wp-block-buttons gk-btns gk-btns--head"><!-- wp:button {"className":"gk-btn gk-btn--ink"} -->
<div class="wp-block-button gk-btn gk-btn--ink"><a class="wp-block-button__link wp-element-button" href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
