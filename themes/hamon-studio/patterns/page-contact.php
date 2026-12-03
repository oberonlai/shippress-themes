<?php
/**
 * Title: Page: contact
 * Slug: hamon-studio/page-contact
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Description: Contact: address, hours table, email and phone, and the contact form slot with an email fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-split hm-split--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-split hm-split--head"><!-- wp:group {"className":"hm-split__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group hm-split__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-split__img"} -->
<figure class="wp-block-image size-full hm-split__img"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/p11-workshop.webp' ) ); ?>" alt="<?php echo esc_attr( hamon_studio_t( 'alt_p11' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"hm-edge-label"} -->
<p class="hm-edge-label"><?php echo esc_html( hamon_studio_t( 'edge_contact' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-hero__panel hm-split__panel","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__panel hm-split__panel"><!-- wp:group {"className":"hm-hero__top","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__top"><!-- wp:paragraph {"className":"hm-eyebrow"} -->
<p class="hm-eyebrow"><?php echo esc_html( hamon_studio_t( 'eyebrow_contact' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"hm-hero__title hm-split__title"} -->
<h1 class="wp-block-heading hm-hero__title hm-split__title"><?php echo esc_html( hamon_studio_t( 'title_contact' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-hero__lead"} -->
<p class="hm-hero__lead"><?php echo esc_html( hamon_studio_t( 'lead_contact' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-hero__foot","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__foot"><!-- wp:paragraph {"className":"hm-foot-cap"} -->
<p class="hm-foot-cap"><?php echo esc_html( hamon_studio_t( 'frame_contact' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-foot-name"} -->
<p class="hm-foot-name"><?php echo esc_html( hamon_studio_t( 'headname' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-contactsec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-contactsec"><!-- wp:group {"className":"hm-wrap hm-split2 hm-split2--5-7","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-split2 hm-split2--5-7"><!-- wp:group {"className":"sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up"><!-- wp:group {"className":"hm-lockup hm-lockup--left","layout":{"type":"default"}} -->
<div class="wp-block-group hm-lockup hm-lockup--left"><!-- wp:heading {"className":"hm-title"} -->
<h2 class="wp-block-heading hm-title"><?php echo esc_html( hamon_studio_t( 'ct1_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-sublabel"} -->
<p class="hm-sublabel"><?php echo esc_html( hamon_studio_t( 'ct1_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'ct1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up"><!-- wp:group {"className":"hm-lockup hm-lockup--left","layout":{"type":"default"}} -->
<div class="wp-block-group hm-lockup hm-lockup--left"><!-- wp:heading {"className":"hm-title"} -->
<h2 class="wp-block-heading hm-title"><?php echo esc_html( hamon_studio_t( 'ct2_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-sublabel"} -->
<p class="hm-sublabel"><?php echo esc_html( hamon_studio_t( 'ct2_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"hamon-studio/hours-table"} /-->

<!-- wp:paragraph {"className":"hm-body hm-aboutsec__hrs"} -->
<p class="hm-body hm-aboutsec__hrs"><?php echo esc_html( hamon_studio_t( 'ct2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-formsec hm-daysec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-formsec hm-daysec"><!-- wp:group {"className":"hm-wrap hm-wrap--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--narrow"><!-- wp:heading {"className":"hm-title"} -->
<h2 class="wp-block-heading hm-title"><?php echo esc_html( hamon_studio_t( 'con_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'con_p' ) ); ?></p>
<!-- /wp:paragraph -->

<?php
ob_start(); ?>
<div class="wp-block-buttons hm-btn-wrap"><div class="wp-block-button hm-btn hm-btn--ink"><a class="wp-block-button__link wp-element-button" href="mailto:hello@hamon-studio.example?subject=<?php echo rawurlencode( hamon_studio_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( hamon_studio_t( 'contact_email' ) ); ?></a></div></div>
<p class="hm-form-note"><?php echo esc_html( hamon_studio_t( 'forms_contact_note' ) ); ?></p>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
