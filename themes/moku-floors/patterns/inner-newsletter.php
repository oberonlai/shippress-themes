<?php
/**
 * Title: Inner: Floor Notes
 * Slug: moku-floors/inner-newsletter
 * Categories: moku-floors
 * Keywords: flooring, showroom
 * Viewport Width: 1440
 * Inserter: no
 * Description: Inner: Floor Notes
 */
?>
<!-- wp:group {"className":"mk-wrap mk-intro","layout":{"type":"default"}} -->
<div class="wp-block-group mk-wrap mk-intro"><!-- wp:paragraph {"className":"mk-lede mk-lede--wide"} -->
<p class="mk-lede mk-lede--wide"><?php echo esc_html( moku_floors_t( 'i_newsletter_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"mk-arcband mk-arcband--notes","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mk-arcband mk-arcband--notes"><!-- wp:group {"className":"mk-arc__cap","layout":{"type":"default"},"metadata":{"name":"Arc cap"}} -->
<div class="wp-block-group mk-arc__cap"></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-wrap mk-wrap--band","layout":{"type":"default"}} -->
<div class="wp-block-group mk-wrap mk-wrap--band"><!-- wp:group {"className":"mk-notespanel","layout":{"type":"default"}} -->
<div class="wp-block-group mk-notespanel"><!-- wp:group {"className":"mk-notespanel__l","layout":{"type":"default"}} -->
<div class="wp-block-group mk-notespanel__l"><!-- wp:heading {"level":2,"className":"mk-title"} -->
<h2 class="wp-block-heading mk-title"><?php echo esc_html( moku_floors_t( 'i_newsletter_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 'i_newsletter_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 'i_newsletter_s1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mk-notespanel__img"} -->
<figure class="wp-block-image size-full mk-notespanel__img"><img src="<?php echo moku_floors_img( 'p06.webp' ); ?>" alt="<?php echo moku_floors_a( 'alt_p06' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-notespanel__r","layout":{"type":"default"}} -->
<div class="wp-block-group mk-notespanel__r"><!-- wp:heading {"level":2,"className":"mk-title"} -->
<h2 class="wp-block-heading mk-title"><?php echo esc_html( moku_floors_t( 'i_newsletter_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 'i_newsletter_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 'i_newsletter_s2_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"mk-formbox mk-notes","layout":{"type":"default"}} -->
<div class="wp-block-group mk-formbox mk-notes"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@moku-floors.example',
	'label'   => moku_floors_t( 'forms_email' ),
	'submit'  => moku_floors_t( 'forms_subscribe' ),
	'notice'  => moku_floors_t( 'forms_mail_notice' ),
	'subject' => moku_floors_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
