<?php
/**
 * Title: Page: contact
 * Slug: nedan-partners/page-contact
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Description: Split head, address and hours beside a contact form slot with an email fallback, then how to get here and what to send.
 */
?>
<!-- wp:group {"className":"np-ih","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull np-ih"><!-- wp:group {"className":"np-ih__media","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__media"><!-- wp:group {"className":"np-ih__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-ih__img"} -->
<figure class="wp-block-image size-full np-ih__img"><img src="<?php echo nedan_partners_img( 'f1.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_f1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-ih__panel","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__panel"><!-- wp:paragraph {"className":"np-eyebrow"} -->
<p class="np-eyebrow"><?php echo esc_html( nedan_partners_t( 'ct_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"np-h1 np-h1--in"} -->
<h1 class="wp-block-heading np-h1 np-h1--in"><?php echo esc_html( nedan_partners_t( 'ct_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-lede np-lede--in"} -->
<p class="np-lede np-lede--in"><?php echo esc_html( nedan_partners_t( 'ct_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"np-sec","tagName":"section","align":"full","anchor":"write","layout":{"type":"default"}} -->
<section id="write" class="wp-block-group alignfull np-sec"><!-- wp:group {"className":"np-wrap np-s1","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-s1"><!-- wp:group {"className":"np-s1__label","layout":{"type":"default"}} -->
<div class="wp-block-group np-s1__label"><!-- wp:paragraph {"className":"np-label"} -->
<p class="np-label"><?php echo esc_html( nedan_partners_t( 'ct_lab' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<p class="np-addr"><span><?php echo esc_html( nedan_partners_t( 'f_addr' ) ); ?></span><span><a href="tel:+00412280 6614"><?php echo esc_html( nedan_partners_t( 'f_phone' ) ); ?></a></span><span><a href="mailto:hello@nedanpartners.example"><?php echo esc_html( nedan_partners_t( 'f_email' ) ); ?></a></span></p>
<!-- /wp:html -->
<!-- wp:html -->
<table class="np-hours"><tbody><tr><th scope="row"><?php echo esc_html( nedan_partners_t( 'ct_d1' ) ); ?></th><td>09:00–17:30</td></tr><tr><th scope="row"><?php echo esc_html( nedan_partners_t( 'ct_d2' ) ); ?></th><td>09:00–13:00</td></tr><tr><th scope="row"><?php echo esc_html( nedan_partners_t( 'ct_d3' ) ); ?></th><td><?php echo esc_html( nedan_partners_t( 'ct_closed' ) ); ?></td></tr></tbody></table>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"np-p np-p--s"} -->
<p class="np-p np-p--s"><?php echo esc_html( nedan_partners_t( 'ct_p0' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-s1__txt","layout":{"type":"default"}} -->
<div class="wp-block-group np-s1__txt"><!-- wp:heading {"level":2,"className":"np-h2"} -->
<h2 class="wp-block-heading np-h2"><?php echo esc_html( nedan_partners_t( 'ct_h3' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'ct_p3_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'ct_p3_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"np-contact__form","layout":{"type":"default"}} -->
<div class="wp-block-group np-contact__form"><?php
ob_start(); ?>
<!-- wp:buttons {"className":"np-btns"} -->
<div class="wp-block-buttons np-btns"><!-- wp:button {"className":"np-pill"} -->
<div class="wp-block-button np-pill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@nedanpartners.example?subject=<?php echo rawurlencode( nedan_partners_t( 'contact_subject' ) ); ?>"><?php echo esc_html( nedan_partners_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$np_fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $np_fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"np-sec","tagName":"section","align":"full","anchor":"visit","layout":{"type":"default"}} -->
<section id="visit" class="wp-block-group alignfull np-sec"><!-- wp:group {"className":"np-wrap np-s1","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-s1"><!-- wp:group {"className":"np-s1__label","layout":{"type":"default"}} -->
<div class="wp-block-group np-s1__label"><!-- wp:paragraph {"className":"np-label"} -->
<p class="np-label"><?php echo esc_html( nedan_partners_t( 'ct_lab2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-s1__txt","layout":{"type":"default"}} -->
<div class="wp-block-group np-s1__txt"><!-- wp:heading {"level":2,"className":"np-h2"} -->
<h2 class="wp-block-heading np-h2"><?php echo esc_html( nedan_partners_t( 'ct_h1' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'ct_p1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'ct_p1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"np-h2"} -->
<h2 class="wp-block-heading np-h2"><?php echo esc_html( nedan_partners_t( 'ct_h2' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'ct_p2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'ct_p2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
