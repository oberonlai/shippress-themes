<?php
/**
 * Title: Header: white sticky top bar
 * Slug: keikan-planning/header-main
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Inserter: no
 * Description: White 72px bar: wordmark left, the one anchor menu, a request link right.
 */
?>
<!-- wp:group {"className":"kp-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kp-header"><!-- wp:group {"className":"kp-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-header__in"><!-- wp:html -->
<a class="kp-brand" href="<?php echo keikan_planning_url( '/' ); ?>" aria-label="<?php echo keikan_planning_a( 'home_label' ); ?>"><span class="kp-brand__name"><?php echo esc_html( keikan_planning_t( 'wm_name' ) ); ?></span><span class="kp-brand__sub"><?php echo esc_html( keikan_planning_t( 'wm_sub' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"base","overlayTextColor":"ink","className":"kp-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:paragraph {"className":"kp-reqlink"} -->
<p class="kp-reqlink"><a href="<?php echo keikan_planning_url( '/request/' ); ?>"><?php echo esc_html( keikan_planning_t( 'cta_request_short' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
