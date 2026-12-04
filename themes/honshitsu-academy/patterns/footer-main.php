<?php
/**
 * Title: Footer: address, course links and waitlist on ink
 * Slug: honshitsu-academy/footer-main
 * Categories: honshitsu-academy
 * Keywords: footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: Ink footer in four columns: wordmark and address, course anchors, academy links with hours, and the next-cohort waitlist form; a hairline row with the copyright and the language switcher.
 */
?>
<!-- wp:group {"align":"full","className":"ha-footer ha-dark","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ha-footer ha-dark"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:group {"className":"ha-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ha-footer__grid"><!-- wp:group {"className":"ha-footer__col ha-footer__col--brand","layout":{"type":"default"}} -->
<div class="wp-block-group ha-footer__col ha-footer__col--brand"><!-- wp:html -->
<a class="ha-logo ha-logo--foot" href="<?php echo honshitsu_academy_url( '/' ); ?>" aria-label="<?php echo honshitsu_academy_a( 'home_label' ); ?>"><svg class="ha-logo__mark" viewBox="0 0 28 28" width="28" height="28" aria-hidden="true" focusable="false"><rect width="28" height="28" rx="7" fill="#FF0033"/><path d="M7 15l5 5 9-11" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="ha-logo__w"><?php echo esc_html( honshitsu_academy_t( 'brand' ) ); ?></span><span class="ha-logo__s"><?php echo esc_html( honshitsu_academy_t( 'brand_s' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"ha-footer__p"} -->
<p class="ha-footer__p"><?php echo esc_html( honshitsu_academy_t( 'f_addr_1' ) ); ?><br><?php echo esc_html( honshitsu_academy_t( 'f_addr_2' ) ); ?><br><?php echo esc_html( honshitsu_academy_t( 'f_addr_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ha-footer__p"} -->
<p class="ha-footer__p"><a href="mailto:<?php echo esc_attr( honshitsu_academy_t( 'email_hello' ) ); ?>"><?php echo esc_html( honshitsu_academy_t( 'email_hello' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ha-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ha-footer__col"><!-- wp:paragraph {"className":"ha-footer__h"} -->
<p class="ha-footer__h"><?php echo esc_html( honshitsu_academy_t( 'f_h_course' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="ha-footer__list"><li><a href="<?php echo honshitsu_academy_url( '/curriculum/' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_curriculum' ) ); ?></a></li><li><a href="<?php echo honshitsu_academy_url( '/sample-module/' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_sample' ) ); ?></a></li><li><a href="<?php echo honshitsu_academy_url( '/instructors/' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_instructors' ) ); ?></a></li><li><a href="<?php echo honshitsu_academy_url( '/fees/' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_fees' ) ); ?></a></li><li><a href="<?php echo honshitsu_academy_url( '/#outcomes' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_outcomes' ) ); ?></a></li><li><a href="<?php echo honshitsu_academy_url( '/#faq' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_faq' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ha-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ha-footer__col"><!-- wp:paragraph {"className":"ha-footer__h"} -->
<p class="ha-footer__h"><?php echo esc_html( honshitsu_academy_t( 'f_h_academy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="ha-footer__list"><li><a href="<?php echo honshitsu_academy_url( '/about/' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_about' ) ); ?></a></li><li><a href="<?php echo honshitsu_academy_url( '/news/' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_stories' ) ); ?></a></li><li><a href="<?php echo honshitsu_academy_url( '/newsletter/' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_newsletter' ) ); ?></a></li><li><a href="<?php echo honshitsu_academy_url( '/contact/' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_contact' ) ); ?></a></li><li><a href="<?php echo honshitsu_academy_url( '/privacy/' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_privacy' ) ); ?></a></li><li><a href="<?php echo honshitsu_academy_url( '/terms/' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nav_terms' ) ); ?></a></li></ul>
<!-- /wp:html --><!-- wp:paragraph {"className":"ha-footer__p ha-footer__hours"} -->
<p class="ha-footer__p ha-footer__hours"><?php echo esc_html( honshitsu_academy_t( 'f_hours_1' ) ); ?><br><?php echo esc_html( honshitsu_academy_t( 'f_hours_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ha-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ha-footer__col"><!-- wp:paragraph {"className":"ha-footer__h"} -->
<p class="ha-footer__h"><?php echo esc_html( honshitsu_academy_t( 'f_h_join' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ha-footer__p"} -->
<p class="ha-footer__p"><?php echo esc_html( honshitsu_academy_t( 'f_join_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => honshitsu_academy_t( 'email_hello' ),
	'label'   => honshitsu_academy_t( 'forms_email' ),
	'submit'  => honshitsu_academy_t( 'forms_subscribe' ),
	'notice'  => honshitsu_academy_t( 'forms_mail_notice' ),
	'subject' => honshitsu_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ha-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ha-footer__bar"><!-- wp:paragraph {"className":"ha-footer__copy"} -->
<p class="ha-footer__copy"><?php echo esc_html( honshitsu_academy_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<p class="ha-langs ha-langs--foot" lang="en"><span class="screen-reader-text"><?php echo esc_html( honshitsu_academy_t( 'lang_label' ) ); ?>: </span><a href="?lang=en" hreflang="en"<?php echo 'en' === honshitsu_academy_lang() ? ' aria-current="true"' : ''; ?>>EN</a><a href="?lang=zh-TW" hreflang="zh-TW"<?php echo 'zh-TW' === honshitsu_academy_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{4E2D}\u{6587}" ); ?></a><a href="?lang=ja" hreflang="ja"<?php echo 'ja' === honshitsu_academy_lang() ? ' aria-current="true"' : ''; ?>><?php echo esc_html( "\u{65E5}\u{672C}\u{8A9E}" ); ?></a><a href="?lang=fr" hreflang="fr"<?php echo 'fr' === honshitsu_academy_lang() ? ' aria-current="true"' : ''; ?>>FR</a><a href="?lang=de" hreflang="de"<?php echo 'de' === honshitsu_academy_lang() ? ' aria-current="true"' : ''; ?>>DE</a></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
