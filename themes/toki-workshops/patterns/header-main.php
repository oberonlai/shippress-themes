<?php
/**
 * Title: Header: overlay on night
 * Slug: toki-workshops/header-main
 * Categories: toki-workshops
 * Keywords: header
 * Viewport Width: 1440
 * Inserter: no
 * Description: Transparent overlay header over the night frame: wordmark, the one anchor menu and the Take a place button.
 */
?>
<!-- wp:group {"className":"tk-header","layout":{"type":"default"}} -->
<div class="wp-block-group tk-header"><!-- wp:html -->
<a class="tk-brand" href="<?php echo toki_workshops_url( '/' ); ?>" aria-label="<?php echo toki_workshops_a( 'home_label' ); ?>"><?php echo esc_html( toki_workshops_t( 'wm' ) ); ?></a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"night","overlayTextColor":"cream","icon":"menu","className":"tk-nav","ariaLabel":"<?php echo toki_workshops_a( 'menu_label' ); ?>","layout":{"type":"flex","orientation":"horizontal"}} --><!-- wp:navigation-link {"label":"<?php echo esc_attr( toki_workshops_t( 'nav_day' ) ); ?>","url":"<?php echo esc_url( home_url( '/#day' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( toki_workshops_t( 'nav_series' ) ); ?>","url":"<?php echo esc_url( home_url( '/#series' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( toki_workshops_t( 'nav_who' ) ); ?>","url":"<?php echo esc_url( home_url( '/#who' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( toki_workshops_t( 'nav_dates' ) ); ?>","url":"<?php echo esc_url( home_url( '/#dates' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( toki_workshops_t( 'nav_fees' ) ); ?>","url":"<?php echo esc_url( home_url( '/#fees' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( toki_workshops_t( 'nav_people' ) ); ?>","url":"<?php echo esc_url( home_url( '/#people' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( toki_workshops_t( 'cta' ) ); ?>","url":"<?php echo esc_url( home_url( '/enrol/' ) ); ?>","kind":"custom","className":"tk-nav-cta","isTopLevelLink":true} /--><!-- /wp:navigation --><!-- wp:buttons {"className":"tk-hdr-cta"} -->
<div class="wp-block-buttons tk-hdr-cta"><!-- wp:button {"className":"tk-btn tk-btn--sm"} -->
<div class="wp-block-button tk-btn tk-btn--sm"><a class="wp-block-button__link wp-element-button" href="<?php echo toki_workshops_url( '/enrol/' ); ?>"><?php echo esc_html( toki_workshops_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
