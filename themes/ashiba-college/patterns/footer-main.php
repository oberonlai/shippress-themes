<?php
/**
 * Title: Footer: four columns on charcoal
 * Slug: ashiba-college/footer-main
 * Categories: ashiba-college
 * Keywords: scaffolding, training, working at height
 * Viewport Width: 1440
 * Inserter: no
 * Description: Charcoal footer with the college address, hours, links and contact details.
 */
?>
<!-- wp:group {"className":"ac-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ac-footer"><!-- wp:group {"className":"ac-in ac-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-footer__grid"><!-- wp:group {"className":"ac-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ac-footer__col"><!-- wp:paragraph {"className":"ac-footer__brand"} -->
<p class="ac-footer__brand"><?php echo esc_html( ashiba_college_t( 'wm_name' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><?php echo esc_html( ashiba_college_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><?php echo esc_html( ashiba_college_t( 'f_bus' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ac-footer__col"><!-- wp:paragraph {"className":"ac-footer__h"} -->
<p class="ac-footer__h"><?php echo esc_html( ashiba_college_t( 'f_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><?php echo esc_html( ashiba_college_t( 'f_hours_ground' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><?php echo esc_html( ashiba_college_t( 'f_hours_office' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><?php echo esc_html( ashiba_college_t( 'f_hours_closed' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ac-footer__col"><!-- wp:paragraph {"className":"ac-footer__h"} -->
<p class="ac-footer__h"><?php echo esc_html( ashiba_college_t( 'f_links_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><a href="<?php echo ashiba_college_url( '/news/' ); ?>"><?php echo esc_html( ashiba_college_t( 'nav_news' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><a href="<?php echo ashiba_college_url( '/newsletter/' ); ?>"><?php echo esc_html( ashiba_college_t( 'nav_newsletter' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><a href="<?php echo ashiba_college_url( '/instructors/' ); ?>"><?php echo esc_html( ashiba_college_t( 'nav_instructors' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><a href="<?php echo ashiba_college_url( '/stories/' ); ?>"><?php echo esc_html( ashiba_college_t( 'nav_stories' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><a href="<?php echo ashiba_college_url( '/tickets/' ); ?>"><?php echo esc_html( ashiba_college_t( 'nav_tickets_renew' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ac-footer__col"><!-- wp:paragraph {"className":"ac-footer__h"} -->
<p class="ac-footer__h"><?php echo esc_html( ashiba_college_t( 'f_contact_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><a href="tel:<?php echo esc_attr( ashiba_college_t( 'tel_raw' ) ); ?>"><?php echo esc_html( ashiba_college_t( 'f_phone' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><a href="mailto:<?php echo esc_attr( ashiba_college_t( 'f_office_mail' ) ); ?>"><?php echo esc_html( ashiba_college_t( 'f_office_mail' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-footer__p"} -->
<p class="ac-footer__p"><a href="mailto:<?php echo esc_attr( ashiba_college_t( 'f_book_mail' ) ); ?>"><?php echo esc_html( ashiba_college_t( 'f_book_mail' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-in ac-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-footer__bar"><!-- wp:paragraph {"className":"ac-footer__p ac-footer__copy"} -->
<p class="ac-footer__p ac-footer__copy"><?php echo esc_html( ashiba_college_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
