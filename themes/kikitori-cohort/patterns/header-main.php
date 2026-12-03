<?php
/**
 * Title: Header: inset white card with two pills
 * Slug: kikitori-cohort/header-main
 * Categories: kikitori-cohort
 * Keywords: header
 * Viewport Width: 1440
 * Inserter: no
 * Description: Inset rounded white header card: wordmark, the one anchor menu, an outline Syllabus pill and the solid ink Join the cohort pill.
 */
?>
<!-- wp:group {"className":"kc-header","layout":{"type":"default"}} -->
<div class="wp-block-group kc-header"><!-- wp:html -->
<a class="kc-brand" href="<?php echo kikitori_cohort_url( '/' ); ?>" aria-label="<?php echo kikitori_cohort_a( 'home_label' ); ?>"><span class="kc-brand__dot" aria-hidden="true"></span><?php echo esc_html( kikitori_cohort_t( 'wm' ) ); ?></a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"base","overlayTextColor":"ink","icon":"menu","className":"kc-nav","ariaLabel":"<?php echo kikitori_cohort_a( 'menu_label' ); ?>","layout":{"type":"flex","orientation":"horizontal"}} --><!-- wp:navigation-link {"label":"<?php echo esc_attr( kikitori_cohort_t( 'nav_why' ) ); ?>","url":"<?php echo esc_url( home_url( '/#why' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( kikitori_cohort_t( 'nav_field' ) ); ?>","url":"<?php echo esc_url( home_url( '/#field' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( kikitori_cohort_t( 'nav_who' ) ); ?>","url":"<?php echo esc_url( home_url( '/#who' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( kikitori_cohort_t( 'nav_dates' ) ); ?>","url":"<?php echo esc_url( home_url( '/#dates' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( kikitori_cohort_t( 'nav_fees' ) ); ?>","url":"<?php echo esc_url( home_url( '/#fees' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( kikitori_cohort_t( 'nav_faq' ) ); ?>","url":"<?php echo esc_url( home_url( '/#faq' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- /wp:navigation --><!-- wp:buttons {"className":"kc-hdr-cta"} -->
<div class="wp-block-buttons kc-hdr-cta"><!-- wp:button {"className":"kc-pill kc-pill--outline kc-hide-s"} -->
<div class="wp-block-button kc-pill kc-pill--outline kc-hide-s"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#syllabus' ) ); ?>"><?php echo esc_html( kikitori_cohort_t( 'nav_syllabus' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"kc-pill"} -->
<div class="wp-block-button kc-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo kikitori_cohort_url( '/admissions/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
