<?php
/**
 * Title: Page: Booking
 * Slug: genko-coach/page-booking
 * Categories: genko-coach
 * Keywords: booking
 * Viewport Width: 1440
 * Description: What happens in the draft call, the contact form slot with a mailto fallback, and the studio details.
 */
?>
<!-- wp:group {"className":"gk-wrap gk-pageblock","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap gk-pageblock"><!-- wp:heading {"level":2,"className":"gk-h2"} -->
<h2 class="wp-block-heading gk-h2"><?php echo esc_html( genko_coach_t( 'booking_h1' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'booking_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gk-sec gk-pageform","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull gk-sec gk-pageform"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap"><?php
ob_start(); ?>
<!-- wp:buttons {"className":"gk-btns"} -->
<div class="wp-block-buttons gk-btns"><!-- wp:button {"className":"gk-btn gk-btn--ink"} -->
<div class="wp-block-button gk-btn gk-btn--ink"><a class="wp-block-button__link wp-element-button" href="mailto:hello@genko-coach.example?subject=<?php echo rawurlencode( genko_coach_t( 'forms_booking_subject' ) ); ?>"><?php echo esc_html( genko_coach_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-wrap gk-pageblock","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap gk-pageblock"><!-- wp:heading {"level":2,"className":"gk-h2"} -->
<h2 class="wp-block-heading gk-h2"><?php echo esc_html( genko_coach_t( 'booking_h2' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'booking_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
