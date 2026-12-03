<?php
/**
 * Title: Footer: Release Notes, hours, address and links on graphite
 * Slug: moji-foundry/footer-main
 * Categories: moji-foundry
 * Keywords: footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: Graphite footer with a hairline opener holding the Release Notes newsletter slot, then address and hours, three link columns and the language switcher.
 */
?>
<!-- wp:group {"className":"mj-footer mj-dark","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mj-footer mj-dark"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-footer__news","layout":{"type":"default"}} -->
<div class="wp-block-group mj-footer__news"><!-- wp:group {"className":"mj-footer__newsl","layout":{"type":"default"}} -->
<div class="wp-block-group mj-footer__newsl"><!-- wp:heading {"level":2,"className":"mj-footer__h2"} -->
<h2 class="wp-block-heading mj-footer__h2"><?php echo esc_html( moji_foundry_t( 'f_news_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-footer__p"} -->
<p class="mj-footer__p"><?php echo esc_html( moji_foundry_t( 'f_news_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-footer__newsr","layout":{"type":"default"}} -->
<div class="wp-block-group mj-footer__newsr"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => moji_foundry_t( 'email_hello' ),
	'label'   => moji_foundry_t( 'forms_email' ),
	'submit'  => moji_foundry_t( 'forms_subscribe' ),
	'notice'  => moji_foundry_t( 'forms_mail_notice' ),
	'subject' => moji_foundry_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group mj-footer__grid"><!-- wp:group {"className":"mj-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group mj-footer__col"><!-- wp:paragraph {"className":"mj-footer__h"} -->
<p class="mj-footer__h"><?php echo esc_html( moji_foundry_t( 'f_visit_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-footer__p"} -->
<p class="mj-footer__p"><?php echo esc_html( moji_foundry_t( 'f_addr_1' ) ); ?><br><?php echo esc_html( moji_foundry_t( 'f_addr_2' ) ); ?><br><?php echo esc_html( moji_foundry_t( 'f_addr_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-footer__p"} -->
<p class="mj-footer__p"><strong><?php echo esc_html( moji_foundry_t( 'f_hours_1_h' ) ); ?></strong> <?php echo esc_html( moji_foundry_t( 'f_hours_1' ) ); ?><br><strong><?php echo esc_html( moji_foundry_t( 'f_hours_2_h' ) ); ?></strong> <?php echo esc_html( moji_foundry_t( 'f_hours_2' ) ); ?><br><?php echo esc_html( moji_foundry_t( 'f_hours_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group mj-footer__col"><!-- wp:paragraph {"className":"mj-footer__h"} -->
<p class="mj-footer__h"><?php echo esc_html( moji_foundry_t( 'nav_typefaces' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="mj-footer__list"><li><a href="<?php echo moji_foundry_url( '/typefaces/' ); ?>"><?php echo esc_html( moji_foundry_t( 'f_all_type' ) ); ?></a></li><li><a href="<?php echo moji_foundry_url( '/moji-sans/' ); ?>">Moji Sans 2.0</a></li><li><a href="<?php echo moji_foundry_url( '/trial-fonts/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nav_trial' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group mj-footer__col"><!-- wp:paragraph {"className":"mj-footer__h"} -->
<p class="mj-footer__h"><?php echo esc_html( moji_foundry_t( 'f_studio_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="mj-footer__list"><li><a href="<?php echo moji_foundry_url( '/about/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nav_about' ) ); ?></a></li><li><a href="<?php echo moji_foundry_url( '/custom-type/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nav_custom' ) ); ?></a></li><li><a href="<?php echo moji_foundry_url( '/in-use/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nav_inuse' ) ); ?></a></li><li><a href="<?php echo moji_foundry_url( '/journal/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nav_journal' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group mj-footer__col"><!-- wp:paragraph {"className":"mj-footer__h"} -->
<p class="mj-footer__h"><?php echo esc_html( moji_foundry_t( 'f_help_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="mj-footer__list"><li><a href="<?php echo moji_foundry_url( '/licensing/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nav_licensing' ) ); ?></a></li><li><a href="<?php echo moji_foundry_url( '/support/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nav_support' ) ); ?></a></li><li><a href="<?php echo moji_foundry_url( '/contact/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nav_contact' ) ); ?></a></li><li><a href="<?php echo moji_foundry_url( '/newsletter/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nav_newsletter' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group mj-footer__bar"><!-- wp:paragraph {"className":"mj-footer__copy"} -->
<p class="mj-footer__copy"><?php echo esc_html( moji_foundry_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<p class="mj-langs mj-langs--foot" lang="en"><span class="screen-reader-text"><?php echo esc_html( moji_foundry_t( 'lang_label' ) ); ?>: </span><a href="?lang=en" hreflang="en"<?php echo 'en' === moji_foundry_lang() ? ' aria-current="true"' : ''; ?>>EN</a><a href="?lang=zh-TW" hreflang="zh-TW"<?php echo 'zh-TW' === moji_foundry_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{4E2D}\u{6587}" ); ?></a><a href="?lang=ja" hreflang="ja"<?php echo 'ja' === moji_foundry_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{65E5}\u{672C}\u{8A9E}" ); ?></a><a href="?lang=fr" hreflang="fr"<?php echo 'fr' === moji_foundry_lang() ? ' aria-current="true"' : ''; ?>>FR</a><a href="?lang=de" hreflang="de"<?php echo 'de' === moji_foundry_lang() ? ' aria-current="true"' : ''; ?>>DE</a></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
