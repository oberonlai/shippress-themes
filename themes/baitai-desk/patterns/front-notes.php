<?php
/**
 * Title: Front: case notes and Rate Notes
 * Slug: baitai-desk/front-notes
 * Categories: baitai-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: White block: the three latest case notes as cards (3:2 photograph, micro-label with category and date, title) and the Rate Notes strip with an email field and submit.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"bd-sec bd-sec--white bd-notes","layout":{"type":"default"},"anchor":"notes"} -->
<section id="notes" class="wp-block-group alignfull bd-sec bd-sec--white bd-notes"><!-- wp:group {"className":"bd-sec__in","layout":{"type":"default"}} -->
<div class="wp-block-group bd-sec__in"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro"><?php echo wp_kses_post( baitai_desk_t( 'k2e163311' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule"><?php echo wp_kses_post( baitai_desk_t( 'k27cb8ed0' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"bd-cards"} -->
<div class="wp-block-query bd-cards"><!-- wp:post-template {"className":"sp-stagger","layout":{"type":"default"}} -->
<!-- wp:group {"className":"bd-note sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group bd-note sp-reveal sp-reveal--up"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"bd-note__img"} /-->
<!-- wp:group {"className":"bd-note__meta","layout":{"type":"default"}} -->
<div class="wp-block-group bd-note__meta"><!-- wp:post-terms {"term":"category","className":"bd-tag"} /-->
<!-- wp:post-date {"format":"j M","className":"bd-tag"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"level":3,"className":"bd-note__title"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --><!-- wp:group {"className":"bd-news","layout":{"type":"default"}} -->
<div class="wp-block-group bd-news"><!-- wp:group {"className":"bd-news__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-news__text"><!-- wp:heading {"level":3,"className":"bd-h3"} -->
<h3 class="wp-block-heading bd-h3"><?php echo wp_kses_post( baitai_desk_t( 'k6b0e2765' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body"><?php echo wp_kses_post( baitai_desk_t( 'kf1622849' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"bd-news__form","layout":{"type":"default"}} -->
<div class="wp-block-group bd-news__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'desk@baitaidesk.example',
	'label'   => baitai_desk_t( 'forms_email' ),
	'submit'  => baitai_desk_t( 'forms_subscribe' ),
	'notice'  => baitai_desk_t( 'forms_mail_notice' ),
	'subject' => baitai_desk_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
