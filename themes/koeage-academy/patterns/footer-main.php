<?php
/**
 * Title: Footer: studio details, links and Rehearsal Notes on deep celadon
 * Slug: koeage-academy/footer-main
 * Categories: koeage-academy
 * Keywords: footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: Deep footer: wordmark, address, studio hours, phone and email, two link columns and the Rehearsal Notes newsletter slot on the dark tokens.
 */
?>
<!-- wp:group {"className":"ka-footer ka-dark","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ka-footer ka-dark"><!-- wp:group {"className":"ka-wrap ka-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-footer__grid"><!-- wp:group {"className":"ka-footer__col ka-footer__col--id","layout":{"type":"default"}} -->
<div class="wp-block-group ka-footer__col ka-footer__col--id"><!-- wp:paragraph {"className":"ka-footer__brand"} -->
<p class="ka-footer__brand">Koeage Academy</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ka-footer__p"} -->
<p class="ka-footer__p"><?php echo esc_html( koeage_academy_t( 'f_addr_1' ) ); ?><br><?php echo esc_html( koeage_academy_t( 'f_addr_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ka-footer__p"} -->
<p class="ka-footer__p"><?php echo esc_html( koeage_academy_t( 'f_hours_1' ) ); ?><br><?php echo esc_html( koeage_academy_t( 'f_hours_2' ) ); ?><br><?php echo esc_html( koeage_academy_t( 'f_hours_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ka-footer__p"} -->
<p class="ka-footer__p"><?php echo esc_html( koeage_academy_t( 'phone' ) ); ?><br><a href="mailto:<?php echo esc_attr( koeage_academy_t( 'email_hello' ) ); ?>"><?php echo esc_html( koeage_academy_t( 'email_hello' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ka-footer__col"><!-- wp:paragraph {"className":"ka-footer__h"} -->
<p class="ka-footer__h"><?php echo esc_html( koeage_academy_t( 'f_learn_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="ka-footer__list"><li><a href="<?php echo koeage_academy_url( '/program/' ); ?>"><?php echo esc_html( koeage_academy_t( 'nav_program' ) ); ?></a></li><li><a href="<?php echo koeage_academy_url( '/method/' ); ?>"><?php echo esc_html( koeage_academy_t( 'nav_method' ) ); ?></a></li><li><a href="<?php echo koeage_academy_url( '/fees/' ); ?>"><?php echo esc_html( koeage_academy_t( 'nav_fees' ) ); ?></a></li><li><a href="<?php echo koeage_academy_url( '/coaches/' ); ?>"><?php echo esc_html( koeage_academy_t( 'nav_coaches' ) ); ?></a></li><li><a href="<?php echo koeage_academy_url( '/talks/' ); ?>"><?php echo esc_html( koeage_academy_t( 'nav_talks' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ka-footer__col"><!-- wp:paragraph {"className":"ka-footer__h"} -->
<p class="ka-footer__h"><?php echo esc_html( koeage_academy_t( 'f_studio_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="ka-footer__list"><li><a href="<?php echo koeage_academy_url( '/studio/' ); ?>"><?php echo esc_html( koeage_academy_t( 'nav_studio' ) ); ?></a></li><li><a href="<?php echo koeage_academy_url( '/faq/' ); ?>"><?php echo esc_html( koeage_academy_t( 'nav_faq' ) ); ?></a></li><li><a href="<?php echo koeage_academy_url( '/journal/' ); ?>"><?php echo esc_html( koeage_academy_t( 'nav_journal' ) ); ?></a></li><li><a href="<?php echo koeage_academy_url( '/about/' ); ?>"><?php echo esc_html( koeage_academy_t( 'nav_about' ) ); ?></a></li><li><a href="<?php echo koeage_academy_url( '/contact/' ); ?>"><?php echo esc_html( koeage_academy_t( 'nav_contact' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-footer__col ka-footer__col--news","layout":{"type":"default"}} -->
<div class="wp-block-group ka-footer__col ka-footer__col--news"><!-- wp:paragraph {"className":"ka-footer__h"} -->
<p class="ka-footer__h"><?php echo esc_html( koeage_academy_t( 'newsletter_title' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ka-footer__p"} -->
<p class="ka-footer__p"><?php echo esc_html( koeage_academy_t( 'newsletter_lead' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => koeage_academy_t( 'email_hello' ),
	'label'   => koeage_academy_t( 'forms_email' ),
	'submit'  => koeage_academy_t( 'forms_subscribe' ),
	'notice'  => koeage_academy_t( 'forms_mail_notice' ),
	'subject' => koeage_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-wrap ka-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-footer__bar"><!-- wp:paragraph {"className":"ka-footer__copy"} -->
<p class="ka-footer__copy"><?php echo esc_html( koeage_academy_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
