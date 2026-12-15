<?php
/**
 * Title: Page: booking
 * Slug: hatsugen-studio/page-booking
 * Categories: hatsugen-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Booking: large slot bar, contact form slot with mailto fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-sec hs-sec--ink hs-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-sec hs-sec--ink hs-phead"><!-- wp:group {"className":"hs-in hs-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in hs-phead__in"><!-- wp:group {"className":"hs-rail hs-rail--mini","layout":{"type":"default"}} -->
<div class="wp-block-group hs-rail hs-rail--mini"><!-- wp:html -->
<a class="hs-rail__nav" href="/faq/"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M5 15l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg><span><?php echo esc_html( hatsugen_studio_t( 'pg_faq' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"hs-rail__date"} -->
<p class="hs-rail__date"><?php echo esc_html( hatsugen_studio_t( 'pg_booking' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hs-rail__n"} -->
<p class="hs-rail__n">17</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<span class="hs-rail__dots" aria-hidden="true"><i></i><i></i></span>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"hs-rail__n"} -->
<p class="hs-rail__n">30</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<a class="hs-rail__nav" href="/newsletter/"><span><?php echo esc_html( hatsugen_studio_t( 'pg_newsletter' ) ); ?></span><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M5 9l7 7 7-7" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hs-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group hs-phead__text"><!-- wp:paragraph {"className":"hs-eyebrow"} -->
<p class="hs-eyebrow"><?php echo esc_html( hatsugen_studio_t( 'p_booking_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"hs-h1 hs-h1--page"} -->
<h1 class="wp-block-heading hs-h1 hs-h1--page"><?php echo esc_html( hatsugen_studio_t( 'p_booking_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-lead hs-phead__lead"} -->
<p class="hs-lead hs-phead__lead"><?php echo esc_html( hatsugen_studio_t( 'p_booking_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"hs-sec hs-sec--ink hs-sec--book hs-sec--bookpage","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-sec hs-sec--ink hs-sec--book hs-sec--bookpage"><!-- wp:group {"className":"hs-in hs-book","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in hs-book"><!-- wp:group {"className":"hs-book__l","layout":{"type":"default"}} -->
<div class="wp-block-group hs-book__l"><!-- wp:html -->
<a class="hs-slot hs-slot--large" href="#booking-form"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'cta_book' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:heading {"level":3,"className":"hs-sub-h"} -->
<h3 class="wp-block-heading hs-sub-h"><?php echo esc_html( hatsugen_studio_t( 'p_booking_1_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-prose hs-prose--dark"} -->
<p class="hs-prose hs-prose--dark"><?php echo esc_html( hatsugen_studio_t( 'p_booking_1_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"hs-sub-h"} -->
<h3 class="wp-block-heading hs-sub-h"><?php echo esc_html( hatsugen_studio_t( 'p_booking_2_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-prose hs-prose--dark"} -->
<p class="hs-prose hs-prose--dark"><?php echo esc_html( hatsugen_studio_t( 'p_booking_2_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"hs-sub-h"} -->
<h3 class="wp-block-heading hs-sub-h"><?php echo esc_html( hatsugen_studio_t( 'p_booking_3_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-prose hs-prose--dark"} -->
<p class="hs-prose hs-prose--dark"><?php echo esc_html( hatsugen_studio_t( 'p_booking_3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"anchor":"booking-form","className":"hs-book__r","layout":{"type":"default"}} -->
<div class="wp-block-group hs-book__r" id="booking-form"><!-- wp:heading {"className":"hs-book__nt"} -->
<h2 class="wp-block-heading hs-book__nt"><?php echo esc_html( hatsugen_studio_t( 'book_form_h' ) ); ?></h2>
<!-- /wp:heading -->
<?php
ob_start(); ?>
<!-- wp:buttons {"className":"hs-btns"} -->
<div class="wp-block-buttons hs-btns"><!-- wp:button {"className":"hs-btn hs-btn--paper"} -->
<div class="wp-block-button hs-btn hs-btn--paper"><a class="wp-block-button__link wp-element-button" href="mailto:studio@hatsugen-studio.example?subject=<?php echo rawurlencode( hatsugen_studio_t( 'forms_booking_subject' ) ); ?>"><?php echo esc_html( hatsugen_studio_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?>
<!-- wp:group {"className":"hs-facts","layout":{"type":"default"}} -->
<div class="wp-block-group hs-facts"><!-- wp:paragraph {"className":"hs-facts__h"} -->
<p class="hs-facts__h"><?php echo esc_html( hatsugen_studio_t( 'foot_studio_h' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hs-facts__p"} -->
<p class="hs-facts__p"><?php echo esc_html( hatsugen_studio_t( 'foot_studio' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hs-facts__h"} -->
<p class="hs-facts__h"><?php echo esc_html( hatsugen_studio_t( 'foot_hours_h' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hs-facts__p"} -->
<p class="hs-facts__p"><?php echo esc_html( hatsugen_studio_t( 'foot_hours1' ) ); ?><br><?php echo esc_html( hatsugen_studio_t( 'foot_hours2' ) ); ?><br><?php echo esc_html( hatsugen_studio_t( 'foot_hours3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
