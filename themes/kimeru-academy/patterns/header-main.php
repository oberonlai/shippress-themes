<?php
/**
 * Title: Header: wordmark, anchor menu, language switch and the one CTA
 * Slug: kimeru-academy/header-main
 * Categories: kimeru-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: White 72px bar with the sunflower-square wordmark, six anchor links, a five-language switch and the sunflower booking button.
 */
?>
<!-- wp:group {"align":"full","className":"ki-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ki-header"><!-- wp:group {"className":"ki-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group ki-header__in"><!-- wp:group {"className":"ki-brand","layout":{"type":"default"}} -->
<div class="wp-block-group ki-brand"><!-- wp:html -->
<span class="ki-brand__sq" aria-hidden="true"></span>
<!-- /wp:html --><!-- wp:site-title {"level":0,"className":"ki-brand__t"} /--></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-header__r","layout":{"type":"default"}} -->
<div class="wp-block-group ki-header__r"><!-- wp:navigation {"overlayMenu":"mobile","className":"ki-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:html -->
<nav class="ki-lang" aria-label="<?php echo kimeru_academy_a( 'lang_label' ); ?>"><?php foreach ( array( 'en' => 'EN', 'zh-TW' => 'zh-TW', 'ja' => 'ja', 'fr' => 'FR', 'de' => 'DE' ) as $code => $short ) : ?><a href="<?php echo esc_url( kimeru_academy_url( $code ) ); ?>" lang="<?php echo esc_attr( $code ); ?>"<?php echo kimeru_academy_lang() === $code ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $short ); ?></a><?php endforeach; ?></nav>
<!-- /wp:html --><!-- wp:buttons {"className":"ki-header__btns"} -->
<div class="wp-block-buttons ki-header__btns"><!-- wp:button {"className":"ki-btn ki-header__cta"} -->
<div class="wp-block-button ki-btn ki-header__cta"><a class="wp-block-button__link wp-element-button" href="/#book"><?php echo esc_html( kimeru_academy_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
