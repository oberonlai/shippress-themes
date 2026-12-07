<?php
/**
 * Title: Template: notes index
 * Slug: nedan-partners/tpl-index
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Inserter: no
 * Description: Split head with the studio photo, the note rows with pagination and the newsletter card.
 */
?>
<!-- wp:group {"className":"np-ih","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull np-ih"><!-- wp:group {"className":"np-ih__media","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__media"><!-- wp:group {"className":"np-ih__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-ih__img"} -->
<figure class="wp-block-image size-full np-ih__img"><img src="<?php echo nedan_partners_img( 'o1.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_o1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-ih__panel","layout":{"type":"default"}} -->
<div class="wp-block-group np-ih__panel"><!-- wp:paragraph {"className":"np-eyebrow"} -->
<p class="np-eyebrow"><?php echo esc_html( nedan_partners_t( 'nx_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"np-h1 np-h1--in"} -->
<h1 class="wp-block-heading np-h1 np-h1--in"><?php echo esc_html( nedan_partners_t( 'nx_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-lede np-lede--in"} -->
<p class="np-lede np-lede--in"><?php echo esc_html( nedan_partners_t( 'nx_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"np-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull np-sec"><!-- wp:group {"className":"np-wrap np-in np-in--list","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-in np-in--list"><!-- wp:query {"queryId":3,"query":{"inherit":true},"className":"np-notes__q"} -->
<div class="wp-block-query np-notes__q"><!-- wp:post-template {"className":"np-rows"} -->
<!-- wp:group {"className":"np-row","layout":{"type":"default"}} -->
<div class="wp-block-group np-row"><!-- wp:post-date {"className":"np-row__d","format":"M j, Y"} /-->
<!-- wp:group {"className":"np-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group np-row__m"><!-- wp:post-title {"level":3,"isLink":true,"className":"np-row__t"} /-->
<!-- wp:post-terms {"term":"category","className":"np-chip"} /--></div>
<!-- /wp:group -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"np-row__img"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"className":"np-pager"} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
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
