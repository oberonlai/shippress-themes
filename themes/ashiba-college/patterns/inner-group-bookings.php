<?php
/**
 * Title: Group bookings: notice panel, two-tone band, booking form slot
 * Slug: ashiba-college/inner-group-bookings
 * Categories: ashiba-college
 * Keywords: scaffolding, training, working at height
 * Viewport Width: 1440
 * Description: Group bookings page: a notice panel on held places, three steps, a two-tone band on what the firm sends and what we provide, the closed-group option and the booking form slot with a mailto fallback.
 */
?>
<!-- wp:group {"className":"ac-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-phead"><!-- wp:group {"className":"ac-in ac-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-phead__in"><!-- wp:paragraph {"className":"ac-eyebrow ac-eyebrow--light"} -->
<p class="ac-eyebrow ac-eyebrow--light"><?php echo esc_html( ashiba_college_t( 'gb_eb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ac-h1 ac-h1--page"} -->
<h1 class="wp-block-heading ac-h1 ac-h1--page"><?php echo esc_html( ashiba_college_t( 'gb_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-lead__p"} -->
<p class="ac-lead__p"><?php echo esc_html( ashiba_college_t( 'gb_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-notices","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-notices"><!-- wp:group {"className":"ac-notice","layout":{"type":"default"}} -->
<div class="wp-block-group ac-notice"><!-- wp:paragraph {"className":"ac-notice__l1"} -->
<p class="ac-notice__l1"><span class="ac-chip"><?php echo esc_html( ashiba_college_t( 'gb_nt_chip' ) ); ?></span> <?php echo esc_html( ashiba_college_t( 'gb_nt_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-notice__l2"} -->
<p class="ac-notice__l2"><?php echo esc_html( ashiba_college_t( 'gb_nt_l2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-sec ac-isec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-isec"><!-- wp:group {"className":"ac-in ac-split ac-split--photo","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-split ac-split--photo"><!-- wp:group {"className":"ac-split__t sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__t sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"ac-h2"} -->
<h2 class="wp-block-heading ac-h2"><?php echo esc_html( ashiba_college_t( 'gb1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'gb1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'gb1_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'gb1_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-split__m","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__m"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ac-photo ac-photo--32"} -->
<figure class="wp-block-image size-full ac-photo ac-photo--32"><img src="<?php echo ashiba_college_img( 'img-13-van-gate.webp' ); ?>" alt="<?php echo ashiba_college_a( 'alt_img13' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-band ac-band--inner","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-band ac-band--inner"><!-- wp:group {"className":"ac-band__half ac-band__half--l","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__half ac-band__half--l"><!-- wp:group {"className":"ac-band__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__in"><!-- wp:paragraph {"className":"ac-eyebrow ac-eyebrow--dark"} -->
<p class="ac-eyebrow ac-eyebrow--dark"><?php echo esc_html( ashiba_college_t( 'gb2_eb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ac-h2 ac-h2--band"} -->
<h2 class="wp-block-heading ac-h2 ac-h2--band"><?php echo esc_html( ashiba_college_t( 'gb2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ac-band__body","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__body"><!-- wp:paragraph {"className":"ac-band__p"} -->
<p class="ac-band__p"><?php echo esc_html( ashiba_college_t( 'gb2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-band__p"} -->
<p class="ac-band__p"><?php echo esc_html( ashiba_college_t( 'gb2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-band__half ac-band__half--r","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__half ac-band__half--r"><!-- wp:group {"className":"ac-band__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__in"><!-- wp:paragraph {"className":"ac-eyebrow ac-eyebrow--dark"} -->
<p class="ac-eyebrow ac-eyebrow--dark"><?php echo esc_html( ashiba_college_t( 'gb3_eb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ac-h2 ac-h2--band"} -->
<h2 class="wp-block-heading ac-h2 ac-h2--band"><?php echo esc_html( ashiba_college_t( 'gb3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ac-band__body","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__body"><!-- wp:paragraph {"className":"ac-band__p"} -->
<p class="ac-band__p"><?php echo esc_html( ashiba_college_t( 'gb3_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-band__p"} -->
<p class="ac-band__p"><?php echo esc_html( ashiba_college_t( 'gb3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-sec ac-isec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-isec"><!-- wp:group {"className":"ac-in ac-split ac-split--photo","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-split ac-split--photo"><!-- wp:group {"className":"ac-split__t sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__t sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"ac-h2"} -->
<h2 class="wp-block-heading ac-h2"><?php echo esc_html( ashiba_college_t( 'gb4_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'gb4_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'gb4_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'gb4_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-split__m","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__m"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ac-photo ac-photo--32"} -->
<figure class="wp-block-image size-full ac-photo ac-photo--32"><img src="<?php echo ashiba_college_img( 'img-16-facade-inspection.webp' ); ?>" alt="<?php echo ashiba_college_a( 'alt_img16' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><?php ob_start(); ?>
<a class="wp-element-button ac-fallback" href="mailto:<?php echo esc_attr( ashiba_college_t( 'f_book_mail' ) ); ?>?subject=<?php echo rawurlencode( ashiba_college_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( ashiba_college_t( 'gb_btn' ) ); ?></a>
<?php $fallback = ob_get_clean(); ?>
<!-- wp:group {"className":"ac-sec ac-formsec","tagName":"section","align":"full","anchor":"form","layout":{"type":"default"}} -->
<section id="form" class="wp-block-group alignfull ac-sec ac-formsec"><!-- wp:group {"className":"ac-in ac-formsec__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-formsec__in"><!-- wp:heading {"level":2,"className":"ac-h3"} -->
<h2 class="wp-block-heading ac-h3"><?php echo esc_html( ashiba_college_t( 'gb_fh' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'gb_fp' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ac-formwrap","layout":{"type":"default"}} -->
<div class="wp-block-group ac-formwrap"><?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
