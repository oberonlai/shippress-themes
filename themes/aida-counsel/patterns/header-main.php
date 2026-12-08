<?php
/**
 * Title: Header: wordmark, centred caps menu, language switch and the prep-call link
 * Slug: aida-counsel/header-main
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: 70px dark top bar with a 1px hairline: the wordmark at the left, the five-page menu centred in widely spaced caps, the language switch and the single Book a prep call [+] link at the right.
 */
?>
<!-- wp:group {"align":"full","className":"ac-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ac-header"><!-- wp:group {"className":"ac-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-header__in"><!-- wp:site-title {"level":0,"className":"ac-brand"} /--><!-- wp:navigation {"overlayMenu":"mobile","className":"ac-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:html -->
<div class="ac-header__r"><nav class="ac-lang" aria-label="<?php echo aida_counsel_a( 'lang_label' ); ?>"><?php foreach ( array( 'en' => 'EN', 'zh-TW' => 'ZH', 'ja' => 'JA', 'fr' => 'FR', 'de' => 'DE' ) as $code => $short ) : ?><a href="<?php echo esc_url( aida_counsel_url( $code ) ); ?>" lang="<?php echo esc_attr( $code ); ?>"<?php echo aida_counsel_lang() === $code ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $short ); ?></a><?php endforeach; ?></nav><a class="ac-cta" href="/prep-call/"><?php echo esc_html( aida_counsel_t( 'cta_book' ) ); ?><span class="ac-plus" aria-hidden="true">+</span></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
