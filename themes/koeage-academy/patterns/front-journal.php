<?php
/**
 * Title: Front: journal and Rehearsal Notes
 * Slug: koeage-academy/front-journal
 * Categories: koeage-academy
 * Keywords: front page, journal
 * Viewport Width: 1440
 * Inserter: no
 * Description: Three latest posts as text rows on the left; on the right a white panel with the Rehearsal Notes newsletter slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-journal","anchor":"journal","layout":{"type":"default"}} -->
<section id="journal" class="wp-block-group alignfull ka-sec ka-journal"><!-- wp:group {"className":"ka-wrap ka-journal__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-journal__in"><!-- wp:group {"className":"ka-journal__l","layout":{"type":"default"}} -->
<div class="wp-block-group ka-journal__l"><!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--left"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--left"><?php echo esc_html( koeage_academy_t( 'journal_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:query {"queryId":4,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"ka-jlist"} -->
<div class="wp-block-query ka-jlist"><!-- wp:post-template -->
<!-- wp:post-date {"className":"ka-jdate"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"ka-jtitle"} /-->

<!-- wp:post-excerpt {"excerptLength":20,"className":"ka-jex"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-journal__r ka-panel","layout":{"type":"default"}} -->
<div class="wp-block-group ka-journal__r ka-panel"><!-- wp:heading {"level":3,"className":"ka-panel__h"} -->
<h3 class="wp-block-heading ka-panel__h"><?php echo esc_html( koeage_academy_t( 'newsletter_title' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ka-panel__p"} -->
<p class="ka-panel__p"><?php echo esc_html( koeage_academy_t( 'newsletter_lead' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => koeage_academy_t( 'email_hello' ),
	'label'   => koeage_academy_t( 'forms_email' ),
	'submit'  => koeage_academy_t( 'forms_subscribe' ),
	'notice'  => koeage_academy_t( 'forms_mail_notice' ),
	'subject' => koeage_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
