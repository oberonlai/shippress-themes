<?php
/**
 * Title: Front: notes and the letter
 * Slug: ajiwai-pictures/front-notes
 * Categories: ajiwai-pictures
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three recent notes as dated rows, then the newsletter form slot.
 */
?>
<!-- wp:group {"className":"aj-sec aj-notes","layout":{"type":"default"},"tagName":"section","align":"full","anchor":"notes"} -->
<section id="notes" class="wp-block-group alignfull aj-sec aj-notes"><!-- wp:group {"className":"aj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group aj-wrap"><!-- wp:paragraph {"className":"aj-label"} -->
<p class="aj-label"><?php echo wp_kses_post( ajiwai_pictures_t( 'kf4c6f851' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"aj-h2"} -->
<h2 class="wp-block-heading aj-h2"><?php echo wp_kses_post( ajiwai_pictures_t( 'k98bc0fc6' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"aj-list aj-notes__list"} -->
<div class="wp-block-query aj-list aj-notes__list"><!-- wp:post-template -->
<!-- wp:group {"className":"aj-row aj-row--note","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--note"><!-- wp:post-date {"format":"d.m","className":"aj-row__n"} /--><!-- wp:post-terms {"term":"category","className":"aj-row__lab"} /--><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:post-title {"isLink":true,"level":3,"className":"aj-row__title"} /--></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"aj-row__val"} -->
<p class="aj-row__val"><?php echo wp_kses_post( ajiwai_pictures_t( 'k4e13bdb3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --><!-- wp:group {"className":"aj-letter","layout":{"type":"default"},"anchor":"letter"} -->
<div id="letter" class="wp-block-group aj-letter"><!-- wp:group {"className":"aj-letter__text","layout":{"type":"default"}} -->
<div class="wp-block-group aj-letter__text"><!-- wp:paragraph {"className":"aj-label"} -->
<p class="aj-label"><?php echo wp_kses_post( ajiwai_pictures_t( 'k7a93eaa6' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"aj-h3"} -->
<h3 class="wp-block-heading aj-h3"><?php echo wp_kses_post( ajiwai_pictures_t( 'k87999cdc' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"aj-body"} -->
<p class="aj-body"><?php echo wp_kses_post( ajiwai_pictures_t( 'k53d7073f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group aj-letter__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@ajiwai-pictures.example',
	'label'   => ajiwai_pictures_t( 'forms_email' ),
	'submit'  => ajiwai_pictures_t( 'forms_subscribe' ),
	'notice'  => ajiwai_pictures_t( 'forms_mail_notice' ),
	'subject' => ajiwai_pictures_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
