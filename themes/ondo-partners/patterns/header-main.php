<?php
/**
 * Title: Header: wordmark, main menu and language switch
 * Slug: ondo-partners/header-main
 * Categories: ondo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: One-row top bar, 84px: the pathway mark and the wordmark at the left, the main menu and a boxed five-language switch at the right, a 1px hairline under it.
 */
?>
<!-- wp:group {"align":"full","className":"on-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull on-header"><!-- wp:group {"className":"on-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group on-header__in"><!-- wp:group {"className":"on-brand","layout":{"type":"default"}} -->
<div class="wp-block-group on-brand"><!-- wp:html -->
<svg class="on-mark" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M2 3h5l5 8h4" stroke-linejoin="round" stroke-linecap="butt"/><circle cx="17.5" cy="11" r="1.5" fill="currentColor" stroke="none"/></svg>
<!-- /wp:html --><!-- wp:site-title {"level":0,"className":"on-brand__t"} /--></div>
<!-- /wp:group --><!-- wp:group {"className":"on-header__r","layout":{"type":"default"}} -->
<div class="wp-block-group on-header__r"><!-- wp:navigation {"overlayMenu":"mobile","className":"on-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:html -->
<nav class="on-lang" aria-label="<?php echo ondo_partners_a( 'lang_label' ); ?>"><?php foreach ( array( 'en' => 'EN', 'zh-TW' => 'ZH', 'ja' => 'JA', 'fr' => 'FR', 'de' => 'DE' ) as $code => $short ) : ?><a href="<?php echo esc_url( ondo_partners_url( $code ) ); ?>" lang="<?php echo esc_attr( $code ); ?>"<?php echo ondo_partners_lang() === $code ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $short ); ?></a><?php endforeach; ?></nav>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
