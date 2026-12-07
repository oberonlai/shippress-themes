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
<!-- wp:group {"className":"np-hdr-r","layout":{"type":"default"}} -->
<div class="wp-block-group np-hdr-r">
<!-- wp:html -->
<details class="np-lang"><summary aria-label="<?php echo nedan_partners_a( 'lang_label' ); ?>"><?php $np_codes = array( 'en' => 'EN', 'zh-TW' => '&#20013;', 'ja' => '&#26085;', 'fr' => 'FR', 'de' => 'DE' ); echo $np_codes[ nedan_partners_lang() ] ?? 'EN'; ?></summary><ul><li><a href="<?php echo esc_url( nedan_partners_lang_url( 'en' ) ); ?>" hreflang="en" lang="en"<?php echo 'en' === nedan_partners_lang() ? ' aria-current="true"' : ''; ?>>EN</a></li><li><a href="<?php echo esc_url( nedan_partners_lang_url( 'zh-TW' ) ); ?>" hreflang="zh-TW" lang="zh-TW"<?php echo 'zh-TW' === nedan_partners_lang() ? ' aria-current="true"' : ''; ?>>&#20013;&#25991;</a></li><li><a href="<?php echo esc_url( nedan_partners_lang_url( 'ja' ) ); ?>" hreflang="ja" lang="ja"<?php echo 'ja' === nedan_partners_lang() ? ' aria-current="true"' : ''; ?>>&#26085;&#26412;&#35486;</a></li><li><a href="<?php echo esc_url( nedan_partners_lang_url( 'fr' ) ); ?>" hreflang="fr" lang="fr"<?php echo 'fr' === nedan_partners_lang() ? ' aria-current="true"' : ''; ?>>Fran&ccedil;ais</a></li><li><a href="<?php echo esc_url( nedan_partners_lang_url( 'de' ) ); ?>" hreflang="de" lang="de"<?php echo 'de' === nedan_partners_lang() ? ' aria-current="true"' : ''; ?>>Deutsch</a></li></ul></details>
<!-- /wp:html -->
<!-- wp:buttons {"className":"np-btns"} -->
<div class="wp-block-buttons np-btns"><!-- wp:button {"className":"np-pill np-pill--hdr"} -->
<div class="wp-block-button np-pill np-pill--hdr"><a class="wp-block-button__link wp-element-button" href="<?php echo nedan_partners_url( '/diagnostic/' ); ?>"><?php echo esc_html( nedan_partners_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
