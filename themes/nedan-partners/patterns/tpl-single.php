<?php
/**
 * Title: Template: single note
 * Slug: nedan-partners/tpl-single
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Inserter: no
 * Description: Split head with the featured image and a slate panel, the note body, tags, previous and next rows and the newsletter card.
 */
?>
<!-- wp:group {"className":"np-ih np-ih--post","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull np-ih np-ih--post"><!-- wp:group {"className":"np-ih__media","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__media"><!-- wp:group {"className":"np-ih__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__photo sp-parallax"><!-- wp:post-featured-image {"className":"np-ih__img"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-ih__panel","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__panel"><!-- wp:post-terms {"term":"category","className":"np-eyebrow"} /-->
<!-- wp:post-title {"level":1,"className":"np-h1 np-h1--in"} /-->
<!-- wp:post-date {"className":"np-lede np-lede--in"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"np-in np-in--post","layout":{"type":"default"}} -->
<div class="wp-block-group np-in np-in--post"><!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"np-tags np-chips"} /-->
<!-- wp:group {"className":"np-pn","layout":{"type":"default"}} -->
<div class="wp-block-group np-pn"><!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_attr( nedan_partners_t( 'sg_prev' ) ); ?>","showTitle":true,"linkLabel":false,"className":"np-pn__a"} /-->
<!-- wp:post-navigation-link {"type":"next","label":"<?php echo esc_attr( nedan_partners_t( 'sg_next' ) ); ?>","showTitle":true,"linkLabel":false,"className":"np-pn__a np-pn__a--n"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-sec np-sec--card","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull np-sec np-sec--card"><!-- wp:group {"className":"np-wrap","layout":{"type":"default"}} -->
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
<!-- /wp:group --></section>
<!-- /wp:group -->
