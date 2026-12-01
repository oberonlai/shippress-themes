<?php
/**
 * Title: Page: Bench Notes newsletter
 * Slug: hama-marine/page-newsletter
 * Categories: hama-marine
 * Keywords: chandlery, rope, coatings, hardware
 * Viewport Width: 1440
 * Inserter: no
 * Description: Page: Bench Notes newsletter
 */
?>
<!-- wp:group {"className":"hm-sec hm-sec--s hm-sec--first","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s hm-sec--first"><!-- wp:group {"className":"hm-in hm-in--wide","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-in--wide"><!-- wp:group {"className":"hm-wide2","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wide2"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-wide2__img"} -->
<figure class="wp-block-image size-full hm-wide2__img"><img src="<?php echo hama_marine_img( 'p11-testboards.webp' ); ?>" alt="<?php echo hama_marine_a( 'alt_p11' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"hm-intro"} -->
<p class="hm-intro"><?php echo esc_html( hama_marine_t( 'newsletter_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec hm-sec--s","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s"><!-- wp:group {"className":"hm-in hm-split","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-split"><!-- wp:group {"className":"hm-news-l","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-l"><!-- wp:heading {"level":2,"className":"hm-h2 hm-h2--side"} -->
<h2 class="wp-block-heading hm-h2 hm-h2--side"><?php echo esc_html( hama_marine_t( 'newsletter_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-news-r","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-r"><!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'newsletter_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'newsletter_s1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'newsletter_s1_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec hm-sec--s hm-sec--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s hm-sec--pale"><!-- wp:group {"className":"hm-in hm-split","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-split"><!-- wp:group {"className":"hm-news-l","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-l"><!-- wp:heading {"level":2,"className":"hm-h2 hm-h2--side"} -->
<h2 class="wp-block-heading hm-h2 hm-h2--side"><?php echo esc_html( hama_marine_t( 'newsletter_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-news-r","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-r"><!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'newsletter_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'newsletter_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec hm-sec--s","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s"><!-- wp:group {"className":"hm-in hm-split","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-split"><!-- wp:group {"className":"hm-news-l","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-l"><!-- wp:heading {"level":2,"className":"hm-h2 hm-h2--side"} -->
<h2 class="wp-block-heading hm-h2 hm-h2--side"><?php echo esc_html( hama_marine_t( 'newsletter_s3_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-news-r","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-r"><!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'newsletter_s3_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'newsletter_s3_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div class="hm-notes__form hm-notes__form--l"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'notes@hama-marine.example',
	'label'   => hama_marine_t( 'forms_email' ),
	'submit'  => hama_marine_t( 'forms_subscribe' ),
	'notice'  => hama_marine_t( 'forms_mail_notice' ),
	'subject' => hama_marine_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
