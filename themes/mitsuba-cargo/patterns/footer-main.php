<?php
/**
 * Title: Footer: four columns on white with one pill
 * Slug: mitsuba-cargo/footer-main
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: White footer with a hairline top: wordmark and address with the pill, the pages, the legal links and the opening hours.
 */
?>
<!-- wp:group {"className":"mc-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mc-footer"><!-- wp:group {"className":"mc-in mc-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in mc-footer__grid"><!-- wp:group {"className":"mc-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group mc-footer__col"><!-- wp:paragraph {"className":"mc-footer__brand"} -->
<p class="mc-footer__brand"><?php echo esc_html( mitsuba_cargo_t( 'wm_name' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-footer__p"} -->
<p class="mc-footer__p"><?php echo esc_html( mitsuba_cargo_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-footer__p"} -->
<p class="mc-footer__p"><?php echo esc_html( mitsuba_cargo_t( 'f_contact' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill"} -->
<div class="wp-block-button mc-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo mitsuba_cargo_url( '/#reserve' ); ?>"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group mc-footer__col"><!-- wp:paragraph {"className":"mc-footer__h"} -->
<p class="mc-footer__h"><?php echo esc_html( mitsuba_cargo_t( 'f_pages_h' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-footer__links"} -->
<p class="mc-footer__links"><a href="<?php echo mitsuba_cargo_url( '/about/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'nav_about' ) ); ?></a><br><a href="<?php echo mitsuba_cargo_url( '/the-bike/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'nav_bike' ) ); ?></a><br><a href="<?php echo mitsuba_cargo_url( '/reserve/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'nav_reserve' ) ); ?></a><br><a href="<?php echo mitsuba_cargo_url( '/journal/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'nav_journal' ) ); ?></a><br><a href="<?php echo mitsuba_cargo_url( '/waitlist/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'nav_waitlist' ) ); ?></a><br><a href="<?php echo mitsuba_cargo_url( '/contact/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group mc-footer__col"><!-- wp:paragraph {"className":"mc-footer__h"} -->
<p class="mc-footer__h"><?php echo esc_html( mitsuba_cargo_t( 'f_legal_h' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-footer__links"} -->
<p class="mc-footer__links"><a href="<?php echo mitsuba_cargo_url( '/privacy/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'nav_privacy' ) ); ?></a><br><a href="<?php echo mitsuba_cargo_url( '/terms/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'nav_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group mc-footer__col"><!-- wp:paragraph {"className":"mc-footer__h"} -->
<p class="mc-footer__h"><?php echo esc_html( mitsuba_cargo_t( 'f_hours_h' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-footer__p"} -->
<p class="mc-footer__p"><?php echo esc_html( mitsuba_cargo_t( 'f_hours1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-footer__p"} -->
<p class="mc-footer__p"><?php echo esc_html( mitsuba_cargo_t( 'f_hours2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-footer__p"} -->
<p class="mc-footer__p"><?php echo esc_html( mitsuba_cargo_t( 'f_hours3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-in mc-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in mc-footer__bar"><!-- wp:paragraph {"className":"mc-footer__copy"} -->
<p class="mc-footer__copy"><?php echo esc_html( mitsuba_cargo_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
