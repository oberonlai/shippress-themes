<?php
/**
 * Title: Header: split nav, wordmark and ink pill
 * Slug: nedan-partners/header-main
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Inserter: no
 * Description: Transparent header on the glow ground: wordmark left, six links centred, an ink Book a diagnostic pill right.
 */
?>
<!-- wp:group {"className":"np-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull np-header">
<!-- wp:html -->
<a class="np-brand" href="<?php echo nedan_partners_url( '/' ); ?>" aria-label="<?php echo nedan_partners_a( 'home_label' ); ?>"><span class="np-brand__t"><?php echo esc_html( nedan_partners_t( 'wm' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"ground","overlayTextColor":"text","icon":"menu","className":"np-nav","ariaLabel":"<?php echo esc_attr( nedan_partners_t( 'menu_label' ) ); ?>","layout":{"type":"flex","orientation":"horizontal"}} --><!-- wp:navigation-link {"label":"<?php echo esc_attr( nedan_partners_t( 'nav_about' ) ); ?>","url":"<?php echo nedan_partners_url( '/about/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( nedan_partners_t( 'nav_method' ) ); ?>","url":"<?php echo nedan_partners_url( '/method/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( nedan_partners_t( 'nav_fees' ) ); ?>","url":"<?php echo nedan_partners_url( '/fees/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( nedan_partners_t( 'nav_cases' ) ); ?>","url":"<?php echo nedan_partners_url( '/cases/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( nedan_partners_t( 'nav_notes' ) ); ?>","url":"<?php echo nedan_partners_url( '/notes/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( nedan_partners_t( 'nav_contact' ) ); ?>","url":"<?php echo nedan_partners_url( '/contact/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- /wp:navigation -->
<!-- wp:buttons {"className":"np-btns"} -->
<div class="wp-block-buttons np-btns"><!-- wp:button {"className":"np-pill np-pill--hdr"} -->
<div class="wp-block-button np-pill np-pill--hdr"><a class="wp-block-button__link wp-element-button" href="<?php echo nedan_partners_url( '/diagnostic/' ); ?>"><?php echo esc_html( nedan_partners_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
