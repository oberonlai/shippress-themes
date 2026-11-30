<?php
/**
 * Title: Front: visit the north window
 * Slug: moku-floors/front-visit
 * Categories: moku-floors
 * Keywords: flooring, showroom
 * Viewport Width: 1440
 * Inserter: no
 * Description: Second arc band with hours, address, buttons and the Floor Notes subscribe slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mk-arcband mk-arcband--visit","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mk-arcband mk-arcband--visit"><!-- wp:group {"className":"mk-arc__cap","layout":{"type":"default"},"metadata":{"name":"Arc cap"}} -->
<div class="wp-block-group mk-arc__cap"></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"mk-ghost"} -->
<p class="mk-ghost" aria-hidden="true"><?php echo esc_html( moku_floors_t( 'ghost_day' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"mk-wrap mk-wrap--band","layout":{"type":"default"}} -->
<div class="wp-block-group mk-wrap mk-wrap--band"><!-- wp:group {"className":"mk-titlerow ","layout":{"type":"default"}} -->
<div class="wp-block-group mk-titlerow "><!-- wp:heading {"level":2,"className":"mk-title"} -->
<h2 class="wp-block-heading mk-title"><?php echo esc_html( moku_floors_t( 's10_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-sub"} -->
<p class="mk-sub"><?php echo esc_html( moku_floors_t( 's10_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-visit__cols","layout":{"type":"default"}} -->
<div class="wp-block-group mk-visit__cols"><!-- wp:group {"className":"mk-visit__l","layout":{"type":"default"}} -->
<div class="wp-block-group mk-visit__l"><!-- wp:paragraph {"className":"mk-body mk-hours"} -->
<p class="mk-body mk-hours"><?php echo esc_html( moku_floors_t( 's10_hours' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 's10_addr' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"mk-btns mk-btns--row"} -->
<div class="wp-block-buttons mk-btns mk-btns--row"><!-- wp:button {"className":"mk-pill mk-pill--fill"} -->
<div class="wp-block-button mk-pill mk-pill--fill"><a class="wp-block-button__link wp-element-button" href="<?php echo moku_floors_url( '/visit/#book' ); ?>"><?php echo esc_html( moku_floors_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"mk-pill"} -->
<div class="wp-block-button mk-pill"><a class="wp-block-button__link wp-element-button" href="tel:0402185560"><?php echo esc_html( moku_floors_t( 's10_call' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-notes","layout":{"type":"default"}} -->
<div class="wp-block-group mk-notes"><!-- wp:heading {"level":3,"className":"mk-notes__t"} -->
<h3 class="wp-block-heading mk-notes__t"><?php echo esc_html( moku_floors_t( 's10_nl_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 's10_nl_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"mk-nlform","layout":{"type":"default"}} -->
<div class="wp-block-group mk-nlform"><?php echo shippress_form_slot( array(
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
