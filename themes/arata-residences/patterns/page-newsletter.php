<?php
/**
 * Title: Page: Newsletter
 * Slug: arata-residences/page-newsletter
 * Categories: arata-residences
 * Keywords: hotel, crew, page-newsletter
 * Viewport Width: 1440
 * Inserter: no
 * Description: Newsletter: page head, what the Monday letter is, the newsletter form slot on navy, and a sample of the weeks posted.
 */
?>
<!-- wp:group {"className":"ar-pagehead ar-pagehead--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-pagehead ar-pagehead--plain"><!-- wp:group {"className":"ar-in ar-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-pagehead__in"><!-- wp:heading {"level":1,"className":"ar-h1 ar-h1--page"} -->
<h1 class="wp-block-heading ar-h1 ar-h1--page"><?php echo esc_html( arata_residences_t( 'ci_newsletter_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-pagehead__lede"} -->
<p class="ar-pagehead__lede"><?php echo esc_html( arata_residences_t( 'ci_newsletter_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--white"><!-- wp:group {"className":"ar-wide ar-split","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-split"><!-- wp:group {"className":"ar-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--32"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--32"><img src="<?php echo arata_residences_img( 'img-15-yard.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_p15' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__text"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_newsletter_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_newsletter_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_newsletter_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-letter ar-dark","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-letter ar-dark"><!-- wp:group {"className":"ar-in ar-letter__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-letter__grid"><!-- wp:group {"className":"ar-letter__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-letter__text"><!-- wp:heading {"level":2,"className":"ar-h2 ar-h2--light"} -->
<h2 class="wp-block-heading ar-h2 ar-h2--light"><?php echo esc_html( arata_residences_t( 'news_band_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-intro ar-intro--light"} -->
<p class="ar-intro ar-intro--light"><?php echo esc_html( arata_residences_t( 'letter_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group ar-letter__form"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'crew@arata-residences.example', 'label' => arata_residences_t( 'forms_email' ), 'submit' => arata_residences_t( 'forms_subscribe' ), 'notice' => arata_residences_t( 'forms_mail_notice' ), 'subject' => arata_residences_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--white"><!-- wp:group {"className":"ar-wide ar-trow","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-trow"><!-- wp:group {"className":"ar-trow__h","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__h"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_newsletter_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-trow__b","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__b"><!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_newsletter_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_newsletter_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
