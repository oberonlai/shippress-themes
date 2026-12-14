<?php
/**
 * Title: Home: notes rows and the monthly letter
 * Slug: kekka-society/front-notes
 * Categories: kekka-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Forecast-grid ground: a tabbed sheet with the three latest notes as dashed rows with category chips, and a narrower sheet with the newsletter slot.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"notes","align":"full","className":"kk-ground kk-ground--notes","layout":{"type":"default"}} -->
<section id="notes" class="wp-block-group alignfull kk-ground kk-ground--notes"><!-- wp:html -->
<svg class="kk-wm" viewBox="0 0 600 360" aria-hidden="true" focusable="false"><path d="M30 20 V320 H580"/><path d="M30 260 H580 M30 200 H580 M30 140 H580 M30 80 H580" opacity=".5"/><polyline points="30,270 90,240 150,252 210,200 270,214 330,160"/><polyline points="330,160 390,130 450,96 510,70 570,44" stroke-dasharray="7 7"/><path d="M330 160 L390 148 L450 128 L510 118 L570 110 L570 20 L510 24 L450 40 L390 84 Z" opacity=".55"/><circle cx="470" cy="270" r="44"/><path d="M470 270 V226 M470 270 L508 292 M470 270 L430 296" /></svg>
<!-- /wp:html --><!-- wp:group {"className":"kk-in kk-notes","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-notes"><!-- wp:group {"className":"kk-sheet sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-sheet sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kk-tab"} -->
<p class="kk-tab"><?php echo esc_html( kekka_society_t( 'tab_notes' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kk-h2 kk-h2--s"} -->
<h2 class="wp-block-heading kk-h2 kk-h2--s"><?php echo esc_html( kekka_society_t( 'notes_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"kk-rows"} -->
<div class="wp-block-query kk-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"kk-row","layout":{"type":"default"}} -->
<div class="wp-block-group kk-row"><!-- wp:group {"className":"kk-row__meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group kk-row__meta"><!-- wp:post-date {"format":"Y.m.d","className":"kk-row__d"} /--><!-- wp:post-terms {"term":"category","className":"kk-chip"} /--></div>
<!-- /wp:group --><!-- wp:post-title {"isLink":true,"level":3,"className":"kk-row__t"} /--><!-- wp:post-excerpt {"excerptLength":24,"className":"kk-row__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --><!-- wp:html -->
<a class="kk-textlink" href="/notes/"><?php echo esc_html( kekka_society_t( 'notes_all' ) ); ?> →</a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-sheet kk-sheet--letter","layout":{"type":"default"}} -->
<div class="wp-block-group kk-sheet kk-sheet--letter"><!-- wp:paragraph {"className":"kk-tab"} -->
<p class="kk-tab"><?php echo esc_html( kekka_society_t( 'tab_letter' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( kekka_society_t( 'letter_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<div class="kk-form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@kekka-society.example',
	'label'   => kekka_society_t( 'forms_email' ),
	'submit'  => kekka_society_t( 'forms_subscribe' ),
	'notice'  => kekka_society_t( 'forms_mail_notice' ),
	'subject' => kekka_society_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
