<?php
/**
 * Title: Front: notes as ledger rows and the subscribe panel
 * Slug: todoke-workshops/front-notes
 * Categories: todoke-workshops
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three latest notes as ruled rows, then a white panel with the newsletter form slot.
 */
?>
<!-- wp:group {"className":"td-sec td-notes","layout":{"type":"default"},"tagName":"section","align":"full","anchor":"notes"} -->
<section id="notes" class="wp-block-group alignfull td-sec td-notes"><!-- wp:group {"className":"td-in","layout":{"type":"default"}} -->
<div class="wp-block-group td-in"><!-- wp:group {"className":"td-head3","layout":{"type":"default"}} -->
<div class="wp-block-group td-head3"><!-- wp:group {"className":"td-head3__l","layout":{"type":"default"}} -->
<div class="wp-block-group td-head3__l"><!-- wp:paragraph {"className":"td-eyebrow"} -->
<p class="td-eyebrow"><?php echo wp_kses_post( todoke_workshops_t( 'kf4c6f851' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"td-h2 td-h2--md"} -->
<h2 class="wp-block-heading td-h2 td-h2--md"><?php echo wp_kses_post( todoke_workshops_t( 'k276e07b9' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"td-more td-more--r"} -->
<p class="td-more td-more--r"><a href="/journal/"><?php echo wp_kses_post( todoke_workshops_t( 'k363636a3' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"td-nlist"} -->
<div class="wp-block-query td-nlist"><!-- wp:post-template -->
<!-- wp:group {"className":"td-nrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group td-nrow sp-reveal sp-reveal--up"><!-- wp:post-date {"format":"Y.m.d","className":"td-nrow__d"} /--><!-- wp:post-title {"isLink":true,"level":3,"className":"td-nrow__t"} /--><!-- wp:post-terms {"term":"category","className":"td-nrow__c"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --><!-- wp:group {"className":"td-letter","layout":{"type":"default"},"anchor":"letter"} -->
<div id="letter" class="wp-block-group td-letter"><!-- wp:group {"className":"td-letter__text","layout":{"type":"default"}} -->
<div class="wp-block-group td-letter__text"><!-- wp:paragraph {"className":"td-eyebrow"} -->
<p class="td-eyebrow"><?php echo wp_kses_post( todoke_workshops_t( 'k13191563' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"td-letter__lede"} -->
<p class="td-letter__lede"><?php echo wp_kses_post( todoke_workshops_t( 'k5976e68f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"td-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group td-letter__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'cohorts@todoke-workshops.example',
	'label'   => todoke_workshops_t( 'forms_email' ),
	'submit'  => todoke_workshops_t( 'forms_subscribe' ),
	'notice'  => todoke_workshops_t( 'forms_mail_notice' ),
	'subject' => todoke_workshops_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
