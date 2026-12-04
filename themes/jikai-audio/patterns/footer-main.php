<?php
/**
 * Title: Footer: address, hours, links and contact on deep wine
 * Slug: jikai-audio/footer-main
 * Categories: jikai-audio
 * Keywords: footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: Deep footer: an oxblood tile with the studio address, the hours, a link column and the contact lines, then a hairline row with the copyright and the language switcher.
 */
?>
<!-- wp:group {"className":"ja-footer ja-dark","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ja-footer ja-dark"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ja-footer__grid"><!-- wp:group {"className":"ja-footer__col ja-footer__col--brand","layout":{"type":"default"}} -->
<div class="wp-block-group ja-footer__col ja-footer__col--brand"><!-- wp:html -->
<a class="ja-tile ja-tile--foot" href="<?php echo jikai_audio_url( '/' ); ?>" aria-label="<?php echo jikai_audio_a( 'home_label' ); ?>"><span class="ja-tile__w">Jikai</span><span class="ja-tile__s">AUDIO</span></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"ja-footer__p"} -->
<p class="ja-footer__p"><?php echo esc_html( jikai_audio_t( 'f_addr_1' ) ); ?><br><?php echo esc_html( jikai_audio_t( 'f_addr_2' ) ); ?><br><?php echo esc_html( jikai_audio_t( 'f_addr_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ja-footer__col"><!-- wp:paragraph {"className":"ja-footer__h"} -->
<p class="ja-footer__h"><?php echo esc_html( jikai_audio_t( 'f_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-footer__p"} -->
<p class="ja-footer__p"><?php echo esc_html( jikai_audio_t( 'f_hours_1' ) ); ?><br><?php echo esc_html( jikai_audio_t( 'f_hours_2' ) ); ?><br><?php echo esc_html( jikai_audio_t( 'f_hours_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ja-footer__col"><!-- wp:paragraph {"className":"ja-footer__h"} -->
<p class="ja-footer__h"><?php echo esc_html( jikai_audio_t( 'f_links_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="ja-footer__list"><li><a href="<?php echo jikai_audio_url( '/people/' ); ?>"><?php echo esc_html( jikai_audio_t( 'nav_people' ) ); ?></a></li><li><a href="<?php echo jikai_audio_url( '/news/' ); ?>"><?php echo esc_html( jikai_audio_t( 'nav_news' ) ); ?></a></li><li><a href="<?php echo jikai_audio_url( '/newsletter/' ); ?>"><?php echo esc_html( jikai_audio_t( 'nav_newsletter' ) ); ?></a></li><li><a href="<?php echo jikai_audio_url( '/book/' ); ?>"><?php echo esc_html( jikai_audio_t( 'cta_book' ) ); ?></a></li><li><a href="<?php echo jikai_audio_url( '/privacy/' ); ?>"><?php echo esc_html( jikai_audio_t( 'nav_privacy' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ja-footer__col"><!-- wp:paragraph {"className":"ja-footer__h"} -->
<p class="ja-footer__h"><?php echo esc_html( jikai_audio_t( 'f_contact_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-footer__p"} -->
<p class="ja-footer__p"><a href="mailto:<?php echo esc_attr( jikai_audio_t( 'email_hello' ) ); ?>"><?php echo esc_html( jikai_audio_t( 'email_hello' ) ); ?></a><br><a href="mailto:<?php echo esc_attr( jikai_audio_t( 'email_book' ) ); ?>"><?php echo esc_html( jikai_audio_t( 'email_book' ) ); ?></a><br><?php echo esc_html( jikai_audio_t( 'f_phone' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ja-footer__bar"><!-- wp:paragraph {"className":"ja-footer__copy"} -->
<p class="ja-footer__copy"><?php echo esc_html( jikai_audio_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<p class="ja-langs ja-langs--foot" lang="en"><span class="screen-reader-text"><?php echo esc_html( jikai_audio_t( 'lang_label' ) ); ?>: </span><a href="?lang=en" hreflang="en"<?php echo 'en' === jikai_audio_lang() ? ' aria-current="true"' : ''; ?>>EN</a><a href="?lang=zh-TW" hreflang="zh-TW"<?php echo 'zh-TW' === jikai_audio_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{4E2D}\u{6587}" ); ?></a><a href="?lang=ja" hreflang="ja"<?php echo 'ja' === jikai_audio_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{65E5}\u{672C}\u{8A9E}" ); ?></a><a href="?lang=fr" hreflang="fr"<?php echo 'fr' === jikai_audio_lang() ? ' aria-current="true"' : ''; ?>>FR</a><a href="?lang=de" hreflang="de"<?php echo 'de' === jikai_audio_lang() ? ' aria-current="true"' : ''; ?>>DE</a></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
