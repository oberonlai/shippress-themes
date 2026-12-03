<?php
/**
 * Title: Header: frosted split header
 * Slug: moji-foundry/header-main
 * Categories: moji-foundry
 * Keywords: header
 * Viewport Width: 1440
 * Inserter: no
 * Description: Sticky frosted header: wordmark left, the one menu in the centre, languages, a Trial fonts pill and Contact on the right.
 */
?>
<!-- wp:group {"className":"mj-header","layout":{"type":"default"}} -->
<div class="wp-block-group mj-header"><!-- wp:html -->
<a class="mj-brand" href="<?php echo moji_foundry_url( '/' ); ?>" aria-label="<?php echo moji_foundry_a( 'home_label' ); ?>">Moji Foundry</a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","icon":"menu","overlayBackgroundColor":"ground","overlayTextColor":"ink","className":"mj-nav","ariaLabel":"<?php echo moji_foundry_a( 'menu_label' ); ?>","layout":{"type":"flex","orientation":"horizontal"}} --><!-- wp:navigation-link {"label":"<?php echo esc_attr( moji_foundry_t( 'nav_typefaces' ) ); ?>","url":"<?php echo esc_url( home_url( '/typefaces/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( moji_foundry_t( 'nav_custom' ) ); ?>","url":"<?php echo esc_url( home_url( '/custom-type/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( moji_foundry_t( 'nav_inuse' ) ); ?>","url":"<?php echo esc_url( home_url( '/in-use/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( moji_foundry_t( 'nav_licensing' ) ); ?>","url":"<?php echo esc_url( home_url( '/licensing/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( moji_foundry_t( 'nav_journal' ) ); ?>","url":"<?php echo esc_url( home_url( '/journal/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( moji_foundry_t( 'nav_about' ) ); ?>","url":"<?php echo esc_url( home_url( '/about/' ) ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- /wp:navigation --><!-- wp:html -->
<div class="mj-hdr-right"><p class="mj-langs" lang="en"><span class="screen-reader-text"><?php echo esc_html( moji_foundry_t( 'lang_label' ) ); ?>: </span><a href="?lang=en" hreflang="en"<?php echo 'en' === moji_foundry_lang() ? ' aria-current="true"' : ''; ?>>EN</a><a href="?lang=zh-TW" hreflang="zh-TW"<?php echo 'zh-TW' === moji_foundry_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{4E2D}" ); ?></a><a href="?lang=ja" hreflang="ja"<?php echo 'ja' === moji_foundry_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{65E5}" ); ?></a><a href="?lang=fr" hreflang="fr"<?php echo 'fr' === moji_foundry_lang() ? ' aria-current="true"' : ''; ?>>FR</a><a href="?lang=de" hreflang="de"<?php echo 'de' === moji_foundry_lang() ? ' aria-current="true"' : ''; ?>>DE</a></p><a class="mj-pill-out" href="<?php echo moji_foundry_url( '/trial-fonts/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nav_trial' ) ); ?></a><a class="mj-hdr-link" href="<?php echo moji_foundry_url( '/contact/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nav_contact' ) ); ?></a></div>
<!-- /wp:html --></div>
<!-- /wp:group -->
