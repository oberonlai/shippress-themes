<?php
/**
 * Title: Page: Contact
 * Slug: tejun-check/page-contact
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Description: Contact page: dark head on a stone arc, general enquiries, the contact form slot with a mailto fallback, the studio address and hours.
 */
?>
<!-- wp:group {"className":"tj-pagehead tj-dark","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-pagehead tj-dark"><!-- wp:html -->
<div class="tj-arcwrap tj-pagehead__arcwrap sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><div class="tj-arc tj-arc--stone"></div></div></div>
<div class="tj-discwrap tj-pagehead__disc sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><span class="tj-disc tj-disc--rust"></span></div></div>
<!-- /wp:html --><!-- wp:group {"className":"tj-in tj-pagehead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-pagehead__grid"><!-- wp:group {"className":"tj-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group tj-pagehead__text"><!-- wp:paragraph {"className":"tj-eyebrow"} -->
<p class="tj-eyebrow"><?php echo esc_html( tejun_check_t( 'nav_contact' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"tj-h1"} -->
<h1 class="wp-block-heading tj-h1"><?php echo esc_html( tejun_check_t( 'ct_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-lead"} -->
<p class="tj-lead"><?php echo esc_html( tejun_check_t( 'ct_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tj-pagehead__photo"} -->
<figure class="wp-block-image size-full tj-pagehead__photo"><img src="<?php echo tejun_check_img( 'p18-desk.webp' ); ?>" alt="<?php echo esc_attr( tejun_check_t( 'alt_p18' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ct_h_gen' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ct_gen_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ct_gen_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--white","tagName":"section","anchor":"message","align":"full","layout":{"type":"default"}} -->
<section id="message" class="wp-block-group alignfull tj-sec tj-sec--white"><!-- wp:group {"className":"tj-in tj-contactform","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-contactform"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ct_form_h' ) ); ?></h2>
<!-- /wp:heading --><?php
ob_start(); ?>
<div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@tejun-check.example?subject=<?php echo rawurlencode( tejun_check_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( tejun_check_t( 'contact_email' ) ); ?></a></div></div>
<p class="tj-form-note"><?php echo esc_html( tejun_check_t( 'forms_contact_note' ) ); ?></p>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ct_h_studio' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ct_studio_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ct_studio_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--white"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ct_h_incl' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ct_incl_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ct_incl_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
