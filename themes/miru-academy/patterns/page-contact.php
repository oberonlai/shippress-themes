<?php
/**
 * Title: Page: Contact
 * Slug: miru-academy/page-contact
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Page: Contact
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mi-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mi-sec"><!-- wp:group {"className":"mi-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap"><!-- wp:paragraph {"className":"mi-lede"} -->
<p class="mi-lede"><?php echo esc_html( miru_academy_t( 'contact_lede' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mi-gradband","layout":{"type":"default"}} -->
<div class="wp-block-group mi-gradband"><!-- wp:group {"className":"mi-tiles mi-tiles--3 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tiles mi-tiles--3 sp-stagger"><!-- wp:group {"className":"mi-tile sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tile sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mi-tile__l"} -->
<p class="mi-tile__l"><?php echo esc_html( miru_academy_t( 'ct_t1l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mi-tile__t"} -->
<h3 class="wp-block-heading mi-tile__t"><?php echo esc_html( miru_academy_t( 'ct_t1t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-tile__d"} -->
<p class="mi-tile__d"><?php echo esc_html( miru_academy_t( 'ct_t1d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-tile sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tile sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mi-tile__l"} -->
<p class="mi-tile__l"><?php echo esc_html( miru_academy_t( 'ct_t2l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mi-tile__t"} -->
<h3 class="wp-block-heading mi-tile__t"><?php echo esc_html( miru_academy_t( 'ct_t2t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-tile__d"} -->
<p class="mi-tile__d"><?php echo esc_html( miru_academy_t( 'ct_t2d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-tile sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tile sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mi-tile__l"} -->
<p class="mi-tile__l"><?php echo esc_html( miru_academy_t( 'ct_t3l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mi-tile__t"} -->
<h3 class="wp-block-heading mi-tile__t"><?php echo esc_html( miru_academy_t( 'ct_t3t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-tile__d"} -->
<p class="mi-tile__d"><?php echo esc_html( miru_academy_t( 'ct_t3d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-split mi-split--form","layout":{"type":"default"}} -->
<div class="wp-block-group mi-split mi-split--form"><!-- wp:group {"className":"mi-split__t mi-stack","layout":{"type":"default"}} -->
<div class="wp-block-group mi-split__t mi-stack"><!-- wp:group {"className":"mi-person","layout":{"type":"default"}} -->
<div class="wp-block-group mi-person"><!-- wp:heading {"level":3,"className":"mi-tutor__n"} -->
<h3 class="wp-block-heading mi-tutor__n"><?php echo esc_html( miru_academy_t( 'contact_0h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'contact_0b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-person","layout":{"type":"default"}} -->
<div class="wp-block-group mi-person"><!-- wp:heading {"level":3,"className":"mi-tutor__n"} -->
<h3 class="wp-block-heading mi-tutor__n"><?php echo esc_html( miru_academy_t( 'contact_1h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'contact_1b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-person","layout":{"type":"default"}} -->
<div class="wp-block-group mi-person"><!-- wp:heading {"level":3,"className":"mi-tutor__n"} -->
<h3 class="wp-block-heading mi-tutor__n"><?php echo esc_html( miru_academy_t( 'contact_2h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'contact_2b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-split__i","layout":{"type":"default"}} -->
<div class="wp-block-group mi-split__i"><!-- wp:group {"className":"mi-form-col","layout":{"type":"default"}} -->
<div class="wp-block-group mi-form-col"><?php
ob_start(); ?>
<div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@miru-academy.example?subject=<?php echo rawurlencode( miru_academy_t( 'ct_mail' ) ); ?>"><?php echo esc_html( miru_academy_t( 'ct_mail' ) ); ?></a></div></div>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
