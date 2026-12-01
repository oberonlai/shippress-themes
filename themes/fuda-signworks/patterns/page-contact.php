<?php
/**
 * Title: Page: Contact
 * Slug: fuda-signworks/page-contact
 * Categories: fuda-signworks
 * Keywords: signage, contact, request
 * Viewport Width: 1440
 * Inserter: no
 * Description: Contact: the request intro, the contact form slot with a mailto fallback, address and hours.
 */
?>
<?php
ob_start(); ?>
<div class="wp-block-buttons">
<div class="wp-block-button fs-btn fs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( fuda_signworks_t( 'f_email' ) ); ?>?subject=<?php echo rawurlencode( fuda_signworks_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( fuda_signworks_t( 'contact_email' ) ); ?></a></div>
</div>
<?php
$fallback = ob_get_clean();
?>
<!-- wp:group {"className":"fs-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-phead"><!-- wp:group {"className":"fs-in fs-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-phead__grid"><!-- wp:group {"className":"fs-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group fs-phead__text"><!-- wp:paragraph {"className":"fs-eyebrow"} -->
<p class="fs-eyebrow"><?php echo esc_html( fuda_signworks_t( 'contact_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<h1 class="wp-block-heading fs-h1 fs-h1--head"><?php echo esc_html( fuda_signworks_t( 'contact_h1a' ) ); ?><span class="fs-circle"><?php echo esc_html( fuda_signworks_t( 'contact_h1b' ) ); ?><?php echo fuda_signworks_icon( 'ellipse' ); ?></span><?php echo esc_html( fuda_signworks_t( 'contact_h1c' ) ); ?></h1>
<!-- /wp:html --><!-- wp:paragraph {"className":"fs-lead"} -->
<p class="fs-lead"><?php echo esc_html( fuda_signworks_t( 'contact_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-card fs-phead__card","layout":{"type":"default"}} -->
<div class="wp-block-group fs-card fs-phead__card"><!-- wp:html -->
<figure class="fs-phead__photo"><img src="<?php echo fuda_signworks_img( 'p06.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p06' ); ?>" width="1500" height="1200" fetchpriority="high"/></figure>
<div class="fs-strip fs-strip--static"><div class="fs-strip__row"><p class="fs-strip__meta"><span><?php echo esc_html( fuda_signworks_t( 'contact_label' ) ); ?></span></p></div><p class="fs-strip__cap"><?php echo esc_html( fuda_signworks_t( 'contact_cap' ) ); ?></p><div class="fs-strip__track" aria-hidden="true"><span></span></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-split","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-sec fs-split"><!-- wp:group {"className":"fs-in fs-split__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-split__grid"><!-- wp:group {"className":"fs-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__h"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:html -->
<?php echo fuda_signworks_icon( 'flourish' ); ?>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'contact_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__b"><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'contact_s1_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-formsec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-sec fs-formsec"><!-- wp:group {"className":"fs-in fs-read","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-read"><?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-split","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-sec fs-split"><!-- wp:group {"className":"fs-in fs-split__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-split__grid"><!-- wp:group {"className":"fs-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__h"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'contact_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__b"><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'contact_s2_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-split","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-sec fs-split"><!-- wp:group {"className":"fs-in fs-split__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-split__grid"><!-- wp:group {"className":"fs-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__h"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'contact_s3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__b"><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'contact_s3_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
