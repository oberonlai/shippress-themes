<?php
/**
 * Title: Header: anchor menu and reserve button
 * Slug: akinai-cohort/header-main
 * Categories: akinai-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: White sticky bar: wordmark, one anchor menu, language switcher and the Reserve a seat button.
 */
?>
<!-- wp:group {"className":"ak-header","layout":{"type":"default"},"align":"full"} -->
<div class="wp-block-group alignfull ak-header"><!-- wp:group {"className":"ak-bar","layout":{"type":"default"}} -->
<div class="wp-block-group ak-bar"><!-- wp:html -->
<a class="ak-brand" href="/"><svg class="ak-mark" width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="3.2" aria-hidden="true" focusable="false"><path d="M18.500 6.500A8.500 8.500 0 1 0 19.500 13"/></svg><span class="ak-brand__name">Akinai Cohort</span></a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","className":"ak-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"right"}} /--><!-- wp:html -->
<nav class="ak-lang" aria-label="Language"><details><summary><span class="ak-globe" aria-hidden="true"></span><?php echo esc_html( strtoupper( substr( akinai_cohort_lang(), 0, 2 ) ) ); ?></summary><ul>
<?php foreach ( array( 'en', 'zh-TW', 'ja', 'fr', 'de' ) as $akinai_code ) : ?>
<li><a href="<?php echo esc_url( akinai_cohort_url( $akinai_code ) ); ?>" lang="<?php echo esc_attr( $akinai_code ); ?>"><?php echo esc_html( akinai_cohort_t( "lang_" . $akinai_code ) ); ?></a></li>
<?php endforeach; ?>
</ul></details></nav>
<!-- /wp:html --><!-- wp:buttons {"className":"ak-hbtn"} -->
<div class="wp-block-buttons ak-hbtn"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/#reserve">Reserve a seat</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
