<?php
/**
 * Title: Page: Waitlist
 * Slug: honshitsu-academy/page-newsletter
 * Categories: honshitsu-academy
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Waitlist page: a scarlet head, two short text blocks and a white card with the newsletter form slot (real email field and submit).
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ha-phead ha-phead--red","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-phead ha-phead--red"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:paragraph {"className":"ha-eyebrow ha-eyebrow--w"} -->
<p class="ha-eyebrow ha-eyebrow--w"><?php echo esc_html( honshitsu_academy_t( 'nl_eb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ha-h1 ha-h1--page ha-h1--w"} -->
<h1 class="wp-block-heading ha-h1 ha-h1--page ha-h1--w"><?php echo esc_html( honshitsu_academy_t( 'nl_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-phead__lede ha-phead__lede--w"} -->
<p class="ha-phead__lede ha-phead__lede--w"><?php echo esc_html( honshitsu_academy_t( 'nl_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ha-strip","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-strip"><!-- wp:group {"className":"ha-strip__in","layout":{"type":"default"}} -->
<div class="wp-block-group ha-strip__in"><!-- wp:paragraph {"className":"ha-strip__line"} -->
<p class="ha-strip__line"><?php echo esc_html( honshitsu_academy_t( 'strip_line' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="ha-chips"><li><?php echo esc_html( honshitsu_academy_t( 'chip_1' ) ); ?></li><li><?php echo esc_html( honshitsu_academy_t( 'chip_2' ) ); ?></li><li><?php echo esc_html( honshitsu_academy_t( 'nl_chip_3' ) ); ?></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ha-sec","anchor":"subscribe","layout":{"type":"default"}} -->
<section id="subscribe" class="wp-block-group alignfull ha-sec"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:group {"className":"ha-nl","layout":{"type":"default"}} -->
<div class="wp-block-group ha-nl"><!-- wp:group {"className":"ha-nl__b","layout":{"type":"default"}} -->
<div class="wp-block-group ha-nl__b"><!-- wp:heading {"level":2,"className":"ha-h3"} -->
<h2 class="wp-block-heading ha-h3"><?php echo esc_html( honshitsu_academy_t( 'nl_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-prose"} -->
<p class="ha-prose"><?php echo esc_html( honshitsu_academy_t( 'nl_s1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ha-h3"} -->
<h2 class="wp-block-heading ha-h3"><?php echo esc_html( honshitsu_academy_t( 'nl_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-prose"} -->
<p class="ha-prose"><?php echo esc_html( honshitsu_academy_t( 'nl_s2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ha-nl__card","layout":{"type":"default"}} -->
<div class="wp-block-group ha-nl__card"><!-- wp:heading {"level":2,"className":"ha-h3"} -->
<h2 class="wp-block-heading ha-h3"><?php echo esc_html( honshitsu_academy_t( 'nl_fh' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-nl__np"} -->
<p class="ha-nl__np"><?php echo esc_html( honshitsu_academy_t( 'nl_fp' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => honshitsu_academy_t( 'email_hello' ),
	'label'   => honshitsu_academy_t( 'forms_email' ),
	'submit'  => honshitsu_academy_t( 'forms_subscribe' ),
	'notice'  => honshitsu_academy_t( 'forms_mail_notice' ),
	'subject' => honshitsu_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
