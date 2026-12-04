<?php
/**
 * Title: Front: book a discovery recording and The Listening Notes
 * Slug: jikai-audio/front-book
 * Categories: jikai-audio
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: A cool grey band with 40px top corners split by a hairline: the one way in (title, two sentences, facts line and the booking pill) beside the Listening Notes newsletter with a real email field and submit.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--book","anchor":"book","layout":{"type":"default"}} -->
<section id="book" class="wp-block-group alignfull ja-sec ja-sec--book"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-book","layout":{"type":"default"}} -->
<div class="wp-block-group ja-book"><!-- wp:group {"className":"ja-book__l","layout":{"type":"default"}} -->
<div class="wp-block-group ja-book__l"><!-- wp:paragraph {"className":"ja-eyebrow"} -->
<p class="ja-eyebrow"><?php echo esc_html( jikai_audio_t( 'bk_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ja-book__h"} -->
<h2 class="wp-block-heading ja-book__h"><?php echo esc_html( jikai_audio_t( 'bk_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-prose"} -->
<p class="ja-prose"><?php echo esc_html( jikai_audio_t( 'bk_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-book__facts"} -->
<p class="ja-book__facts"><?php echo esc_html( jikai_audio_t( 'bk_facts' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="ja-pd" href="<?php echo jikai_audio_url( '/book/' ); ?>"><span class="ja-pd__pill"><?php echo esc_html( jikai_audio_t( 'cta_book' ) ); ?></span><span class="ja-pd__disc"><svg viewBox="0 0 22 22" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h15M12.5 5.5L18 11l-5.5 5.5"/></svg></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-book__r","layout":{"type":"default"}} -->
<div class="wp-block-group ja-book__r"><!-- wp:heading {"level":3,"className":"ja-book__nh"} -->
<h3 class="wp-block-heading ja-book__nh"><?php echo esc_html( jikai_audio_t( 'nl_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-book__np"} -->
<p class="ja-book__np"><?php echo esc_html( jikai_audio_t( 'nl_p' ) ); ?></p>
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
<!-- /wp:group --></section>
<!-- /wp:group -->
