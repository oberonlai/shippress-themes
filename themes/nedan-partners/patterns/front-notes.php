<?php
/**
 * Title: Home: notes rows and the monthly price note
 * Slug: nedan-partners/front-notes
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Description: Latest four notes as ruled rows with date, title, category chip and thumbnail, then a white newsletter card with the email slot.
 */
?>
<!-- wp:group {"className":"np-notes","tagName":"section","anchor":"notes","align":"full","layout":{"type":"default"}} -->
<section id="notes" class="wp-block-group alignfull np-notes">
<!-- wp:group {"className":"np-wrap np-notes__grid","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-notes__grid"><!-- wp:group {"className":"np-notes__head","layout":{"type":"default"}} -->
<div class="wp-block-group np-notes__head"><!-- wp:heading {"level":2,"className":"np-h2"} -->
<h2 class="wp-block-heading np-h2"><?php echo esc_html( nedan_partners_t( 'nt_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-p np-notes__p"} -->
<p class="np-p np-notes__p"><?php echo esc_html( nedan_partners_t( 'nt_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-arrow"} -->
<p class="np-arrow"><a href="<?php echo nedan_partners_url( '/notes/' ); ?>"><?php echo esc_html( nedan_partners_t( 'nt_all' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:query {"queryId":7,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"np-notes__q"} -->
<div class="wp-block-query np-notes__q"><!-- wp:post-template {"className":"np-rows sp-reveal sp-reveal--up"} -->
<!-- wp:group {"className":"np-row","layout":{"type":"default"}} -->
<div class="wp-block-group np-row"><!-- wp:post-date {"className":"np-row__d","format":"M j, Y"} /-->
<!-- wp:group {"className":"np-row__m","layout":{"type":"default"}} -->
<div class="wp-block-group np-row__m"><!-- wp:post-title {"level":3,"isLink":true,"className":"np-row__t"} /-->
<!-- wp:post-terms {"term":"category","className":"np-chip"} /--></div>
<!-- /wp:group -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"np-row__img"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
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
</section>
<!-- /wp:group -->
