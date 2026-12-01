<?php
/**
 * Title: Contact: office notice panel, address, contact form slot
 * Slug: ashiba-college/inner-contact
 * Categories: ashiba-college
 * Keywords: scaffolding, training, working at height
 * Viewport Width: 1440
 * Description: Contact page: an office-hours notice panel, the address and gate, phone and email, directions, and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"className":"ac-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-phead"><!-- wp:group {"className":"ac-in ac-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-phead__in"><!-- wp:paragraph {"className":"ac-eyebrow ac-eyebrow--light"} -->
<p class="ac-eyebrow ac-eyebrow--light"><?php echo esc_html( ashiba_college_t( 'ct_eb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ac-h1 ac-h1--page"} -->
<h1 class="wp-block-heading ac-h1 ac-h1--page"><?php echo esc_html( ashiba_college_t( 'ct_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-lead__p"} -->
<p class="ac-lead__p"><?php echo esc_html( ashiba_college_t( 'ct_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-notices","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-notices"><!-- wp:group {"className":"ac-notice","layout":{"type":"default"}} -->
<div class="wp-block-group ac-notice"><!-- wp:paragraph {"className":"ac-notice__l1"} -->
<p class="ac-notice__l1"><span class="ac-chip"><?php echo esc_html( ashiba_college_t( 'ct_nt_chip' ) ); ?></span> <?php echo esc_html( ashiba_college_t( 'ct_nt_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-notice__l2"} -->
<p class="ac-notice__l2"><?php echo esc_html( ashiba_college_t( 'ct_nt_l2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-sec ac-isec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-isec"><!-- wp:group {"className":"ac-in ac-split ac-split--photo","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-split ac-split--photo"><!-- wp:group {"className":"ac-split__t sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__t sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"ac-h2"} -->
<h2 class="wp-block-heading ac-h2"><?php echo esc_html( ashiba_college_t( 'ct1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'ct1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'ct1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-split__m","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__m"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ac-photo ac-photo--32"} -->
<figure class="wp-block-image size-full ac-photo ac-photo--32"><img src="<?php echo ashiba_college_img( 'img-14-kit-room.webp' ); ?>" alt="<?php echo ashiba_college_a( 'alt_img14' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-sec ac-isec ac-isec--panel","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-isec ac-isec--panel"><!-- wp:group {"className":"ac-in ac-split ac-split--solo","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-split ac-split--solo"><!-- wp:group {"className":"ac-split__t sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__t sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"ac-h2"} -->
<h2 class="wp-block-heading ac-h2"><?php echo esc_html( ashiba_college_t( 'ct2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'ct2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'ct2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-sec ac-isec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-isec"><!-- wp:group {"className":"ac-in ac-split ac-split--solo","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-split ac-split--solo"><!-- wp:group {"className":"ac-split__t sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__t sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"ac-h2"} -->
<h2 class="wp-block-heading ac-h2"><?php echo esc_html( ashiba_college_t( 'ct3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'ct3_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'ct3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><?php ob_start(); ?>
<a class="wp-element-button ac-fallback" href="mailto:<?php echo esc_attr( ashiba_college_t( 'f_office_mail' ) ); ?>?subject=<?php echo rawurlencode( ashiba_college_t( 'forms_office_subject' ) ); ?>"><?php echo esc_html( ashiba_college_t( 'ct_btn' ) ); ?></a>
<?php $fallback = ob_get_clean(); ?>
<!-- wp:group {"className":"ac-sec ac-formsec","tagName":"section","align":"full","anchor":"form","layout":{"type":"default"}} -->
<section id="form" class="wp-block-group alignfull ac-sec ac-formsec"><!-- wp:group {"className":"ac-in ac-formsec__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-formsec__in"><!-- wp:heading {"level":2,"className":"ac-h3"} -->
<h2 class="wp-block-heading ac-h3"><?php echo esc_html( ashiba_college_t( 'ct_fh' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'ct_fp' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ac-formwrap","layout":{"type":"default"}} -->
<div class="wp-block-group ac-formwrap"><?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
