<?php
/**
 * Title: Header: 6px vermilion bar, split nav and centred wordmark
 * Slug: hyoban-partners/header-main
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: White header under a 6px vermilion bar: three links, the wordmark, two links and a small Book button. One menu.
 */
?>
<!-- wp:group {"align":"full","className":"hp-head","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hp-head"><!-- wp:group {"className":"hp-head__in","layout":{"type":"default"}} -->
<div class="wp-block-group hp-head__in"><!-- wp:paragraph {"className":"hp-head__mark"} -->
<p class="hp-head__mark"><a href="/"><?php echo esc_html( hyoban_partners_t( 'wm' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:navigation {"overlayMenu":"mobile","hasIcon":true,"className":"hp-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:paragraph {"className":"hp-btn hp-btn--line hp-head__book"} -->
<p class="hp-btn hp-btn--line hp-head__book"><a href="/#calendar"><?php echo esc_html( hyoban_partners_t( 'nav_book' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
