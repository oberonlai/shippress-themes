<?php
/**
 * Title: Footer: newsletter, address and links on night
 * Slug: toki-workshops/footer-main
 * Categories: toki-workshops
 * Keywords: footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: Night footer with a vermilion hairline, the waitlist signup, studio address, office hours and the page links.
 */
?>
<!-- wp:group {"className":"tk-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tk-footer"><!-- wp:group {"className":"tk-wide tk-footer__rule","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-footer__rule"></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-wide tk-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-footer__grid"><!-- wp:group {"className":"tk-footer__col tk-footer__col--news","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer__col tk-footer__col--news"><!-- wp:heading {"className":"tk-footer__h tk-footer__h--news"} -->
<h2 class="wp-block-heading tk-footer__h tk-footer__h--news"><?php echo esc_html( toki_workshops_t( 'f_news_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-footer__p"} -->
<p class="tk-footer__p"><?php echo esc_html( toki_workshops_t( 'f_news_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => toki_workshops_t( 'email' ),
	'label'   => toki_workshops_t( 'forms_email' ),
	'submit'  => toki_workshops_t( 'forms_subscribe' ),
	'notice'  => toki_workshops_t( 'forms_mail_notice' ),
	'subject' => toki_workshops_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer__col"><!-- wp:paragraph {"className":"tk-footer__h"} -->
<p class="tk-footer__h"><?php echo esc_html( toki_workshops_t( 'f_addr_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-footer__p"} -->
<p class="tk-footer__p"><?php echo esc_html( toki_workshops_t( 'f_addr_1' ) ); ?><br><?php echo esc_html( toki_workshops_t( 'f_addr_2' ) ); ?><br><?php echo esc_html( toki_workshops_t( 'f_addr_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-footer__h"} -->
<p class="tk-footer__h"><?php echo esc_html( toki_workshops_t( 'f_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-footer__p"} -->
<p class="tk-footer__p"><?php echo esc_html( toki_workshops_t( 'f_hours_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-footer__p"} -->
<p class="tk-footer__p"><?php echo esc_html( toki_workshops_t( 'f_hours_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-footer__p"} -->
<p class="tk-footer__p"><a href="mailto:<?php echo esc_attr( toki_workshops_t( 'email' ) ); ?>"><?php echo esc_html( toki_workshops_t( 'email' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer__col"><!-- wp:paragraph {"className":"tk-footer__h"} -->
<p class="tk-footer__h"><?php echo esc_html( toki_workshops_t( 'f_links_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-footer__p"} -->
<p class="tk-footer__p"><a href="<?php echo toki_workshops_url( '/about/' ); ?>"><?php echo esc_html( toki_workshops_t( 'nav_about' ) ); ?></a> · <a href="<?php echo toki_workshops_url( '/series/' ); ?>"><?php echo esc_html( toki_workshops_t( 'nav_series' ) ); ?></a> · <a href="<?php echo toki_workshops_url( '/facilitators/' ); ?>"><?php echo esc_html( toki_workshops_t( 'nav_fac' ) ); ?></a> · <a href="<?php echo toki_workshops_url( '/news/' ); ?>"><?php echo esc_html( toki_workshops_t( 'nav_news' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-footer__p"} -->
<p class="tk-footer__p"><a href="<?php echo toki_workshops_url( '/newsletter/' ); ?>"><?php echo esc_html( toki_workshops_t( 'nav_newsletter' ) ); ?></a> · <a href="<?php echo toki_workshops_url( '/contact/' ); ?>"><?php echo esc_html( toki_workshops_t( 'nav_contact' ) ); ?></a> · <a href="<?php echo toki_workshops_url( '/privacy/' ); ?>"><?php echo esc_html( toki_workshops_t( 'nav_privacy' ) ); ?></a> · <a href="<?php echo toki_workshops_url( '/terms/' ); ?>"><?php echo esc_html( toki_workshops_t( 'nav_terms' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-footer__p"} -->
<p class="tk-footer__p"><a href="<?php echo toki_workshops_url( '/enrol/' ); ?>"><?php echo esc_html( toki_workshops_t( 'nav_enrol' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-wide tk-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-footer__bar"><!-- wp:paragraph {"className":"tk-footer__copy"} -->
<p class="tk-footer__copy"><?php echo esc_html( toki_workshops_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
