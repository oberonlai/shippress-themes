<?php
/**
 * Title: Page: request a date
 * Slug: hamon-studio/page-request
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Description: Request a date: what happens next, the booking form slot with an email fallback, hours and deposit.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-split hm-split--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-split hm-split--head"><!-- wp:group {"className":"hm-split__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group hm-split__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-split__img"} -->
<figure class="wp-block-image size-full hm-split__img"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/p12-room.webp' ) ); ?>" alt="<?php echo esc_attr( hamon_studio_t( 'alt_p12' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"hm-edge-label"} -->
<p class="hm-edge-label"><?php echo esc_html( hamon_studio_t( 'edge_request' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-hero__panel hm-split__panel","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__panel hm-split__panel"><!-- wp:group {"className":"hm-hero__top","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__top"><!-- wp:paragraph {"className":"hm-eyebrow"} -->
<p class="hm-eyebrow"><?php echo esc_html( hamon_studio_t( 'eyebrow_request' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"hm-hero__title hm-split__title"} -->
<h1 class="wp-block-heading hm-hero__title hm-split__title"><?php echo esc_html( hamon_studio_t( 'title_request' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-hero__lead"} -->
<p class="hm-hero__lead"><?php echo esc_html( hamon_studio_t( 'lead_request' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-hero__foot","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__foot"><!-- wp:paragraph {"className":"hm-foot-cap"} -->
<p class="hm-foot-cap"><?php echo esc_html( hamon_studio_t( 'frame_request' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-foot-name"} -->
<p class="hm-foot-name"><?php echo esc_html( hamon_studio_t( 'headname' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-prose","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-prose"><!-- wp:group {"className":"hm-wrap hm-wrap--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--narrow"><!-- wp:group {"className":"sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up"><!-- wp:group {"className":"hm-lockup hm-lockup--center","layout":{"type":"default"}} -->
<div class="wp-block-group hm-lockup hm-lockup--center"><!-- wp:heading {"className":"hm-title"} -->
<h2 class="wp-block-heading hm-title"><?php echo esc_html( hamon_studio_t( 'rq1_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-sublabel"} -->
<p class="hm-sublabel"><?php echo esc_html( hamon_studio_t( 'rq1_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'rq1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-formsec hm-daysec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-formsec hm-daysec"><!-- wp:group {"className":"hm-wrap hm-wrap--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--narrow"><!-- wp:heading {"className":"hm-title"} -->
<h2 class="wp-block-heading hm-title"><?php echo esc_html( hamon_studio_t( 'req_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'req_p' ) ); ?></p>
<!-- /wp:paragraph -->

<?php
ob_start(); ?>
<div class="wp-block-buttons hm-btn-wrap"><div class="wp-block-button hm-btn hm-btn--lamp"><a class="wp-block-button__link wp-element-button" href="mailto:hello@hamon-studio.example?subject=<?php echo rawurlencode( hamon_studio_t( 'forms_request_subject' ) ); ?>"><?php echo esc_html( hamon_studio_t( 'request_email' ) ); ?></a></div></div>
<p class="hm-form-note"><?php echo esc_html( hamon_studio_t( 'forms_request_note' ) ); ?></p>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-prose","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-prose"><!-- wp:group {"className":"hm-wrap hm-wrap--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--narrow"><!-- wp:group {"className":"sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up"><!-- wp:group {"className":"hm-lockup hm-lockup--center","layout":{"type":"default"}} -->
<div class="wp-block-group hm-lockup hm-lockup--center"><!-- wp:heading {"className":"hm-title"} -->
<h2 class="wp-block-heading hm-title"><?php echo esc_html( hamon_studio_t( 'rq2_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-sublabel"} -->
<p class="hm-sublabel"><?php echo esc_html( hamon_studio_t( 'rq2_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'rq2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-daysec hm-prose","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-daysec hm-prose"><!-- wp:group {"className":"hm-wrap hm-wrap--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--narrow"><!-- wp:group {"className":"hm-lockup hm-lockup--left","layout":{"type":"default"}} -->
<div class="wp-block-group hm-lockup hm-lockup--left"><!-- wp:heading {"className":"hm-title"} -->
<h2 class="wp-block-heading hm-title"><?php echo esc_html( hamon_studio_t( 'rq3_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-sublabel"} -->
<p class="hm-sublabel"><?php echo esc_html( hamon_studio_t( 'rq3_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"hamon-studio/hours-table"} /-->

<!-- wp:paragraph {"className":"hm-body hm-aboutsec__hrs"} -->
<p class="hm-body hm-aboutsec__hrs"><?php echo esc_html( hamon_studio_t( 'rq3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
