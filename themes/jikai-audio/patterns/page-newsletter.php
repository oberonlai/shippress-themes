<?php
/**
 * Title: Page: Newsletter
 * Slug: jikai-audio/page-newsletter
 * Categories: jikai-audio
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Newsletter page: a plain wine head, three short text blocks on what The Listening Notes contains, a sample issue and privacy, and beside them a photograph and the newsletter form slot with a real email field and submit.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ja-phead ja-phead--simple","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-phead ja-phead--simple"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:paragraph {"className":"ja-ihead__eyebrow"} -->
<p class="ja-ihead__eyebrow"><?php echo esc_html( jikai_audio_t( 'nw_eb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ja-h1 ja-h1--page"} -->
<h1 class="wp-block-heading ja-h1 ja-h1--page"><?php echo esc_html( jikai_audio_t( 'nw_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-phead__lede"} -->
<p class="ja-phead__lede"><?php echo esc_html( jikai_audio_t( 'nw_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--rows ja-sec--first","anchor":"subscribe","layout":{"type":"default"}} -->
<section id="subscribe" class="wp-block-group alignfull ja-sec ja-sec--rows ja-sec--first"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-nl","layout":{"type":"default"}} -->
<div class="wp-block-group ja-nl"><!-- wp:group {"className":"ja-nl__main","layout":{"type":"default"}} -->
<div class="wp-block-group ja-nl__main"><!-- wp:group {"className":"ja-nl__b","layout":{"type":"default"}} -->
<div class="wp-block-group ja-nl__b"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'nw_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose"} -->
<p class="ja-prose"><?php echo esc_html( jikai_audio_t( 'nw_s1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose"} -->
<p class="ja-prose"><?php echo esc_html( jikai_audio_t( 'nw_s1_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-nl__b","layout":{"type":"default"}} -->
<div class="wp-block-group ja-nl__b"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'nw_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose"} -->
<p class="ja-prose"><?php echo esc_html( jikai_audio_t( 'nw_s2_1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-nl__b","layout":{"type":"default"}} -->
<div class="wp-block-group ja-nl__b"><!-- wp:heading {"level":2,"className":"ja-h3"} -->
<h2 class="wp-block-heading ja-h3"><?php echo esc_html( jikai_audio_t( 'nw_s3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose"} -->
<p class="ja-prose"><?php echo esc_html( jikai_audio_t( 'nw_s3_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose"} -->
<p class="ja-prose"><?php echo esc_html( jikai_audio_t( 'nw_s3_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-prose"} -->
<p class="ja-prose"><?php echo esc_html( jikai_audio_t( 'nw_s3_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-nl__side","layout":{"type":"default"}} -->
<div class="wp-block-group ja-nl__side"><!-- wp:html -->
<figure class="ja-nl__fig"><img src="<?php echo jikai_audio_img( 'p17.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p17' ); ?>" width="1200" height="628" loading="eager"/></figure>
<!-- /wp:html --><!-- wp:group {"className":"ja-formbox ja-formbox--news","layout":{"type":"default"}} -->
<div class="wp-block-group ja-formbox ja-formbox--news"><!-- wp:heading {"level":3,"className":"ja-info__h"} -->
<h3 class="wp-block-heading ja-info__h"><?php echo esc_html( jikai_audio_t( 'nw_fh' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-nl__np"} -->
<p class="ja-nl__np"><?php echo esc_html( jikai_audio_t( 'nw_fp' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => jikai_audio_t( 'email_hello' ),
	'label'   => jikai_audio_t( 'forms_email' ),
	'submit'  => jikai_audio_t( 'forms_subscribe' ),
	'notice'  => jikai_audio_t( 'forms_mail_notice' ),
	'subject' => jikai_audio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
