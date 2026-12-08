<?php
/**
 * Title: Page: newsletter
 * Slug: yobikomi-partners/page-newsletter
 * Categories: yobikomi-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Standalone newsletter page: what you get, a subscribe form slot that works without a plugin, and the notes on how the email works.
 */
?>
<!-- wp:group {"className":"yp-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull yp-pagehead"><!-- wp:group {"className":"yp-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group yp-pagehead__text"><!-- wp:heading {"level":1,"className":"yp-h1"} -->
<h1 class="wp-block-heading yp-h1"><?php echo wp_kses_post( yobikomi_partners_t( 'kada4488d' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"yp-lead"} -->
<p class="yp-lead"><?php echo wp_kses_post( yobikomi_partners_t( 'ka5d95fd1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"yp-sec yp-sec--ink yp-formsec","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull yp-sec yp-sec--ink yp-formsec"><!-- wp:group {"className":"yp-sec__in","layout":{"type":"default"}} -->
<div class="wp-block-group yp-sec__in"><!-- wp:group {"className":"yp-news yp-news--page","layout":{"type":"default"}} -->
<div class="wp-block-group yp-news yp-news--page"><!-- wp:group {"className":"yp-news__text","layout":{"type":"default"}} -->
<div class="wp-block-group yp-news__text"><!-- wp:heading {"level":3,"className":"yp-h3"} -->
<h3 class="wp-block-heading yp-h3"><?php echo wp_kses_post( yobikomi_partners_t( 'k78821573' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"yp-squares"} -->
<ul class="wp-block-list yp-squares"><!-- wp:list-item -->
<li><?php echo wp_kses_post( yobikomi_partners_t( 'k6c386dd1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo wp_kses_post( yobikomi_partners_t( 'k76a6f6e7' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo wp_kses_post( yobikomi_partners_t( 'k97c66add' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"yp-news__form","layout":{"type":"default"}} -->
<div class="wp-block-group yp-news__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@yobikomi.example',
	'label'   => yobikomi_partners_t( 'forms_email' ),
	'submit'  => yobikomi_partners_t( 'forms_subscribe' ),
	'notice'  => yobikomi_partners_t( 'forms_mail_notice' ),
	'subject' => yobikomi_partners_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"yp-sec yp-sec--white yp-sec--page","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull yp-sec yp-sec--white yp-sec--page"><!-- wp:group {"className":"yp-sec__in","layout":{"type":"default"}} -->
<div class="wp-block-group yp-sec__in"><!-- wp:group {"className":"yp-reqgrid","layout":{"type":"default"}} -->
<div class="wp-block-group yp-reqgrid"><!-- wp:group {"className":"yp-reqgrid__text","layout":{"type":"default"}} -->
<div class="wp-block-group yp-reqgrid__text"><!-- wp:heading {"level":2,"className":"yp-h3 yp-h3--card"} -->
<h2 class="wp-block-heading yp-h3 yp-h3--card"><?php echo wp_kses_post( yobikomi_partners_t( 'k78821573' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"yp-body yp-body--slate"} -->
<p class="yp-body yp-body--slate"><?php echo wp_kses_post( yobikomi_partners_t( 'kf02fb7ab' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"yp-body yp-body--slate"} -->
<p class="yp-body yp-body--slate"><?php echo wp_kses_post( yobikomi_partners_t( 'ke024292f' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"yp-h3 yp-h3--card"} -->
<h2 class="wp-block-heading yp-h3 yp-h3--card"><?php echo wp_kses_post( yobikomi_partners_t( 'k0e145efd' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"yp-body yp-body--slate"} -->
<p class="yp-body yp-body--slate"><?php echo wp_kses_post( yobikomi_partners_t( 'k8b73c9bf' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"yp-body yp-body--slate"} -->
<p class="yp-body yp-body--slate"><?php echo wp_kses_post( yobikomi_partners_t( 'k5e12e7a9' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"yp-reqgrid__photo","layout":{"type":"default"}} -->
<div class="wp-block-group yp-reqgrid__photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo yobikomi_partners_img( '13-note-lanyards.webp' ); ?>" alt="<?php echo esc_attr( yobikomi_partners_t( 'a15bb68d3' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
