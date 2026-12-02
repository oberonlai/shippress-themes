<?php
/**
 * Title: Footer: ink band with address, hours and links
 * Slug: kurashi-clinic/footer-main
 * Categories: kurashi-clinic
 * Keywords: clinic, footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: A two-tone half rule over an ink footer: wordmark and address, opening hours, page links and phone and emails.
 */
?>
<!-- wp:group {"className":"kc-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kc-footer"><!-- wp:html -->
<div class="kc-half" aria-hidden="true"><span class="kc-half__l"></span><span class="kc-half__r"></span></div>
<div class="kc-footer__in"><div><p class="kc-footer__name"><?php echo esc_html( kurashi_clinic_t( 'wm_name' ) ); ?></p><p><?php echo esc_html( kurashi_clinic_t( 'ft_address' ) ); ?></p></div><div><h2><?php echo esc_html( kurashi_clinic_t( 'ft_hours_h' ) ); ?></h2><p><?php echo esc_html( kurashi_clinic_t( 'ft_hours_1' ) ); ?></p><p><?php echo esc_html( kurashi_clinic_t( 'ft_hours_2' ) ); ?></p><p><?php echo esc_html( kurashi_clinic_t( 'ft_hours_3' ) ); ?></p></div><div><h2><?php echo esc_html( kurashi_clinic_t( 'ft_links_h' ) ); ?></h2><ul><li><a href="<?php echo kurashi_clinic_url( '/news/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ft_news' ) ); ?></a></li><li><a href="<?php echo kurashi_clinic_url( '/newsletter/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ft_newsletter' ) ); ?></a></li><li><a href="<?php echo kurashi_clinic_url( '/contact/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ft_contact' ) ); ?></a></li><li><a href="<?php echo kurashi_clinic_url( '/book/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ft_book' ) ); ?></a></li><li><a href="<?php echo kurashi_clinic_url( '/privacy/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ft_privacy' ) ); ?></a></li></ul></div><div><h2><?php echo esc_html( kurashi_clinic_t( 'ft_reach_h' ) ); ?></h2><p><?php echo esc_html( kurashi_clinic_t( 'ft_phone' ) ); ?></p><p><a href="mailto:hello@kurashi-clinic.example">hello@kurashi-clinic.example</a></p><p><a href="mailto:book@kurashi-clinic.example">book@kurashi-clinic.example</a></p></div></div>
<p class="kc-footer__copy"><?php echo esc_html( kurashi_clinic_t( 'ft_copy' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group -->
