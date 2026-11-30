<?php
/**
 * Title: Footer: address, links and languages
 * Slug: moku-floors/footer-main
 * Categories: moku-floors
 * Keywords: flooring, showroom
 * Viewport Width: 1440
 * Inserter: no
 * Description: Dark footer with address, hours, three link columns, languages and the fixed visit tab.
 */
?>
<!-- wp:group {"align":"full","className":"mk-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mk-footer"><!-- wp:group {"className":"mk-footer__in","layout":{"type":"default"}} -->
<div class="wp-block-group mk-footer__in"><!-- wp:group {"className":"mk-footer__id","layout":{"type":"default"}} -->
<div class="wp-block-group mk-footer__id"><!-- wp:html -->
<a class="mk-brand mk-brand--light" href="<?php echo moku_floors_url( '/' ); ?>" aria-label="<?php echo moku_floors_a( 'wm_label' ); ?>"><svg class="mk-mark" viewBox="0 0 22 17" width="22" height="17" aria-hidden="true" focusable="false"><rect x="0" y="0" width="22" height="4" fill="currentColor"/><rect x="6" y="6.5" width="16" height="4" fill="currentColor"/><rect x="0" y="13" width="22" height="4" fill="currentColor"/></svg><span class="mk-brand__txt"><span class="mk-brand__name">MOKU</span><span class="mk-brand__sub">FLOORS</span></span></a>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"mk-footer__addr"} -->
<p class="mk-footer__addr"><?php echo esc_html( moku_floors_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-footer__hours"} -->
<p class="mk-footer__hours"><?php echo esc_html( moku_floors_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-footer__hours"} -->
<p class="mk-footer__hours"><?php echo esc_html( moku_floors_t( 'f_contact' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group mk-footer__col"><!-- wp:paragraph {"className":"mk-footer__h"} -->
<p class="mk-footer__h"><?php echo esc_html( moku_floors_t( 'f_h1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="mk-flist"><li><a href="<?php echo moku_floors_url( '/species/' ); ?>"><?php echo esc_html( moku_floors_t( 'f_species' ) ); ?></a></li><li><a href="<?php echo moku_floors_url( '/visit/' ); ?>"><?php echo esc_html( moku_floors_t( 'f_visit' ) ); ?></a></li><li><a href="<?php echo moku_floors_url( '/measure/' ); ?>"><?php echo esc_html( moku_floors_t( 'f_measure' ) ); ?></a></li><li><a href="<?php echo moku_floors_url( '/fitting/' ); ?>"><?php echo esc_html( moku_floors_t( 'f_fitting' ) ); ?></a></li><li><a href="<?php echo moku_floors_url( '/rooms/' ); ?>"><?php echo esc_html( moku_floors_t( 'f_rooms' ) ); ?></a></li><li><a href="<?php echo moku_floors_url( '/prices/' ); ?>"><?php echo esc_html( moku_floors_t( 'f_prices' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group mk-footer__col"><!-- wp:paragraph {"className":"mk-footer__h"} -->
<p class="mk-footer__h"><?php echo esc_html( moku_floors_t( 'f_h2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="mk-flist"><li><a href="<?php echo moku_floors_url( '/about/' ); ?>"><?php echo esc_html( moku_floors_t( 'f_about' ) ); ?></a></li><li><a href="<?php echo moku_floors_url( '/news/' ); ?>"><?php echo esc_html( moku_floors_t( 'f_journal' ) ); ?></a></li><li><a href="<?php echo moku_floors_url( '/care/' ); ?>"><?php echo esc_html( moku_floors_t( 'f_care' ) ); ?></a></li><li><a href="<?php echo moku_floors_url( '/newsletter/' ); ?>"><?php echo esc_html( moku_floors_t( 'f_notes' ) ); ?></a></li><li><a href="<?php echo moku_floors_url( '/contact/' ); ?>"><?php echo esc_html( moku_floors_t( 'f_contact_l' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group mk-footer__col"><!-- wp:paragraph {"className":"mk-footer__h"} -->
<p class="mk-footer__h"><?php echo esc_html( moku_floors_t( 'f_h3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-footer__langs"} -->
<p class="mk-footer__langs"><?php echo esc_html( moku_floors_t( 'f_langs' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-footer__legal","layout":{"type":"default"}} -->
<div class="wp-block-group mk-footer__legal"><!-- wp:paragraph {"className":"mk-footer__copy"} -->
<p class="mk-footer__copy"><?php echo esc_html( moku_floors_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<a class="mk-tab" href="<?php echo moku_floors_url( '/visit/#book' ); ?>"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><rect x="4" y="3" width="16" height="18" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M12 3v18M4 12h16M18 6.5l2.5-2.5M20.5 8.5h2" fill="none" stroke="currentColor" stroke-width="1.5"/></svg><span><?php echo esc_html( moku_floors_t( 'cta_tab' ) ); ?></span></a>
<!-- /wp:html -->
