<?php
/**
 * Title: Front: floor notes and newsletter
 * Slug: yobikomi-partners/front-notes
 * Categories: yobikomi-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: White block: the three latest floor notes as framed cards (3:2 photograph, category and date, title), then an ink panel with the Floor Notes email field and submit.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"yp-sec yp-sec--white yp-notes","layout":{"type":"default"},"anchor":"notes"} -->
<section id="notes" class="wp-block-group alignfull yp-sec yp-sec--white yp-notes"><!-- wp:group {"className":"yp-sec__in","layout":{"type":"default"}} -->
<div class="wp-block-group yp-sec__in"><!-- wp:group {"className":"yp-sechead","layout":{"type":"default"}} -->
<div class="wp-block-group yp-sechead"><!-- wp:group {"className":"yp-sechead__title","layout":{"type":"default"}} -->
<div class="wp-block-group yp-sechead__title"><!-- wp:paragraph {"className":"yp-micro"} -->
<p class="yp-micro"><?php echo wp_kses_post( yobikomi_partners_t( 'kc741077b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"yp-h2"} -->
<h2 class="wp-block-heading yp-h2"><?php echo wp_kses_post( yobikomi_partners_t( 'kcdf2afc2' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"yp-sechead__side","layout":{"type":"default"}} -->
<div class="wp-block-group yp-sechead__side"><!-- wp:paragraph {"className":"yp-link"} -->
<p class="yp-link"><a href="/notes/"><?php echo wp_kses_post( yobikomi_partners_t( 'k363636a3' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"yp-cards"} -->
<div class="wp-block-query yp-cards"><!-- wp:post-template {"className":"sp-stagger","layout":{"type":"default"}} -->
<!-- wp:group {"className":"yp-note sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group yp-note sp-reveal sp-reveal--up"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"yp-note__img"} /-->
<!-- wp:group {"className":"yp-note__body","layout":{"type":"default"}} -->
<div class="wp-block-group yp-note__body"><!-- wp:group {"className":"yp-note__meta","layout":{"type":"default"}} -->
<div class="wp-block-group yp-note__meta"><!-- wp:post-terms {"term":"category","className":"yp-micro"} /-->
<!-- wp:post-date {"format":"j M Y","className":"yp-micro"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"level":3,"className":"yp-note__title"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --><!-- wp:group {"className":"yp-news","layout":{"type":"default"}} -->
<div class="wp-block-group yp-news"><!-- wp:group {"className":"yp-news__text","layout":{"type":"default"}} -->
<div class="wp-block-group yp-news__text"><!-- wp:heading {"level":3,"className":"yp-h3"} -->
<h3 class="wp-block-heading yp-h3"><?php echo wp_kses_post( yobikomi_partners_t( 'ke9e01a4a' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"yp-body yp-body--sky"} -->
<p class="yp-body yp-body--sky"><?php echo wp_kses_post( yobikomi_partners_t( 'kde46684e' ) ); ?></p>
<!-- /wp:paragraph --></div>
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
<!-- /wp:group -->
