<?php
/**
 * Title: Page: newsletter
 * Slug: hatsugen-studio/page-newsletter
 * Categories: hatsugen-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Calendar notice: email signup slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-sec hs-sec--band hs-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-sec hs-sec--band hs-phead"><!-- wp:group {"className":"hs-in hs-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in hs-phead__in"><!-- wp:group {"className":"hs-rail hs-rail--mini","layout":{"type":"default"}} -->
<div class="wp-block-group hs-rail hs-rail--mini"><!-- wp:html -->
<a class="hs-rail__nav" href="/booking/"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M5 15l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg><span><?php echo esc_html( hatsugen_studio_t( 'pg_booking' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"hs-rail__date"} -->
<p class="hs-rail__date"><?php echo esc_html( hatsugen_studio_t( 'pg_newsletter' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hs-rail__n"} -->
<p class="hs-rail__n">18</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<span class="hs-rail__dots" aria-hidden="true"><i></i><i></i></span>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"hs-rail__n"} -->
<p class="hs-rail__n">00</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<a class="hs-rail__nav" href="/"><span><?php echo esc_html( hatsugen_studio_t( 'pg_home' ) ); ?></span><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M5 9l7 7 7-7" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hs-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group hs-phead__text"><!-- wp:paragraph {"className":"hs-eyebrow"} -->
<p class="hs-eyebrow"><?php echo esc_html( hatsugen_studio_t( 'p_newsletter_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"hs-h1 hs-h1--page"} -->
<h1 class="wp-block-heading hs-h1 hs-h1--page"><?php echo esc_html( hatsugen_studio_t( 'p_newsletter_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-lead hs-phead__lead"} -->
<p class="hs-lead hs-phead__lead"><?php echo esc_html( hatsugen_studio_t( 'p_newsletter_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"hs-sec hs-sec--ink hs-sec--book hs-sec--bookpage","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-sec hs-sec--ink hs-sec--book hs-sec--bookpage"><!-- wp:group {"className":"hs-in hs-book","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in hs-book"><!-- wp:group {"className":"hs-book__l","layout":{"type":"default"}} -->
<div class="wp-block-group hs-book__l"><!-- wp:heading {"level":3,"className":"hs-sub-h"} -->
<h3 class="wp-block-heading hs-sub-h"><?php echo esc_html( hatsugen_studio_t( 'p_newsletter_1_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-prose hs-prose--dark"} -->
<p class="hs-prose hs-prose--dark"><?php echo esc_html( hatsugen_studio_t( 'p_newsletter_1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hs-book__r","layout":{"type":"default"}} -->
<div class="wp-block-group hs-book__r"><!-- wp:heading {"className":"hs-book__nt"} -->
<h2 class="wp-block-heading hs-book__nt"><?php echo esc_html( hatsugen_studio_t( 'notice_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-book__np"} -->
<p class="hs-book__np"><?php echo esc_html( hatsugen_studio_t( 'notice_p' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'studio@hatsugen-studio.example',
	'label'   => hatsugen_studio_t( 'forms_email' ),
	'submit'  => hatsugen_studio_t( 'forms_subscribe' ),
	'notice'  => hatsugen_studio_t( 'forms_mail_notice' ),
	'subject' => hatsugen_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
