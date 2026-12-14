<?php
/**
 * Title: Home: notes and The Redline letter
 * Slug: mihon-studio/front-notes
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three dated note rows at the left, a panel with the newsletter slot (email field and submit even without a plugin) at the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-sec--notes","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-sec--notes"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-sechead","layout":{"type":"default"}} -->
<div class="wp-block-group mh-sechead"><!-- wp:heading {"level":2,"className":"mh-sh","fontSize":"xx-large"} -->
<h2 class="wp-block-heading mh-sh has-xx-large-font-size"><?php echo esc_html( mihon_studio_t( 'notes_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mh-label"} -->
<p class="mh-label"><?php echo esc_html( mihon_studio_t( 'notes_label' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-notes-grid","layout":{"type":"default"}} -->
<div class="wp-block-group mh-notes-grid"><!-- wp:group {"className":"mh-notes sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mh-notes sp-stagger"><!-- wp:group {"className":"mh-note-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mh-note-row sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mh-note-row__d"} -->
<p class="mh-note-row__d"><?php echo esc_html( mihon_studio_t( 'note1_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-note-row__c"} -->
<p class="mh-note-row__c"><?php echo esc_html( mihon_studio_t( 'note1_c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"mh-note-row__t","fontSize":"large"} -->
<h3 class="wp-block-heading mh-note-row__t has-large-font-size"><a href="/why-slide-nine/"><?php echo esc_html( mihon_studio_t( 'note1_t' ) ); ?></a></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-note-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mh-note-row sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mh-note-row__d"} -->
<p class="mh-note-row__d"><?php echo esc_html( mihon_studio_t( 'note2_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-note-row__c"} -->
<p class="mh-note-row__c"><?php echo esc_html( mihon_studio_t( 'note2_c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"mh-note-row__t","fontSize":"large"} -->
<h3 class="wp-block-heading mh-note-row__t has-large-font-size"><a href="/one-chart-per-claim/"><?php echo esc_html( mihon_studio_t( 'note2_t' ) ); ?></a></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-note-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mh-note-row sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mh-note-row__d"} -->
<p class="mh-note-row__d"><?php echo esc_html( mihon_studio_t( 'note3_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-note-row__c"} -->
<p class="mh-note-row__c"><?php echo esc_html( mihon_studio_t( 'note3_c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"mh-note-row__t","fontSize":"large"} -->
<h3 class="wp-block-heading mh-note-row__t has-large-font-size"><a href="/three-run-throughs-not-five/"><?php echo esc_html( mihon_studio_t( 'note3_t' ) ); ?></a></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-letter","layout":{"type":"default"}} -->
<div class="wp-block-group mh-letter"><!-- wp:paragraph {"className":"mh-tag mh-tag--w"} -->
<p class="mh-tag mh-tag--w"><?php echo esc_html( mihon_studio_t( 'letter_tag' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-letter__p"} -->
<p class="mh-letter__p"><?php echo esc_html( mihon_studio_t( 'letter_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'studio@mihon-studio.example',
	'label'   => mihon_studio_t( 'forms_email' ),
	'submit'  => mihon_studio_t( 'forms_subscribe' ),
	'notice'  => mihon_studio_t( 'forms_mail_notice' ),
	'subject' => mihon_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
