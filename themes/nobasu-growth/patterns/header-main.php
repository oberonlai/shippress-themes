<?php
/**
 * Title: Header: wordmark, page menu and brief pill
 * Slug: nobasu-growth/header-main
 * Categories: nobasu-growth
 * Keywords: landing, audit
 * Viewport Width: 1440
 * Inserter: no
 * Description: White 96px header: bracket mark and wordmark at the left, the one centred page menu, and the Send a store brief pill at the right.
 */
?>
<!-- wp:group {"className":"nb-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull nb-header"><!-- wp:html -->
<a class="nb-brand" href="<?php echo nobasu_growth_url( '/' ); ?>" aria-label="<?php echo nobasu_growth_a( 'home_label' ); ?>"><svg class="nb-mark" viewBox="0 0 20 20" width="20" height="20" fill="none" stroke="#0B8F62" stroke-width="3" aria-hidden="true" focusable="false"><path d="M1.5 10.5V1.5h9M18.5 9.5v9h-9"/></svg><span class="nb-brand__t"><?php echo esc_html( nobasu_growth_t( 'wm' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"night","overlayTextColor":"base","icon":"menu","className":"nb-nav","ariaLabel":"<?php echo esc_attr( nobasu_growth_t( 'menu_label' ) ); ?>","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} --><!-- wp:navigation-link {"label":"<?php echo esc_attr( nobasu_growth_t( 'nav_audit_page' ) ); ?>","url":"<?php echo esc_url( home_url( '/audit/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( nobasu_growth_t( 'nav_briefs' ) ); ?>","url":"<?php echo esc_url( home_url( '/briefs/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( nobasu_growth_t( 'nav_fees' ) ); ?>","url":"<?php echo esc_url( home_url( '/fees/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( nobasu_growth_t( 'nav_about' ) ); ?>","url":"<?php echo esc_url( home_url( '/about/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( nobasu_growth_t( 'nav_news' ) ); ?>","url":"<?php echo esc_url( home_url( '/news/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- /wp:navigation --><!-- wp:buttons {"className":"nb-hdr-cta"} -->
<div class="wp-block-buttons nb-hdr-cta"><!-- wp:button {"className":"nb-pill nb-pill--sm"} -->
<div class="wp-block-button nb-pill nb-pill--sm"><a class="wp-block-button__link wp-element-button" href="<?php echo nobasu_growth_url( '/contact/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->