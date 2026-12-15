<?php
/**
 * Title: Home: book a rehearsal and calendar notice
 * Slug: hatsugen-studio/front-book
 * Categories: hatsugen-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink band: one large slot bar with the address and hours at the left; the calendar notice email slot at the right on dark tokens.
 */
?>
<!-- wp:group {"anchor":"book","tagName":"section","align":"full","className":"hs-sec hs-sec--ink hs-sec--book","layout":{"type":"default"}} -->
<section id="book" class="wp-block-group alignfull hs-sec hs-sec--ink hs-sec--book"><!-- wp:group {"className":"hs-in hs-book","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in hs-book"><!-- wp:group {"className":"hs-book__l","layout":{"type":"default"}} -->
<div class="wp-block-group hs-book__l"><!-- wp:heading {"className":"hs-book__t"} -->
<h2 class="wp-block-heading hs-book__t"><?php echo esc_html( hatsugen_studio_t( 'book_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hs-prose hs-prose--dark"} -->
<p class="hs-prose hs-prose--dark"><?php echo esc_html( hatsugen_studio_t( 'book_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="hs-slot hs-slot--large" href="/booking/"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'cta_book' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-book__r","layout":{"type":"default"}} -->
<div class="wp-block-group hs-book__r"><!-- wp:heading {"level":3,"className":"hs-book__nt"} -->
<h3 class="wp-block-heading hs-book__nt"><?php echo esc_html( hatsugen_studio_t( 'notice_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hs-book__np"} -->
<p class="hs-book__np"><?php echo esc_html( hatsugen_studio_t( 'notice_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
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
