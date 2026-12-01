<?php
/**
 * Title: Header: two tiers, one menu
 * Slug: ashiba-college/header-main
 * Categories: ashiba-college
 * Keywords: scaffolding, training, working at height
 * Viewport Width: 1440
 * Inserter: no
 * Description: A white two-tier header: a slim utility line above the wordmark, the one menu and an olive Book a group pill.
 */
?>
<!-- wp:group {"className":"ac-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ac-header"><!-- wp:group {"className":"ac-util","layout":{"type":"default"}} -->
<div class="wp-block-group ac-util"><!-- wp:group {"className":"ac-in ac-util__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-util__in"><!-- wp:paragraph {"className":"ac-util__t"} -->
<p class="ac-util__t"><?php echo esc_html( ashiba_college_t( 'util_line' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-bar","layout":{"type":"default"}} -->
<div class="wp-block-group ac-bar"><!-- wp:group {"className":"ac-in ac-bar__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-bar__in"><!-- wp:html -->
<a class="ac-brand" href="<?php echo ashiba_college_url( '/' ); ?>" aria-label="<?php echo ashiba_college_a( 'home_label' ); ?>"><span class="ac-brand__mark" aria-hidden="true"></span><span class="ac-brand__name"><?php echo esc_html( ashiba_college_t( 'wm_name' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"ink","overlayTextColor":"base","className":"ac-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:buttons {"className":"ac-bar__btns"} -->
<div class="wp-block-buttons ac-bar__btns"><!-- wp:button {"className":"ac-btn ac-btn--olive"} -->
<div class="wp-block-button ac-btn ac-btn--olive"><a class="wp-block-button__link wp-element-button" href="<?php echo ashiba_college_url( '/group-bookings/' ); ?>"><?php echo esc_html( ashiba_college_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
