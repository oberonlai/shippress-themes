<?php
/**
 * Title: Header: fixed top bar
 * Slug: norikae-academy/header-main
 * Categories: norikae-academy
 * Viewport Width: 1440
 * Inserter: no
 * Description: Fixed white bar with the wordmark, one anchor menu, the cobalt call to action and the language switcher.
 */
?>
<!-- wp:group {"align":"full","className":"na-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull na-header"><!-- wp:group {"className":"na-bar","layout":{"type":"default"}} -->
<div class="wp-block-group na-bar"><!-- wp:html -->
<a class="na-brand" href="/"><svg class="na-mark" width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true" focusable="false"><rect width="28" height="28" rx="6" fill="#2541D4"/><path d="M7 20V8l8 12V8M17 14h5M20 11l3 3-3 3" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="na-brand__name">Norikae Academy</span></a>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"mobile","className":"na-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /-->
<!-- wp:buttons {"className":"na-hbtn"} -->
<div class="wp-block-buttons na-hbtn"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/preview/">Preview lesson 1</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:html -->
<nav class="na-lang" aria-label="Language"><details><summary><?php echo esc_html( strtoupper( substr( norikae_academy_lang(), 0, 2 ) ) ); ?></summary><ul>
<?php foreach ( array( 'en', 'zh-TW', 'ja', 'fr', 'de' ) as $norikae_code ) : ?>
<li><a href="<?php echo esc_url( norikae_academy_url( $norikae_code ) ); ?>" lang="<?php echo esc_attr( $norikae_code ); ?>"><?php echo esc_html( norikae_academy_t( 'lang_' . $norikae_code ) ); ?></a></li>
<?php endforeach; ?>
</ul></details></nav>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
