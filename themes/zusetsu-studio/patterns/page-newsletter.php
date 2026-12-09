<?php
/**
 * Title: Page: newsletter
 * Slug: zusetsu-studio/page-newsletter
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: The plate letter: what arrives, how to join and leave, and the subscribe form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--strip","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--strip"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:html -->
<div class="zs-grid zs-grid--strip"><figure class="zs-cell zs-cell--big"><img src="<?php echo zusetsu_studio_img( 'w4.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_w4' ); ?>" width="1152" height="864" loading="eager" fetchpriority="high"/><span class="zs-tag"><i aria-hidden="true"></i><?php echo esc_html( zusetsu_studio_t( 'stag_w4' ) ); ?></span></figure><figure class="zs-cell zs-cell--s1"><img src="<?php echo zusetsu_studio_img( 'h3.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h3' ); ?>" width="1248" height="832" loading="eager"/></figure><figure class="zs-cell zs-cell--s2"><img src="<?php echo zusetsu_studio_img( 'h5.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h5' ); ?>" width="1248" height="832" loading="eager"/></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"zs-strip__body","layout":{"type":"default"}} -->
<div class="wp-block-group zs-strip__body"><!-- wp:html -->
<ul class="zs-chips"><li><?php echo esc_html( zusetsu_studio_t( 'chip_newsletter_1' ) ); ?></li><li><?php echo esc_html( zusetsu_studio_t( 'chip_newsletter_2' ) ); ?></li><li><?php echo esc_html( zusetsu_studio_t( 'chip_newsletter_3' ) ); ?></li></ul>
<!-- /wp:html --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"zs-h1 zs-h1--inner"} -->
<h1 class="wp-block-heading zs-h1 zs-h1--inner has-xx-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'newsletter_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-sub","fontSize":"lead"} -->
<p class="zs-sub has-lead-font-size"><?php echo esc_html( zusetsu_studio_t( 'newsletter_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"zs-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:group {"className":"zs-split zs-split--letterpage","layout":{"type":"default"}} -->
<div class="wp-block-group zs-split zs-split--letterpage"><!-- wp:group {"className":"zs-nlp__l sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group zs-nlp__l sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"large","className":"zs-h2 zs-h2--md"} -->
<h2 class="wp-block-heading zs-h2 zs-h2--md has-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'newsletter_s0_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body zs-body--lg"} -->
<p class="zs-body zs-body--lg"><?php echo esc_html( zusetsu_studio_t( 'newsletter_s0_b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"large","className":"zs-h2 zs-h2--md"} -->
<h2 class="wp-block-heading zs-h2 zs-h2--md has-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'newsletter_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body zs-body--lg"} -->
<p class="zs-body zs-body--lg"><?php echo esc_html( zusetsu_studio_t( 'newsletter_s1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-formcard","layout":{"type":"default"}} -->
<div class="wp-block-group zs-formcard"><!-- wp:heading {"level":3,"className":"zs-h3"} -->
<h3 class="wp-block-heading zs-h3"><?php echo esc_html( zusetsu_studio_t( 'nl_card_h' ) ); ?></h3>
<!-- /wp:heading --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'studio@zusetsu.example',
	'label'   => zusetsu_studio_t( 'forms_email' ),
	'submit'  => zusetsu_studio_t( 'forms_subscribe' ),
	'notice'  => zusetsu_studio_t( 'forms_mail_notice' ),
	'subject' => zusetsu_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"zs-close","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-close"><!-- wp:group {"className":"zs-in zs-close__in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in zs-close__in"><!-- wp:group {"className":"zs-close__t","layout":{"type":"default"}} -->
<div class="wp-block-group zs-close__t"><!-- wp:heading {"level":3,"className":"zs-close__h"} -->
<h3 class="wp-block-heading zs-close__h"><?php echo esc_html( zusetsu_studio_t( 'close_h3' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-close__p"} -->
<p class="zs-close__p"><?php echo esc_html( zusetsu_studio_t( 'promise' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"zs-btns"} -->
<div class="wp-block-buttons zs-btns"><!-- wp:button {"className":"zs-btn zs-btn--white zs-btn--arrow"} -->
<div class="wp-block-button zs-btn zs-btn--white zs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( zusetsu_studio_t( 'close_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
