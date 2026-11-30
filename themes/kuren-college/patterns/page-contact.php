<?php
/**
 * Title: Page: Contact
 * Slug: kuren-college/page-contact
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Description: Three outline cards (Office, Yard visits, Getting here) and a contact form slot in a frame with a mailto fallback.
 */
?>
<!-- wp:group {"className":"kc-pagehead kc-pagehead--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-pagehead kc-pagehead--plain"><!-- wp:group {"className":"kc-in kc-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pagehead__in"><!-- wp:paragraph {"className":"kc-crumb"} -->
<p class="kc-crumb"><a href="<?php echo kuren_college_url( '/' ); ?>"><?php echo esc_html( kuren_college_t( 'crumb_home' ) ); ?></a> <span aria-hidden="true">/</span> <?php echo esc_html( kuren_college_t( 't_contact' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-title {"level":1,"className":"kc-h1 kc-h1--page"} /-->
<!-- wp:paragraph {"className":"kc-lede kc-lede--plain"} -->
<p class="kc-lede kc-lede--plain"><?php echo esc_html( kuren_college_t( 'contact_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-pad","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-pad"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group kc-cards sp-stagger"><!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kc-card__legend"} -->
<p class="kc-card__legend"><?php echo esc_html( kuren_college_t( 'contact_leg1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"kc-h3"} -->
<h2 class="wp-block-heading kc-h3"><?php echo esc_html( kuren_college_t( 'contact_h0' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-card__b"} -->
<p class="kc-card__b"><?php echo esc_html( kuren_college_t( 'contact_b0' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kc-card__legend"} -->
<p class="kc-card__legend"><?php echo esc_html( kuren_college_t( 'contact_leg2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"kc-h3"} -->
<h2 class="wp-block-heading kc-h3"><?php echo esc_html( kuren_college_t( 'contact_h1' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-card__b"} -->
<p class="kc-card__b"><?php echo esc_html( kuren_college_t( 'contact_b1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kc-card__legend"} -->
<p class="kc-card__legend"><?php echo esc_html( kuren_college_t( 'contact_leg3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"kc-h3"} -->
<h2 class="wp-block-heading kc-h3"><?php echo esc_html( kuren_college_t( 'contact_h2' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-card__b"} -->
<p class="kc-card__b"><?php echo esc_html( kuren_college_t( 'contact_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-pad kc-contactform","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-pad kc-contactform"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-split kc-split--media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split kc-split--media"><!-- wp:group {"className":"kc-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-photo--32"} -->
<figure class="wp-block-image size-full kc-photo kc-photo--32"><img src="<?php echo kuren_college_img( 'p18-helmet-rack.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p18' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__text"><!-- wp:group {"className":"kc-frame kc-frame--form","layout":{"type":"default"}} -->
<div class="wp-block-group kc-frame kc-frame--form"><!-- wp:paragraph {"className":"kc-card__legend"} -->
<p class="kc-card__legend"><?php echo esc_html( kuren_college_t( 'contact_form_h' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'contact_form_p' ) ); ?></p>
<!-- /wp:paragraph -->
<?php ob_start(); ?>
<!-- wp:buttons {"className":"kc-actions"} -->
<div class="wp-block-buttons kc-actions"><!-- wp:button {"className":"kc-btn"} -->
<div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="mailto:office@kuren-college.example?subject=<?php echo rawurlencode( kuren_college_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( kuren_college_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"kc-body kc-small"} -->
<p class="kc-body kc-small"><?php echo esc_html( kuren_college_t( 'forms_contact_note' ) ); ?></p>
<!-- /wp:paragraph -->
<?php $kc_fallback = ob_get_clean(); ?>
<!-- wp:group {"className":"kc-form","layout":{"type":"default"}} -->
<div class="wp-block-group kc-form"><?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $kc_fallback ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
