<?php
/**
 * Title: Header: anchor menu and enrol pill
 * Slug: seiyaku-academy/header-main
 * Categories: seiyaku-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: White header: wordmark, one anchor menu, language switcher and the Enrol in Cohort 9 pill.
 */
?>
<!-- wp:group {"className":"sy-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sy-header"><!-- wp:group {"className":"sy-bar","layout":{"type":"default"}} -->
<div class="wp-block-group sy-bar"><!-- wp:html -->
<a class="sy-brand" href="/"><span class="sy-brand__a">Seiyaku</span> <span class="sy-brand__b">Academy</span></a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","className":"sy-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"right"}} /--><!-- wp:html -->
<nav class="sy-lang" aria-label="Language"><details><summary><span class="sy-globe" aria-hidden="true"></span><?php echo esc_html( strtoupper( substr( seiyaku_academy_lang(), 0, 2 ) ) ); ?></summary><ul>
<?php foreach ( array( 'en', 'zh-TW', 'ja', 'fr', 'de' ) as $seiyaku_code ) : ?>
<li><a href="<?php echo esc_url( seiyaku_academy_url( $seiyaku_code ) ); ?>" lang="<?php echo esc_attr( $seiyaku_code ); ?>"><?php echo esc_html( seiyaku_academy_t( "lang_" . $seiyaku_code ) ); ?></a></li>
<?php endforeach; ?>
</ul></details></nav>
<!-- /wp:html --><!-- wp:buttons {"className":"sy-hbtn"} -->
<div class="wp-block-buttons sy-hbtn"><!-- wp:button {"className":"sy-hcta"} -->
<div class="wp-block-button sy-hcta"><a class="wp-block-button__link wp-element-button" href="/#enrol"><?php echo esc_html( seiyaku_academy_t( 'k15cd8808' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
