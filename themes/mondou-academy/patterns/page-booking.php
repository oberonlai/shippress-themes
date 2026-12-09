<?php
/**
 * Title: Page: booking
 * Slug: mondou-academy/page-booking
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Field head, a large seat wall with legend on ink, then the booking form slot with a mailto fallback and two text rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mo-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-pagehead"><!-- wp:group {"className":"mo-in mo-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-pagehead__in"><!-- wp:paragraph {"className":"mo-eyebrow"} -->
<p class="mo-eyebrow"><?php echo esc_html( mondou_academy_t( 'ph_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"x-large","className":"mo-btitle mo-btitle--page"} -->
<h1 class="wp-block-heading mo-btitle mo-btitle--page has-x-large-font-size"><?php echo esc_html( mondou_academy_t( 'p_booking_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-bstrap"} -->
<p class="mo-bstrap"><?php echo esc_html( mondou_academy_t( 'p_booking_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mo-sec mo-sec--ink mo-sec--seats","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-sec mo-sec--ink mo-sec--seats"><!-- wp:group {"className":"mo-in mo-seats","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-seats"><!-- wp:group {"className":"mo-seats__l","layout":{"type":"default"}} -->
<div class="wp-block-group mo-seats__l"><!-- wp:html -->
<div class="mo-wall sp-stagger" role="img" aria-label="<?php echo mondou_academy_a( 'seats_aria' ); ?>"><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--o sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--o sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--o sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--o sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--o sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--y sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--o sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--o sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--o sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--o sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--t sp-reveal sp-reveal--zoom"></span><span class="mo-seat mo-seat--o sp-reveal sp-reveal--zoom"></span></div>
<!-- /wp:html --><!-- wp:paragraph {"className":"mo-seats__count"} -->
<p class="mo-seats__count"><?php echo esc_html( mondou_academy_t( 'seats_count' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="mo-legend"><li><span class="mo-key mo-key--t" aria-hidden="true"></span><?php echo esc_html( mondou_academy_t( 'seats_lg_t' ) ); ?></li><li><span class="mo-key mo-key--o" aria-hidden="true"></span><?php echo esc_html( mondou_academy_t( 'seats_lg_o' ) ); ?></li><li><span class="mo-key mo-key--y" aria-hidden="true"></span><?php echo esc_html( mondou_academy_t( 'seats_lg_y' ) ); ?></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-seats__r","layout":{"type":"default"}} -->
<div class="wp-block-group mo-seats__r"><!-- wp:heading {"level":2,"className":"mo-h3 mo-h3--white"} -->
<h2 class="wp-block-heading mo-h3 mo-h3--white"><?php echo esc_html( mondou_academy_t( 'p_booking_1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-body mo-body--dark"} -->
<p class="mo-body mo-body--dark"><?php echo esc_html( mondou_academy_t( 'p_booking_1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mo-sec mo-sec--light","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-sec mo-sec--light"><!-- wp:group {"className":"mo-in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in"><!-- wp:group {"className":"mo-formwrap","layout":{"type":"default"}} -->
<div class="wp-block-group mo-formwrap"><?php
ob_start(); ?>
<!-- wp:buttons {"className":"mo-btns"} -->
<div class="wp-block-buttons mo-btns"><!-- wp:button {"className":"mo-pill"} -->
<div class="wp-block-button mo-pill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@mondou-academy.example"><?php echo esc_html( mondou_academy_t( 'booking_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$mo_fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $mo_fallback ) );
?></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-prows","layout":{"type":"default"}} -->
<div class="wp-block-group mo-prows"><!-- wp:group {"className":"mo-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mo-prow"><!-- wp:heading {"level":2,"className":"mo-h3"} -->
<h2 class="wp-block-heading mo-h3"><?php echo esc_html( mondou_academy_t( 'p_booking_2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-body"} -->
<p class="mo-body"><?php echo esc_html( mondou_academy_t( 'p_booking_2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mo-prow"><!-- wp:heading {"level":2,"className":"mo-h3"} -->
<h2 class="wp-block-heading mo-h3"><?php echo esc_html( mondou_academy_t( 'p_booking_3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-body"} -->
<p class="mo-body"><?php echo esc_html( mondou_academy_t( 'p_booking_3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
