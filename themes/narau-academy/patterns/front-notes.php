<?php
/**
 * Title: Front: notes and subscribe
 * Slug: narau-academy/front-notes
 * Categories: narau-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three dated note rows with category pills and a white subscribe card with the newsletter form slot.
 */
?>
<!-- wp:group {"className":"na-sec na-notes","layout":{"type":"default"},"tagName":"section","align":"full","anchor":"notes"} -->
<section id="notes" class="wp-block-group alignfull na-sec na-notes"><!-- wp:group {"className":"na-in","layout":{"type":"default"}} -->
<div class="wp-block-group na-in"><!-- wp:group {"className":"na-notes__grid","layout":{"type":"default"}} -->
<div class="wp-block-group na-notes__grid"><!-- wp:group {"className":"na-notes__l","layout":{"type":"default"}} -->
<div class="wp-block-group na-notes__l"><!-- wp:paragraph {"className":"na-word"} -->
<p class="na-word"><?php echo wp_kses_post( narau_academy_t( 'kf4c6f851' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-dotlab"} -->
<p class="na-dotlab"><span class="na-dot"></span><?php echo wp_kses_post( narau_academy_t( 'k0584f329' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"na-nlist"} -->
<div class="wp-block-query na-nlist"><!-- wp:post-template -->
<!-- wp:group {"className":"na-nrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group na-nrow sp-reveal sp-reveal--up"><!-- wp:post-date {"format":"Y.m.d","className":"na-nrow__d"} /--><!-- wp:post-terms {"term":"category","className":"na-nrow__c na-chip-pill"} /--><!-- wp:post-title {"isLink":true,"level":3,"className":"na-nrow__t"} /--><!-- wp:html -->
<svg class="na-chev" width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="10.25" stroke="currentColor" stroke-width="1"/><path d="M7.5 11h7M11.5 7.8 14.7 11l-3.2 3.2" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --><!-- wp:buttons {"className":"na-textlink-wrap"} -->
<div class="wp-block-buttons na-textlink-wrap"><!-- wp:button {"className":"na-textlink"} -->
<div class="wp-block-button na-textlink"><a class="wp-block-button__link wp-element-button" href="/notes/"><?php echo wp_kses_post( narau_academy_t( 'k67bfaf2f' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"na-letter","layout":{"type":"default"}} -->
<div class="wp-block-group na-letter"><!-- wp:paragraph {"className":"na-eyebrow na-eyebrow--dark"} -->
<p class="na-eyebrow na-eyebrow--dark"><?php echo wp_kses_post( narau_academy_t( 'k7a55472f' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"na-letter__h"} -->
<h3 class="wp-block-heading na-letter__h"><?php echo wp_kses_post( narau_academy_t( 'k02278e60' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"na-letter__p"} -->
<p class="na-letter__p"><?php echo wp_kses_post( narau_academy_t( 'k5fb608bb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'cohorts@narau-academy.example', 'label' => narau_academy_t( 'forms_email' ), 'submit' => narau_academy_t( 'forms_subscribe' ), 'notice' => narau_academy_t( 'forms_mail_notice' ), 'subject' => narau_academy_t( 'forms_mail_subject' ) ) ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
