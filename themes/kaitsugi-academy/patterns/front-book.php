<?php
/**
 * Title: Home: book a table
 * Slug: kaitsugi-academy/front-book
 * Categories: kaitsugi-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink band: repeated booking bar, contact lines and the waitlist slot on dark tokens.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-sec--ink","anchor":"book","layout":{"type":"default"}} -->
<section id="book" class="wp-block-group alignfull ka-sec ka-sec--ink"><!-- wp:group {"className":"ka-in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-in"><!-- wp:paragraph {"className":"ka-eyebrow ka-eyebrow--light"} -->
<p class="ka-eyebrow ka-eyebrow--light"><?php echo esc_html( kaitsugi_academy_t( 'bk_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--light"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--light"><?php echo esc_html( kaitsugi_academy_t( 'bk_h2' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"ka-bar","layout":{"type":"default"}} -->
<div class="wp-block-group ka-bar"><!-- wp:group {"className":"ka-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group ka-bar__c"><!-- wp:paragraph {"className":"ka-bar__l"} -->
<p class="ka-bar__l"><?php echo esc_html( kaitsugi_academy_t( 'bar_l1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ka-bar__v"} -->
<p class="ka-bar__v"><?php echo esc_html( kaitsugi_academy_t( 'bar_v1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ka-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group ka-bar__c"><!-- wp:paragraph {"className":"ka-bar__l"} -->
<p class="ka-bar__l"><?php echo esc_html( kaitsugi_academy_t( 'bar_l2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ka-bar__v"} -->
<p class="ka-bar__v"><?php echo esc_html( kaitsugi_academy_t( 'bar_v2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ka-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group ka-bar__c"><!-- wp:paragraph {"className":"ka-bar__l"} -->
<p class="ka-bar__l"><?php echo esc_html( kaitsugi_academy_t( 'bar_l3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ka-bar__v"} -->
<p class="ka-bar__v"><?php echo esc_html( kaitsugi_academy_t( 'bar_v3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:buttons {"className":"ka-btns"} -->
<div class="wp-block-buttons ka-btns"><!-- wp:button {"className":"ka-btn ka-btn--amber"} -->
<div class="wp-block-button ka-btn ka-btn--amber"><a class="wp-block-button__link wp-element-button" href="/booking/"><?php echo esc_html( kaitsugi_academy_t( 'cta_book' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ka-book__cols","layout":{"type":"default"}} -->
<div class="wp-block-group ka-book__cols"><!-- wp:group {"className":"ka-book__l","layout":{"type":"default"}} -->
<div class="wp-block-group ka-book__l"><!-- wp:paragraph {"className":"ka-book__p"} -->
<p class="ka-book__p"><?php echo esc_html( kaitsugi_academy_t( 'book_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ka-book__p"} -->
<p class="ka-book__p"><a class="ka-book__mail" href="mailto:tables@kaitsugi-academy.example">tables@kaitsugi-academy.example</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ka-book__p"} -->
<p class="ka-book__p"><a href="/booking/"><?php echo esc_html( kaitsugi_academy_t( 'book_link' ) ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ka-book__r","layout":{"type":"default"}} -->
<div class="wp-block-group ka-book__r"><!-- wp:heading {"level":3,"className":"ka-book__nh"} -->
<h3 class="wp-block-heading ka-book__nh"><?php echo esc_html( kaitsugi_academy_t( 'nl_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ka-book__p"} -->
<p class="ka-book__p"><?php echo esc_html( kaitsugi_academy_t( 'nl_line' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'tables@kaitsugi-academy.example',
	'label'   => kaitsugi_academy_t( 'forms_email' ),
	'submit'  => kaitsugi_academy_t( 'forms_subscribe' ),
	'notice'  => kaitsugi_academy_t( 'forms_mail_notice' ),
	'subject' => kaitsugi_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
