<?php
/**
 * Title: Page: newsletter
 * Slug: moji-foundry/page-newsletter
 * Categories: moji-foundry
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Release Notes head, one pale specimen-shaped card holding the newsletter slot, and three recent-release rows with a photograph on the first.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mj-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-phead"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:heading {"level":1,"className":"mj-h1 mj-h1--page"} -->
<h1 class="wp-block-heading mj-h1 mj-h1--page"><?php echo esc_html( moji_foundry_t( 'nl_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-lede"} -->
<p class="mj-lede"><?php echo esc_html( moji_foundry_t( 'nl_h1_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--nl1","anchor":"subscribe","layout":{"type":"default"}} -->
<section id="subscribe" class="wp-block-group alignfull mj-sec mj-sec--nl1"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-newscard","layout":{"type":"default"}} -->
<div class="wp-block-group mj-newscard"><!-- wp:paragraph {"className":"mj-pill mj-pill--pale"} -->
<p class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'nl_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"mj-newscard__h"} -->
<h2 class="wp-block-heading mj-newscard__h"><?php echo esc_html( moji_foundry_t( 'nl_card_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-newscard__p"} -->
<p class="mj-newscard__p"><?php echo esc_html( moji_foundry_t( 'nl_card_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => moji_foundry_t( 'email_hello' ),
	'label'   => moji_foundry_t( 'forms_email' ),
	'submit'  => moji_foundry_t( 'forms_subscribe' ),
	'notice'  => moji_foundry_t( 'forms_mail_notice' ),
	'subject' => moji_foundry_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mj-copy"><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'nl_fy_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'nl_fy_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--nl2","anchor":"recent","layout":{"type":"default"}} -->
<section id="recent" class="wp-block-group alignfull mj-sec mj-sec--nl2"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'nl_op2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"><a href="<?php echo moji_foundry_url( '/journal/' ); ?>"><?php echo esc_html( moji_foundry_t( 'nl_op2l' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<ul class="mj-rows mj-rows--recent sp-stagger"><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__th"><img src="<?php echo moji_foundry_img( 'p12.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p12' ); ?>" width="1248" height="832"/></span><span class="mj-row__a"><a href="<?php echo moji_foundry_url( '/moji-sans-2-0-is-out/' ); ?>"><?php echo esc_html( moji_foundry_t( 'c1_n' ) ); ?></a><span class="mj-row__m"><?php echo esc_html( moji_foundry_t( 'nl_r1_m' ) ); ?></span></span><span class="mj-row__d"><span class="mj-pill mj-pill--accent"><?php echo esc_html( moji_foundry_t( 'pill_new' ) ); ?></span></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__th mj-row__th--none"></span><span class="mj-row__a"><a href="<?php echo moji_foundry_url( '/typefaces/' ); ?>"><?php echo esc_html( moji_foundry_t( 'c2_n' ) ); ?></a><span class="mj-row__m"><?php echo esc_html( moji_foundry_t( 'nl_r2_m' ) ); ?></span></span><span class="mj-row__d"><span class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'pill_early' ) ); ?></span></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__th mj-row__th--none"></span><span class="mj-row__a"><a href="<?php echo moji_foundry_url( '/typefaces/' ); ?>"><?php echo esc_html( moji_foundry_t( 'c5_n' ) ); ?></a><span class="mj-row__m"><?php echo esc_html( moji_foundry_t( 'nl_r3_m' ) ); ?></span></span><span class="mj-row__d"><span class="mj-pill mj-pill--accent"><?php echo esc_html( moji_foundry_t( 'pill_new' ) ); ?></span></span></li></ul>
<!-- /wp:html --><!-- wp:group {"className":"mj-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mj-copy"><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'nl_rr_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'nl_rr_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
