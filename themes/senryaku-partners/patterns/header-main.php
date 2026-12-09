<?php
/**
 * Title: Header: wordmark, anchor menu, language switch and booking button
 * Slug: senryaku-partners/header-main
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Overlay header, 76px: the diagonal-square mark and wordmark at the left, one anchor menu in the middle, a five-language switch and the small vermilion booking button at the right. It turns solid white with a hairline after 120px of scroll.
 */
?>
<!-- wp:group {"align":"full","className":"sk-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-header"><!-- wp:group {"className":"sk-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-header__in"><!-- wp:group {"className":"sk-brand","layout":{"type":"default"}} -->
<div class="wp-block-group sk-brand"><!-- wp:html -->
<svg class="sk-mark" width="18" height="18" viewBox="0 0 18 18" aria-hidden="true" focusable="false"><path d="M0 0h18v18H0z" fill="#14141A"/><path d="M12 0h6v18H6z" fill="#E34234"/></svg>
<!-- /wp:html --><!-- wp:site-title {"level":0,"className":"sk-brand__t"} /--></div>
<!-- /wp:group --><!-- wp:navigation {"overlayMenu":"mobile","className":"sk-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:group {"className":"sk-header__r","layout":{"type":"default"}} -->
<div class="wp-block-group sk-header__r"><!-- wp:html -->
<nav class="sk-lang" aria-label="<?php echo senryaku_partners_a( 'lang_label' ); ?>"><?php foreach ( array( 'en' => 'EN', 'zh-TW' => 'ZH', 'ja' => 'JA', 'fr' => 'FR', 'de' => 'DE' ) as $code => $short ) : ?><a href="<?php echo esc_url( senryaku_partners_url( $code ) ); ?>" lang="<?php echo esc_attr( $code ); ?>"<?php echo senryaku_partners_lang() === $code ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $short ); ?></a><?php endforeach; ?></nav>
<!-- /wp:html --><!-- wp:buttons {"className":"sk-header__cta"} -->
<div class="wp-block-buttons sk-header__cta"><!-- wp:button {"className":"sk-btn-small"} -->
<div class="wp-block-button sk-btn-small"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( senryaku_partners_t( 'cta_book_small' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
