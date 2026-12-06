<?php
/**
 * Title: Header: centred outlined menu
 * Slug: gashitsu-advisory/header-main
 * Categories: gashitsu-advisory
 * Inserter: no
 * Viewport Width: 1440
 * Description: Logo left, one centred outlined menu, language switcher and a solid request button.
 */
?>
<!-- wp:group {"align":"full","className":"gs-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull gs-header"><!-- wp:group {"className":"gs-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group gs-header__in"><!-- wp:html -->
<a class="gs-brand" href="/"><svg class="gs-mark" width="26" height="26" viewBox="0 0 26 26" fill="none" aria-hidden="true" focusable="false"><rect x=".5" y=".5" width="19" height="19" stroke="currentColor"/><rect x="12" y="12" width="13.5" height="13.5" fill="#5C6754" stroke="currentColor"/></svg><span class="gs-brand__name">Gashitsu Advisory</span></a>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"mobile","className":"gs-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /-->
<!-- wp:group {"className":"gs-header__r","layout":{"type":"default"}} -->
<div class="wp-block-group gs-header__r"><!-- wp:html -->
<nav class="gs-lang" aria-label="Language"><details><summary><?php echo esc_html( strtoupper( substr( gashitsu_advisory_lang(), 0, 2 ) ) ); ?></summary><ul>
<?php foreach ( array( 'en', 'zh-TW', 'ja', 'fr', 'de' ) as $gashitsu_code ) : ?>
<li><a href="<?php echo esc_url( gashitsu_advisory_url( $gashitsu_code ) ); ?>" lang="<?php echo esc_attr( $gashitsu_code ); ?>"><?php echo esc_html( gashitsu_advisory_t( "lang_" . $gashitsu_code ) ); ?></a></li>
<?php endforeach; ?>
</ul></details></nav>
<!-- /wp:html -->
<!-- wp:buttons {"className":"gs-head-cta"} -->
<div class="wp-block-buttons gs-head-cta"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/request/">Request a walkthrough</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
