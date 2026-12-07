<?php
/**
 * Title: Page: newsletter, the monthly price note
 * Slug: nedan-partners/page-newsletter
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Description: Split head, the subscribe card with the email slot, the last three issue titles and what the monthly price note is.
 */
?>
<!-- wp:group {"className":"np-ih","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull np-ih"><!-- wp:group {"className":"np-ih__media","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__media"><!-- wp:group {"className":"np-ih__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-ih__img"} -->
<figure class="wp-block-image size-full np-ih__img"><img src="<?php echo nedan_partners_img( 'demo/n4.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_n4' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-ih__panel","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__panel"><!-- wp:paragraph {"className":"np-eyebrow"} -->
<p class="np-eyebrow"><?php echo esc_html( nedan_partners_t( 'nlp_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"np-h1 np-h1--in"} -->
<h1 class="wp-block-heading np-h1 np-h1--in"><?php echo esc_html( nedan_partners_t( 'nlp_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-lede np-lede--in"} -->
<p class="np-lede np-lede--in"><?php echo esc_html( nedan_partners_t( 'nlp_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"np-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull np-sec"><!-- wp:group {"className":"np-wrap np-nlp","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-nlp"><!-- wp:group {"className":"np-nlp__card","layout":{"type":"default"}} -->
<div class="wp-block-group np-nlp__card"><!-- wp:heading {"level":2,"className":"np-h2"} -->
<h2 class="wp-block-heading np-h2"><?php echo esc_html( nedan_partners_t( 'nlp_h2' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'nlp_cp_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'nlp_cp_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@nedanpartners.example',
	'label'   => nedan_partners_t( 'forms_email' ),
	'submit'  => nedan_partners_t( 'forms_subscribe' ),
	'notice'  => nedan_partners_t( 'forms_mail_notice' ),
	'subject' => nedan_partners_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-nlp__issues","layout":{"type":"default"}} -->
<div class="wp-block-group np-nlp__issues"><!-- wp:paragraph {"className":"np-label np-label--s"} -->
<p class="np-label np-label--s"><?php echo esc_html( nedan_partners_t( 'nlp_issues' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="np-ticks"><li><?php echo esc_html( nedan_partners_t( 'nlp_i1' ) ); ?></li><li><?php echo esc_html( nedan_partners_t( 'nlp_i2' ) ); ?></li><li><?php echo esc_html( nedan_partners_t( 'nlp_i3' ) ); ?></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"np-sec","tagName":"section","align":"full","anchor":"the-note","layout":{"type":"default"}} -->
<section id="the-note" class="wp-block-group alignfull np-sec"><!-- wp:group {"className":"np-wrap np-s1","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-s1"><!-- wp:group {"className":"np-s1__label","layout":{"type":"default"}} -->
<div class="wp-block-group np-s1__label"><!-- wp:paragraph {"className":"np-label"} -->
<p class="np-label"><?php echo esc_html( nedan_partners_t( 'nlp_lab' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-s1__txt","layout":{"type":"default"}} -->
<div class="wp-block-group np-s1__txt"><!-- wp:heading {"level":2,"className":"np-h2"} -->
<h2 class="wp-block-heading np-h2"><?php echo esc_html( nedan_partners_t( 'nlp_h0' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'nlp_p0_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'nlp_p0_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"np-h2"} -->
<h2 class="wp-block-heading np-h2"><?php echo esc_html( nedan_partners_t( 'nlp_h3' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'nlp_p3_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'nlp_p3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
