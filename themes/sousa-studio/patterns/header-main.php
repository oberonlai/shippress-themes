<?php
/**
 * Title: Header: overlay header
 * Slug: sousa-studio/header-main
 * Categories: sousa-studio
 * Keywords: header
 * Viewport Width: 1440
 * Inserter: no
 * Description: Transparent overlay header with hairline: wordmark, one menu, languages and a violet Start a brief pill.
 */
?>
<!-- wp:group {"className":"ss-header","layout":{"type":"default"}} -->
<div class="wp-block-group ss-header"><!-- wp:html -->
<a class="ss-brand" href="<?php echo sousa_studio_url( '/' ); ?>" aria-label="<?php echo sousa_studio_a( 'xf33afd0f' ); ?>">Sousa Studio</a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","icon":"menu","overlayBackgroundColor":"night","overlayTextColor":"white","className":"ss-nav","ariaLabel":"<?php echo sousa_studio_a( 'x4d7a3b1c' ); ?>","layout":{"type":"flex","orientation":"horizontal"}} --><!-- wp:navigation-link {"label":"<?php echo sousa_studio_a( 'x0f926353' ); ?>","url":"<?php echo sousa_studio_url( '/work/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo sousa_studio_a( 'x3a94d54c' ); ?>","url":"<?php echo sousa_studio_url( '/engagements/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo sousa_studio_a( 'xb6ec7abe' ); ?>","url":"<?php echo sousa_studio_url( '/process/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo sousa_studio_a( 'x8bc227fe' ); ?>","url":"<?php echo sousa_studio_url( '/about/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo sousa_studio_a( 'x6b2b5614' ); ?>","url":"<?php echo sousa_studio_url( '/journal/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo sousa_studio_a( 'xbbaff128' ); ?>","url":"<?php echo sousa_studio_url( '/contact/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo sousa_studio_a( 'x0b29be7d' ); ?>","url":"<?php echo sousa_studio_url( '/start-a-brief/' ); ?>","kind":"custom","isTopLevelLink":true,"className":"ss-nav-cta"} /--><!-- /wp:navigation --><!-- wp:html -->
<div class="ss-hdr-right"><p class="ss-langs" lang="en"><span class="screen-reader-text"><?php echo esc_html( sousa_studio_t( 'x4994a8ff' ) ); ?>: </span><a href="?lang=en" hreflang="en"<?php echo 'en' === sousa_studio_lang() ? ' aria-current="true"' : ''; ?>>EN</a><a href="?lang=zh-TW" hreflang="zh-TW"<?php echo 'zh-TW' === sousa_studio_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{4E2D}" ); ?></a><a href="?lang=ja" hreflang="ja"<?php echo 'ja' === sousa_studio_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{65E5}" ); ?></a><a href="?lang=fr" hreflang="fr"<?php echo 'fr' === sousa_studio_lang() ? ' aria-current="true"' : ''; ?>>FR</a><a href="?lang=de" hreflang="de"<?php echo 'de' === sousa_studio_lang() ? ' aria-current="true"' : ''; ?>>DE</a></p><a class="ss-pill ss-pill--white" href="<?php echo sousa_studio_url( '/start-a-brief/' ); ?>"><?php echo esc_html( sousa_studio_t( 'x0b29be7d' ) ); ?></a></div>
<!-- /wp:html --></div>
<!-- /wp:group -->
