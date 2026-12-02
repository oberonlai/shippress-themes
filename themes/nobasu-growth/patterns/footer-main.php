<?php
/**
 * Title: Footer: Field Notes, studio and links
 * Slug: nobasu-growth/footer-main
 * Categories: nobasu-growth
 * Keywords: landing, audit
 * Viewport Width: 1440
 * Inserter: no
 * Description: Deep green-black footer: the Field Notes signup slot, studio address and hours, and the page links.
 */
?>
<!-- wp:group {"className":"nb-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull nb-footer"><!-- wp:group {"className":"nb-in nb-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in nb-footer__grid"><!-- wp:group {"className":"nb-footer__col nb-footer__col--news","layout":{"type":"default"}} -->
<div class="wp-block-group nb-footer__col nb-footer__col--news"><!-- wp:heading {"level":2,"className":"nb-footer__h nb-footer__h--news"} -->
<h2 class="wp-block-heading nb-footer__h nb-footer__h--news"><?php echo esc_html( nobasu_growth_t( 'f_news_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nb-footer__p"} -->
<p class="nb-footer__p"><?php echo esc_html( nobasu_growth_t( 'f_news_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => nobasu_growth_t( 'email' ),
	'label'   => nobasu_growth_t( 'forms_email' ),
	'submit'  => nobasu_growth_t( 'forms_subscribe' ),
	'notice'  => nobasu_growth_t( 'forms_mail_notice' ),
	'subject' => nobasu_growth_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group nb-footer__col"><!-- wp:paragraph {"className":"nb-footer__h"} -->
<p class="nb-footer__h"><?php echo esc_html( nobasu_growth_t( 'f_addr_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nb-footer__p"} -->
<p class="nb-footer__p"><?php echo esc_html( nobasu_growth_t( 'f_addr_1' ) ); ?><br><?php echo esc_html( nobasu_growth_t( 'f_addr_2' ) ); ?><br><?php echo esc_html( nobasu_growth_t( 'f_addr_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nb-footer__h"} -->
<p class="nb-footer__h"><?php echo esc_html( nobasu_growth_t( 'f_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nb-footer__p"} -->
<p class="nb-footer__p"><?php echo esc_html( nobasu_growth_t( 'f_hours_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nb-footer__p"} -->
<p class="nb-footer__p"><a href="mailto:<?php echo esc_attr( nobasu_growth_t( 'email' ) ); ?>"><?php echo esc_html( nobasu_growth_t( 'email' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group nb-footer__col"><!-- wp:paragraph {"className":"nb-footer__h"} -->
<p class="nb-footer__h"><?php echo esc_html( nobasu_growth_t( 'f_links_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nb-footer__p"} -->
<p class="nb-footer__p"><a href="<?php echo nobasu_growth_url( '/about/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'nav_about' ) ); ?></a> · <a href="<?php echo nobasu_growth_url( '/audit/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'nav_audit_page' ) ); ?></a> · <a href="<?php echo nobasu_growth_url( '/briefs/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'nav_briefs' ) ); ?></a> · <a href="<?php echo nobasu_growth_url( '/fees/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'nav_fees' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nb-footer__p"} -->
<p class="nb-footer__p"><a href="<?php echo nobasu_growth_url( '/news/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'nav_news' ) ); ?></a> · <a href="<?php echo nobasu_growth_url( '/newsletter/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'nav_newsletter' ) ); ?></a> · <a href="<?php echo nobasu_growth_url( '/contact/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nb-footer__p"} -->
<p class="nb-footer__p"><a href="<?php echo nobasu_growth_url( '/privacy/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'nav_privacy' ) ); ?></a> · <a href="<?php echo nobasu_growth_url( '/terms/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'nav_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-in nb-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in nb-footer__bar"><!-- wp:paragraph {"className":"nb-footer__copy"} -->
<p class="nb-footer__copy"><?php echo esc_html( nobasu_growth_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->