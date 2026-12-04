<?php
/**
 * Title: Header: deep band with rule-separated menu
 * Slug: koeage-academy/header-main
 * Categories: koeage-academy
 * Keywords: header
 * Viewport Width: 1440
 * Inserter: no
 * Description: Deep celadon header: wordmark left, the one menu with 1 px vertical rules, and a white Join a cohort button.
 */
?>
<!-- wp:group {"className":"ka-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ka-header"><!-- wp:group {"className":"ka-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-header__in"><!-- wp:html -->
<a class="ka-brand" href="<?php echo koeage_academy_url( '/' ); ?>" aria-label="<?php echo koeage_academy_a( 'home_label' ); ?>">Koeage Academy</a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","icon":"menu","overlayBackgroundColor":"deep","overlayTextColor":"white","className":"ka-nav","ariaLabel":"<?php echo koeage_academy_a( 'menu_label' ); ?>","layout":{"type":"flex","orientation":"horizontal"}} --><!-- wp:navigation-link {"label":"<?php echo koeage_academy_a( 'nav_program' ); ?>","url":"<?php echo esc_url( home_url( '/program/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo koeage_academy_a( 'nav_method' ); ?>","url":"<?php echo esc_url( home_url( '/method/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo koeage_academy_a( 'nav_fees' ); ?>","url":"<?php echo esc_url( home_url( '/fees/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo koeage_academy_a( 'nav_coaches' ); ?>","url":"<?php echo esc_url( home_url( '/coaches/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo koeage_academy_a( 'nav_talks' ); ?>","url":"<?php echo esc_url( home_url( '/talks/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo koeage_academy_a( 'nav_studio' ); ?>","url":"<?php echo esc_url( home_url( '/studio/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo koeage_academy_a( 'nav_journal' ); ?>","url":"<?php echo esc_url( home_url( '/journal/' ) ); ?>","kind":"custom","isTopLevelLink":true,"className":"ka-nav__journal"} /--><!-- /wp:navigation --><!-- wp:html -->
<a class="ka-join" href="<?php echo koeage_academy_url( '/apply/' ); ?>"><?php echo esc_html( koeage_academy_t( 'nav_join' ) ); ?></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
