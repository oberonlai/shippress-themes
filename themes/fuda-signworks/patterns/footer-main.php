<?php
/**
 * Title: Footer: four columns on ink
 * Slug: fuda-signworks/footer-main
 * Categories: fuda-signworks
 * Keywords: signage, footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: Ink footer with the studio line, workshop address, hours and contact details.
 */
?>
<!-- wp:group {"className":"fs-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fs-footer"><!-- wp:group {"className":"fs-in fs-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-footer__grid"><!-- wp:group {"className":"fs-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group fs-footer__col"><!-- wp:paragraph {"className":"fs-footer__h fs-footer__h--brand"} -->
<p class="fs-footer__h fs-footer__h--brand"><?php echo esc_html( fuda_signworks_t( 'f_about_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-footer__p"} -->
<p class="fs-footer__p"><?php echo esc_html( fuda_signworks_t( 'f_about' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group fs-footer__col"><!-- wp:paragraph {"className":"fs-footer__h"} -->
<p class="fs-footer__h"><?php echo esc_html( fuda_signworks_t( 'f_visit_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-footer__p"} -->
<p class="fs-footer__p"><?php echo esc_html( fuda_signworks_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group fs-footer__col"><!-- wp:paragraph {"className":"fs-footer__h"} -->
<p class="fs-footer__h"><?php echo esc_html( fuda_signworks_t( 'f_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-footer__p"} -->
<p class="fs-footer__p"><?php echo esc_html( fuda_signworks_t( 'f_hours_shop' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-footer__p"} -->
<p class="fs-footer__p"><?php echo esc_html( fuda_signworks_t( 'f_hours_visit' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-footer__p"} -->
<p class="fs-footer__p"><?php echo esc_html( fuda_signworks_t( 'f_hours_reply' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group fs-footer__col"><!-- wp:paragraph {"className":"fs-footer__h"} -->
<p class="fs-footer__h"><?php echo esc_html( fuda_signworks_t( 'f_contact_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-footer__p"} -->
<p class="fs-footer__p"><a href="<?php echo esc_url( fuda_signworks_t( 'f_phone_href' ) ); ?>"><?php echo esc_html( fuda_signworks_t( 'f_phone' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-footer__p"} -->
<p class="fs-footer__p"><a href="mailto:<?php echo esc_attr( fuda_signworks_t( 'f_email' ) ); ?>"><?php echo esc_html( fuda_signworks_t( 'f_email' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-footer__p"} -->
<p class="fs-footer__p"><a href="<?php echo fuda_signworks_url( '/survey-visit/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'nav_survey' ) ); ?></a> · <a href="<?php echo fuda_signworks_url( '/sites/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'nav_sites' ) ); ?></a> · <a href="<?php echo fuda_signworks_url( '/services/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'nav_services' ) ); ?></a> · <a href="<?php echo fuda_signworks_url( '/team/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'nav_team' ) ); ?></a> · <a href="<?php echo fuda_signworks_url( '/process/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'nav_process' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-footer__p"} -->
<p class="fs-footer__p"><a href="<?php echo fuda_signworks_url( '/about/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'nav_about' ) ); ?></a> · <a href="<?php echo fuda_signworks_url( '/notes/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'nav_notes' ) ); ?></a> · <a href="<?php echo fuda_signworks_url( '/newsletter/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'nav_diary' ) ); ?></a> · <a href="<?php echo fuda_signworks_url( '/contact/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-footer__p"} -->
<p class="fs-footer__p"><a href="<?php echo fuda_signworks_url( '/privacy/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'nav_privacy' ) ); ?></a> · <a href="<?php echo fuda_signworks_url( '/terms/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'nav_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-in fs-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-footer__bar"><!-- wp:paragraph {"className":"fs-footer__p fs-footer__copy"} -->
<p class="fs-footer__p fs-footer__copy"><?php echo esc_html( fuda_signworks_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
