<?php
/**
 * Title: Footer: address, link columns, Brief Letter signup
 * Slug: tsutaeru-bureau/footer-main
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Inserter: no
 * Description: White footer: large mark with the address, three underlined link columns, the Brief Letter newsletter slot, an outlined button row with languages, hours and email.
 */
?>
<!-- wp:group {"className":"tb-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-footer">
<!-- wp:group {"className":"tb-footer__in","layout":{"type":"default"}} -->
<div class="wp-block-group tb-footer__in">
<!-- wp:group {"className":"tb-f__top","layout":{"type":"default"}} -->
<div class="wp-block-group tb-f__top">
<!-- wp:group {"className":"tb-f__col tb-f__col--brand","layout":{"type":"default"}} -->
<div class="wp-block-group tb-f__col tb-f__col--brand">
<!-- wp:html -->
<a class="tb-f__brand" href="<?php echo tsutaeru_bureau_url( '/' ); ?>" aria-label="<?php echo tsutaeru_bureau_a( 'home_label' ); ?>"><svg class="tb-mark tb-mark--lg" viewBox="0 0 26 26" width="96" height="96" aria-hidden="true" focusable="false"><rect width="26" height="26" fill="#D21C22"/><rect x="6" y="11.5" width="14" height="3" fill="#FFFFFF"/></svg><span class="tb-brand__t"><?php echo esc_html( tsutaeru_bureau_t( 'wm' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"tb-f__addr"} -->
<p class="tb-f__addr"><?php echo esc_html( tsutaeru_bureau_t( 'f_addr_1' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'f_addr_2' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'f_addr_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-f__col","layout":{"type":"default"}} -->
<div class="wp-block-group tb-f__col">
<!-- wp:paragraph {"className":"tb-f__h"} -->
<p class="tb-f__h"><?php echo esc_html( tsutaeru_bureau_t( 'f_studio_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="tb-f__list"><li><a href="<?php echo tsutaeru_bureau_url( '/studio/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'f_studio_1' ) ); ?></a></li><li><a href="<?php echo tsutaeru_bureau_url( '/ninety-days/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'f_studio_2' ) ); ?></a></li><li><a href="<?php echo tsutaeru_bureau_url( '/work/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'f_studio_3' ) ); ?></a></li><li><a href="<?php echo tsutaeru_bureau_url( '/fees/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'f_studio_4' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-f__col","layout":{"type":"default"}} -->
<div class="wp-block-group tb-f__col">
<!-- wp:paragraph {"className":"tb-f__h"} -->
<p class="tb-f__h"><?php echo esc_html( tsutaeru_bureau_t( 'f_notes_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="tb-f__list"><li><a href="<?php echo tsutaeru_bureau_url( '/notes/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'f_notes_1' ) ); ?></a></li><li><a href="<?php echo tsutaeru_bureau_url( '/brief-letter/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'f_notes_2' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-f__col","layout":{"type":"default"}} -->
<div class="wp-block-group tb-f__col">
<!-- wp:paragraph {"className":"tb-f__h"} -->
<p class="tb-f__h"><?php echo esc_html( tsutaeru_bureau_t( 'f_legal_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="tb-f__list"><li><a href="<?php echo tsutaeru_bureau_url( '/privacy/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'f_legal_1' ) ); ?></a></li><li><a href="<?php echo tsutaeru_bureau_url( '/terms/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'f_legal_2' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-f__letter","layout":{"type":"default"}} -->
<div class="wp-block-group tb-f__letter">
<!-- wp:paragraph {"className":"tb-f__h"} -->
<p class="tb-f__h"><?php echo esc_html( tsutaeru_bureau_t( 'f_letter_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-f__p"} -->
<p class="tb-f__p"><?php echo esc_html( tsutaeru_bureau_t( 'f_letter_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => tsutaeru_bureau_t( 'letter_email' ),
	'label'   => tsutaeru_bureau_t( 'forms_email' ),
	'submit'  => tsutaeru_bureau_t( 'forms_subscribe' ),
	'notice'  => tsutaeru_bureau_t( 'forms_mail_notice' ),
	'subject' => tsutaeru_bureau_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-f__row","layout":{"type":"default"}} -->
<div class="wp-block-group tb-f__row">
<!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--out"} -->
<div class="wp-block-button tb-btn tb-btn--out"><a class="wp-block-button__link wp-element-button" href="<?php echo tsutaeru_bureau_url( '/send-a-brief/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:html -->
<p class="tb-langs" lang="en"><span class="screen-reader-text"><?php echo esc_html( tsutaeru_bureau_t( 'lang_label' ) ); ?>: </span><a href="?lang=en" hreflang="en"<?php echo 'en' === tsutaeru_bureau_lang() ? ' aria-current="true"' : ''; ?>>EN</a><a href="?lang=zh-TW" hreflang="zh-TW"<?php echo 'zh-TW' === tsutaeru_bureau_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{4E2D}" ); ?></a><a href="?lang=ja" hreflang="ja"<?php echo 'ja' === tsutaeru_bureau_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{65E5}" ); ?></a><a href="?lang=fr" hreflang="fr"<?php echo 'fr' === tsutaeru_bureau_lang() ? ' aria-current="true"' : ''; ?>>FR</a><a href="?lang=de" hreflang="de"<?php echo 'de' === tsutaeru_bureau_lang() ? ' aria-current="true"' : ''; ?>>DE</a></p>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tb-f__hours"} -->
<p class="tb-f__hours"><?php echo esc_html( tsutaeru_bureau_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-f__hours"} -->
<p class="tb-f__hours"><a href="mailto:<?php echo esc_html( tsutaeru_bureau_t( 'email' ) ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'email' ) ); ?></a> · <?php echo esc_html( tsutaeru_bureau_t( 'f_phone' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-f__copy"} -->
<p class="tb-f__copy"><?php echo esc_html( tsutaeru_bureau_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
