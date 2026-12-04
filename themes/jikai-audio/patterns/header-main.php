<?php
/**
 * Title: Header: two-tier header with oxblood tile
 * Slug: jikai-audio/header-main
 * Categories: jikai-audio
 * Keywords: header
 * Viewport Width: 1440
 * Inserter: no
 * Description: Deep two-tier header: an oxblood tile with the wordmark, a utility line with the language switcher and a white booking pill, then the one menu as hairline cells.
 */
?>
<!-- wp:group {"className":"ja-header","layout":{"type":"default"}} -->
<div class="wp-block-group ja-header"><!-- wp:html -->
<a class="ja-tile" href="<?php echo jikai_audio_url( '/' ); ?>" aria-label="<?php echo jikai_audio_a( 'home_label' ); ?>"><span class="ja-tile__w">Jikai</span><span class="ja-tile__s">AUDIO</span></a>
<!-- /wp:html --><!-- wp:group {"className":"ja-hdr","layout":{"type":"default"}} -->
<div class="wp-block-group ja-hdr"><!-- wp:group {"className":"ja-hdr__top","layout":{"type":"default"}} -->
<div class="wp-block-group ja-hdr__top"><!-- wp:paragraph {"className":"ja-hdr__line"} -->
<p class="ja-hdr__line"><?php echo esc_html( jikai_audio_t( 'hdr_line' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<div class="ja-hdr__right"><p class="ja-langs" lang="en"><span class="screen-reader-text"><?php echo esc_html( jikai_audio_t( 'lang_label' ) ); ?>: </span><a href="?lang=en" hreflang="en"<?php echo 'en' === jikai_audio_lang() ? ' aria-current="true"' : ''; ?>>EN</a><a href="?lang=zh-TW" hreflang="zh-TW"<?php echo 'zh-TW' === jikai_audio_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{4E2D}" ); ?></a><a href="?lang=ja" hreflang="ja"<?php echo 'ja' === jikai_audio_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{65E5}" ); ?></a><a href="?lang=fr" hreflang="fr"<?php echo 'fr' === jikai_audio_lang() ? ' aria-current="true"' : ''; ?>>FR</a><a href="?lang=de" hreflang="de"<?php echo 'de' === jikai_audio_lang() ? ' aria-current="true"' : ''; ?>>DE</a></p><a class="ja-btn-w" href="<?php echo jikai_audio_url( '/book/' ); ?>"><?php echo esc_html( jikai_audio_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:navigation {"overlayMenu":"mobile","icon":"menu","overlayBackgroundColor":"deep","overlayTextColor":"panel","className":"ja-nav","ariaLabel":"<?php echo jikai_audio_a( 'menu_label' ); ?>","layout":{"type":"flex","orientation":"horizontal"}} --><!-- wp:navigation-link {"label":"<?php echo esc_attr( jikai_audio_t( 'nav_seasons' ) ); ?>","url":"<?php echo esc_url( home_url( '/seasons/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( jikai_audio_t( 'nav_produce' ) ); ?>","url":"<?php echo esc_url( home_url( '/how-we-produce/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( jikai_audio_t( 'nav_shows' ) ); ?>","url":"<?php echo esc_url( home_url( '/shows/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( jikai_audio_t( 'nav_stories' ) ); ?>","url":"<?php echo esc_url( home_url( '/stories/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( jikai_audio_t( 'nav_studio' ) ); ?>","url":"<?php echo esc_url( home_url( '/studio/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( jikai_audio_t( 'nav_about' ) ); ?>","url":"<?php echo esc_url( home_url( '/about/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( jikai_audio_t( 'nav_contact' ) ); ?>","url":"<?php echo esc_url( home_url( '/contact/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
