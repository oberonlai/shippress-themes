<?php
/**
 * Title: Page: newsletter
 * Slug: koeage-academy/page-newsletter
 * Categories: koeage-academy
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Photo head, a centred white panel holding the Rehearsal Notes newsletter slot, what you get and a privacy line.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-phead ka-phead--photo","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-phead ka-phead--photo"><!-- wp:group {"className":"ka-cut ka-cut--head","layout":{"type":"default"}} -->
<div class="wp-block-group ka-cut ka-cut--head"><!-- wp:group {"className":"sp-parallax ka-cut__layer","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax ka-cut__layer"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo koeage_academy_img( 'j1.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_j1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-phead__in"><!-- wp:group {"className":"ka-phead__copy","layout":{"type":"default"}} -->
<div class="wp-block-group ka-phead__copy"><!-- wp:paragraph {"className":"ka-tab"} -->
<p class="ka-tab"><?php echo esc_html( koeage_academy_t( 'tab_news' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"ka-h1"} -->
<h1 class="wp-block-heading ka-h1"><?php echo esc_html( koeage_academy_t( 'newsletter_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ka-lead"} -->
<p class="ka-lead"><?php echo esc_html( koeage_academy_t( 'pg_newsletter_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-nlsec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-nlsec"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:group {"className":"ka-panel ka-panel--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group ka-panel ka-panel--narrow"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => koeage_academy_t( 'email_hello' ),
	'label'   => koeage_academy_t( 'forms_email' ),
	'submit'  => koeage_academy_t( 'forms_subscribe' ),
	'notice'  => koeage_academy_t( 'forms_mail_notice' ),
	'subject' => koeage_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-prose ka-sec--band","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-prose ka-sec--band"><!-- wp:group {"className":"ka-wrap ka-prose__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-prose__in"><!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--left"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--left"><?php echo esc_html( koeage_academy_t( 'newsletter_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'newsletter_s1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ka-h3"} -->
<h3 class="wp-block-heading ka-h3"><?php echo esc_html( koeage_academy_t( 'nl_recent_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:html -->
<ul class="ka-bullets ka-bullets--recent"><li><?php echo esc_html( koeage_academy_t( 'nl_r1' ) ); ?></li><li><?php echo esc_html( koeage_academy_t( 'nl_r2' ) ); ?></li><li><?php echo esc_html( koeage_academy_t( 'nl_r3' ) ); ?></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-prose","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-prose"><!-- wp:group {"className":"ka-wrap ka-prose__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-prose__in"><!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--left"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--left"><?php echo esc_html( koeage_academy_t( 'newsletter_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'newsletter_s2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
