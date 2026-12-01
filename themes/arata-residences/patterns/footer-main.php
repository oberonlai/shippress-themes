<?php
/**
 * Title: Footer: four columns on deep navy-black
 * Slug: arata-residences/footer-main
 * Categories: arata-residences
 * Keywords: hotel, crew, extended stay, footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: Deep footer with the hotel line, address and bus times, desk hours, the house links and contact details.
 */
?>
<!-- wp:group {"className":"ar-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ar-footer"><!-- wp:group {"className":"ar-in ar-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-footer__grid"><!-- wp:group {"className":"ar-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ar-footer__col"><!-- wp:paragraph {"className":"ar-footer__h ar-footer__h--brand"} -->
<p class="ar-footer__h ar-footer__h--brand"><?php echo esc_html( arata_residences_t( 'f_about_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-footer__p"} -->
<p class="ar-footer__p"><?php echo esc_html( arata_residences_t( 'f_about' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ar-footer__col"><!-- wp:paragraph {"className":"ar-footer__h"} -->
<p class="ar-footer__h"><?php echo esc_html( arata_residences_t( 'f_visit_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-footer__p"} -->
<p class="ar-footer__p"><?php echo esc_html( arata_residences_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-footer__p"} -->
<p class="ar-footer__p"><?php echo esc_html( arata_residences_t( 'f_bus' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ar-footer__col"><!-- wp:paragraph {"className":"ar-footer__h"} -->
<p class="ar-footer__h"><?php echo esc_html( arata_residences_t( 'f_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-footer__p"} -->
<p class="ar-footer__p"><?php echo esc_html( arata_residences_t( 'f_hours_night' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-footer__p"} -->
<p class="ar-footer__p"><?php echo esc_html( arata_residences_t( 'f_hours_book' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-footer__p"} -->
<p class="ar-footer__p"><?php echo esc_html( arata_residences_t( 'f_hours_bf' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group ar-footer__col"><!-- wp:paragraph {"className":"ar-footer__h"} -->
<p class="ar-footer__h"><?php echo esc_html( arata_residences_t( 'f_contact_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-footer__p"} -->
<p class="ar-footer__p"><a href="<?php echo esc_url( arata_residences_t( 'tel_href' ) ); ?>"><?php echo esc_html( arata_residences_t( 'f_phone' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-footer__p"} -->
<p class="ar-footer__p"><a href="mailto:<?php echo esc_attr( arata_residences_t( 'f_email' ) ); ?>"><?php echo esc_html( arata_residences_t( 'f_email' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-footer__p"} -->
<p class="ar-footer__p"><a href="<?php echo arata_residences_url( '/about/' ); ?>"><?php echo esc_html( arata_residences_t( 'nav_about' ) ); ?></a> · <a href="<?php echo arata_residences_url( '/amenities/' ); ?>"><?php echo esc_html( arata_residences_t( 'nav_amenities' ) ); ?></a> · <a href="<?php echo arata_residences_url( '/crew-bookings/' ); ?>"><?php echo esc_html( arata_residences_t( 'nav_bookings' ) ); ?></a> · <a href="<?php echo arata_residences_url( '/stories/' ); ?>"><?php echo esc_html( arata_residences_t( 'nav_stories' ) ); ?></a> · <a href="<?php echo arata_residences_url( '/team/' ); ?>"><?php echo esc_html( arata_residences_t( 'nav_team' ) ); ?></a> · <a href="<?php echo arata_residences_url( '/house-rules/' ); ?>"><?php echo esc_html( arata_residences_t( 'nav_house' ) ); ?></a> · <a href="<?php echo arata_residences_url( '/newsletter/' ); ?>"><?php echo esc_html( arata_residences_t( 'nav_newsletter' ) ); ?></a> · <a href="<?php echo arata_residences_url( '/news/' ); ?>"><?php echo esc_html( arata_residences_t( 'nav_notes' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-in ar-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-footer__bar"><!-- wp:paragraph {"className":"ar-footer__p ar-footer__copy"} -->
<p class="ar-footer__p ar-footer__copy"><?php echo esc_html( arata_residences_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
