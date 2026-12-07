<?php
/**
 * Title: Template: single note
 * Slug: nedan-partners/tpl-single
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Inserter: no
 * Description: Slate title bar, the note and the newsletter card.
 */
?>
<!-- wp:group {"className":"np-bar","layout":{"type":"default"}} -->
<div class="wp-block-group np-bar"><!-- wp:post-terms {"term":"category","className":"np-eyebrow"} /-->
<!-- wp:post-title {"level":1,"className":"np-h1 np-h1--in"} /-->
<!-- wp:post-date {"className":"np-lede np-lede--in"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-in np-in--post","layout":{"type":"default"}} -->
<div class="wp-block-group np-in np-in--post"><!-- wp:post-featured-image {"className":"np-post__img"} /-->
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"np-tags"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap"><!-- wp:group {"className":"np-news","layout":{"type":"default"}} -->
<div class="wp-block-group np-news"><!-- wp:group {"className":"np-news__txt","layout":{"type":"default"}} -->
<div class="wp-block-group np-news__txt"><!-- wp:heading {"level":3,"className":"np-news__h"} -->
<h3 class="wp-block-heading np-news__h"><?php echo esc_html( nedan_partners_t( 'nl_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-news__p"} -->
<p class="np-news__p"><?php echo esc_html( nedan_partners_t( 'nl_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-news__form","layout":{"type":"default"}} -->
<div class="wp-block-group np-news__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@nedanpartners.example',
	'label'   => nedan_partners_t( 'forms_email' ),
	'submit'  => nedan_partners_t( 'forms_subscribe' ),
	'notice'  => nedan_partners_t( 'forms_mail_notice' ),
	'subject' => nedan_partners_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
