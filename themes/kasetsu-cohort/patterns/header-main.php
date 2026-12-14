<?php
/**
 * Title: Header: top bar with wordmark, one menu and two buttons
 * Slug: kasetsu-cohort/header-main
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: White 84px top bar: square-dot wordmark, one menu, cobalt Enrol button and a cobalt outline Fees and dates button; hairline shadow after scroll.
 */
?>
<!-- wp:group {"className":"kc-topbar","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kc-topbar"><!-- wp:group {"className":"kc-in kc-topbar__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-topbar__in"><!-- wp:paragraph {"className":"kc-wm"} -->
<p class="kc-wm"><a href="/"><?php echo esc_html( kasetsu_cohort_t( 'wm' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:navigation {"overlayMenu":"mobile","hasIcon":true,"className":"kc-nav","layout":{"type":"flex","orientation":"horizontal"}} /-->
<!-- wp:group {"className":"kc-topbar__cta","layout":{"type":"default"}} -->
<div class="wp-block-group kc-topbar__cta"><!-- wp:buttons {"className":"kc-btns"} -->
<div class="wp-block-buttons kc-btns"><!-- wp:button {"className":"kc-btn kc-btn--sm"} -->
<div class="wp-block-button kc-btn kc-btn--sm"><a class="wp-block-button__link wp-element-button" href="/enrol/"><?php echo esc_html( kasetsu_cohort_t( 'head_enrol' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"kc-btn kc-btn--sm kc-btn--line"} -->
<div class="wp-block-button kc-btn kc-btn--sm kc-btn--line"><a class="wp-block-button__link wp-element-button" href="/fees/"><?php echo esc_html( kasetsu_cohort_t( 'head_fees' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
