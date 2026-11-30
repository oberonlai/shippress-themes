<?php
/**
 * Title: Inner: Contact
 * Slug: moku-floors/inner-contact
 * Categories: moku-floors
 * Keywords: flooring, showroom
 * Viewport Width: 1440
 * Inserter: no
 * Description: Inner: Contact
 */
?>
<!-- wp:group {"className":"mk-wrap mk-intro","layout":{"type":"default"}} -->
<div class="wp-block-group mk-wrap mk-intro"><!-- wp:paragraph {"className":"mk-lede mk-lede--wide"} -->
<p class="mk-lede mk-lede--wide"><?php echo esc_html( moku_floors_t( 'i_contact_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"mk-sec mk-contact","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mk-sec mk-contact"><!-- wp:group {"className":"mk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mk-wrap"><!-- wp:group {"className":"mk-contactimg","layout":{"type":"default"}} -->
<div class="wp-block-group mk-contactimg"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mk-contactimg__img"} -->
<figure class="wp-block-image size-full mk-contactimg__img"><img src="<?php echo moku_floors_img( 'p04.webp' ); ?>" alt="<?php echo moku_floors_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-cols3","layout":{"type":"default"}} -->
<div class="wp-block-group mk-cols3"><!-- wp:group {"className":"mk-col3","layout":{"type":"default"}} -->
<div class="wp-block-group mk-col3"><!-- wp:heading {"level":2,"className":"mk-title mk-title--s"} -->
<h2 class="wp-block-heading mk-title mk-title--s"><?php echo esc_html( moku_floors_t( 'i_contact_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 'i_contact_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 'i_contact_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-col3","layout":{"type":"default"}} -->
<div class="wp-block-group mk-col3"><!-- wp:heading {"level":2,"className":"mk-title mk-title--s"} -->
<h2 class="wp-block-heading mk-title mk-title--s"><?php echo esc_html( moku_floors_t( 'i_contact_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 'i_contact_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 'i_contact_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-col3","layout":{"type":"default"}} -->
<div class="wp-block-group mk-col3"><!-- wp:heading {"level":2,"className":"mk-title mk-title--s"} -->
<h2 class="wp-block-heading mk-title mk-title--s"><?php echo esc_html( moku_floors_t( 'i_contact_s3_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 'i_contact_s3_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 'i_contact_s3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"mk-sec mk-contactform","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mk-sec mk-contactform"><!-- wp:group {"className":"mk-wrap mk-wrap--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group mk-wrap mk-wrap--narrow"><!-- wp:group {"className":"mk-titlerow","layout":{"type":"default"}} -->
<div class="wp-block-group mk-titlerow"><!-- wp:heading {"level":2,"className":"mk-title"} -->
<h2 class="wp-block-heading mk-title"><?php echo esc_html( moku_floors_t( 'i_contact_form_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-sub"} -->
<p class="mk-sub"><?php echo esc_html( moku_floors_t( 'i_contact_form_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group mk-formbox"><?php
ob_start();
?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"mk-pill mk-pill-fill"} -->
<div class="wp-block-button mk-pill mk-pill-fill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@moku-floors.example?subject=<?php echo rawurlencode( moku_floors_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( moku_floors_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"mk-note"} -->
<p class="mk-note"><?php echo esc_html( moku_floors_t( 'forms_contact_note' ) ); ?></p>
<!-- /wp:paragraph -->
<?php
$mk_fallback = ob_get_clean();
echo shippress_form_slot( array(
	'kind'     => 'contact',
	'fallback' => $mk_fallback,
	'email'    => 'hello@moku-floors.example',
	'subject'  => moku_floors_t( 'forms_contact_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
