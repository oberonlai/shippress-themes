<?php
/**
 * Title: Header: overlay bar and issue rail
 * Slug: henshu-studio/header-main
 * Categories: henshu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Transparent overlay bar (wordmark, one menu, outline pill) and the fixed issue rail with the folio pill.
 */
?>
<!-- wp:group {"align":"full","className":"hs-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hs-header"><!-- wp:group {"className":"hs-bar","layout":{"type":"default"}} -->
<div class="wp-block-group hs-bar"><!-- wp:html -->
<a class="hs-brand" href="/"><svg class="hs-mark" width="26" height="18" viewBox="0 0 26 18" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false"><rect x=".5" y=".5" width="7" height="8"/><rect x="9.5" y=".5" width="7" height="8"/><rect x="18.5" y=".5" width="7" height="8"/><rect x=".5" y="9.5" width="7" height="8"/><rect x="9.5" y="9.5" width="7" height="8"/><rect x="18.5" y="9.5" width="7" height="8"/></svg><span class="hs-brand__name">Henshu Studio</span></a>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"mobile","className":"hs-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"right"}} /-->
<!-- wp:buttons {"className":"hs-pill"} -->
<div class="wp-block-buttons hs-pill"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/commission/">Start a commission</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"hs-rail","layout":{"type":"default"}} -->
<div class="wp-block-group hs-rail"><!-- wp:html -->
<nav class="hs-lang" aria-label="Language"><details><summary><?php echo esc_html( strtoupper( substr( henshu_studio_lang(), 0, 2 ) ) ); ?></summary><ul>
<?php foreach ( array( 'en', 'zh-TW', 'ja', 'fr', 'de' ) as $henshu_code ) : ?>
<li><a href="<?php echo esc_url( henshu_studio_url( $henshu_code ) ); ?>" lang="<?php echo esc_attr( $henshu_code ); ?>"><?php echo esc_html( henshu_studio_t( "lang_" . $henshu_code ) ); ?></a></li>
<?php endforeach; ?>
</ul></details></nav>
<!-- /wp:html -->
<!-- wp:html -->
<div class="hs-rail__track" aria-hidden="true"><div class="hs-pill-rail"><div class="hs-pill-rail__win"><div class="hs-folio"><p class="hs-folio__n">p. 01</p><p class="hs-folio__n">p. 02</p><p class="hs-folio__n">p. 03</p><p class="hs-folio__n">p. 04</p><p class="hs-folio__n">p. 05</p><p class="hs-folio__n">p. 06</p><p class="hs-folio__n">p. 07</p><p class="hs-folio__n">p. 08</p><p class="hs-folio__n">p. 09</p></div></div></div></div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
