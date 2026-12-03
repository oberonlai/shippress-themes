<?php
/**
 * Title: Header: split anchor menu, wordmark and brief button
 * Slug: tsutaeru-bureau/header-main
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Inserter: no
 * Description: Sticky 100px stone header: three anchor links left, the centred wordmark, three anchor links right, language list and the red Send a brief button.
 */
?>
<!-- wp:group {"className":"tb-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-header">
<!-- wp:html -->
<a class="tb-brand" href="<?php echo tsutaeru_bureau_url( '/' ); ?>" aria-label="<?php echo tsutaeru_bureau_a( 'home_label' ); ?>"><svg class="tb-mark" viewBox="0 0 26 26" width="26" height="26" aria-hidden="true" focusable="false"><rect width="26" height="26" fill="#D21C22"/><rect x="6" y="11.5" width="14" height="3" fill="#FFFFFF"/></svg><span class="tb-brand__t"><?php echo esc_html( tsutaeru_bureau_t( 'wm' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"stone","overlayTextColor":"ink","icon":"menu","className":"tb-nav","ariaLabel":"<?php echo esc_attr( tsutaeru_bureau_t( 'menu_label' ) ); ?>","layout":{"type":"flex","orientation":"horizontal"}} --><!-- wp:navigation-link {"label":"<?php echo esc_attr( tsutaeru_bureau_t( 'nav_service' ) ); ?>","url":"<?php echo tsutaeru_bureau_url( '/#service' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( tsutaeru_bureau_t( 'nav_ninety' ) ); ?>","url":"<?php echo tsutaeru_bureau_url( '/#ninety' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( tsutaeru_bureau_t( 'nav_proof' ) ); ?>","url":"<?php echo tsutaeru_bureau_url( '/#proof' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( tsutaeru_bureau_t( 'nav_log' ) ); ?>","url":"<?php echo tsutaeru_bureau_url( '/#log' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( tsutaeru_bureau_t( 'nav_fees' ) ); ?>","url":"<?php echo tsutaeru_bureau_url( '/#fees' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( tsutaeru_bureau_t( 'nav_faq' ) ); ?>","url":"<?php echo tsutaeru_bureau_url( '/#faq' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- /wp:navigation --><!-- wp:group {"className":"tb-hdr-right","layout":{"type":"default"}} -->
<div class="wp-block-group tb-hdr-right">
<!-- wp:html -->
<p class="tb-langs" lang="en"><span class="screen-reader-text"><?php echo esc_html( tsutaeru_bureau_t( 'lang_label' ) ); ?>: </span><a href="?lang=en" hreflang="en"<?php echo 'en' === tsutaeru_bureau_lang() ? ' aria-current="true"' : ''; ?>>EN</a><a href="?lang=zh-TW" hreflang="zh-TW"<?php echo 'zh-TW' === tsutaeru_bureau_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{4E2D}" ); ?></a><a href="?lang=ja" hreflang="ja"<?php echo 'ja' === tsutaeru_bureau_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{65E5}" ); ?></a><a href="?lang=fr" hreflang="fr"<?php echo 'fr' === tsutaeru_bureau_lang() ? ' aria-current="true"' : ''; ?>>FR</a><a href="?lang=de" hreflang="de"<?php echo 'de' === tsutaeru_bureau_lang() ? ' aria-current="true"' : ''; ?>>DE</a></p>
<!-- /wp:html --><!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--red tb-btn--hdr"} -->
<div class="wp-block-button tb-btn tb-btn--red tb-btn--hdr"><a class="wp-block-button__link wp-element-button" href="<?php echo tsutaeru_bureau_url( '/send-a-brief/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
