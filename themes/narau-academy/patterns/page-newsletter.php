<?php
/**
 * Title: Page: Newsletter
 * Slug: narau-academy/page-newsletter
 * Categories: narau-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Newsletter: a standalone subscribe page with the email form slot and three issue-theme rows.
 */
?>
<!-- wp:group {"className":"na-phead na-ph na-ph--img","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull na-phead na-ph na-ph--img"><!-- wp:group {"className":"na-in na-ph__in","layout":{"type":"default"}} -->
<div class="wp-block-group na-in na-ph__in"><!-- wp:group {"className":"na-ph__t","layout":{"type":"default"}} -->
<div class="wp-block-group na-ph__t"><!-- wp:paragraph {"className":"na-eyebrow na-eyebrow--dark"} -->
<p class="na-eyebrow na-eyebrow--dark">Newsletter</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"na-h1 na-h1--inner"} -->
<h1 class="wp-block-heading na-h1 na-h1--inner">The Draft</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"na-lede"} -->
<p class="na-lede">The Draft is the monthly letter from Narau Academy. It goes out on the first Tuesday. You are subscribed only after we confirm.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"na-ph__img"} -->
<figure class="wp-block-image size-full na-ph__img"><img src="<?php echo narau_academy_img( 'img-16.webp' ); ?>" alt="A desk by a window with a cup of tea, a pen, a notebook and a stack of blank sheets."/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"na-sec na-prose na-prose--tight","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull na-sec na-prose na-prose--tight"><!-- wp:group {"className":"na-in","layout":{"type":"default"}} -->
<div class="wp-block-group na-in"><!-- wp:group {"className":"na-prose__grid","layout":{"type":"default"}} -->
<div class="wp-block-group na-prose__grid"><!-- wp:group {"className":"na-prose__l","layout":{"type":"default"}} -->
<div class="wp-block-group na-prose__l"><!-- wp:heading {"level":2,"className":"na-prose__h"} -->
<h2 class="wp-block-heading na-prose__h">A letter on the first Tuesday</h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"na-prose__b","layout":{"type":"default"}} -->
<div class="wp-block-group na-prose__b"><!-- wp:paragraph {"className":"na-body"} -->
<p class="na-body">The Draft is the studio letter to teams and alumni. It is sent on the first Tuesday of the month from cohorts@narau-academy.example. The writing stays with the certificate: the performance brief, the course map that places tasks before topics, one storyboarded practice, the twenty-minute critique with three readers, the build in plain language, and the pilot with eight real learners.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-body"} -->
<p class="na-body">It is written from Harbour Mill, where cohorts have run since 2017. Four cohorts a year, with twelve teams in each, set the calendar the letter works around. The Draft is not a booking.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-body"} -->
<p class="na-body">A seat is reserved on the cohort page, or by a letter to the same address that names a team and a course. Between the openings on 9 February, 20 April, 14 September, and 9 November, the letter is how the studio keeps the conversation going.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"na-sec na-formsec","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull na-sec na-formsec"><!-- wp:group {"className":"na-in na-in--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group na-in na-in--narrow"><!-- wp:group {"className":"na-letter na-formcard","layout":{"type":"default"}} -->
<div class="wp-block-group na-letter na-formcard"><!-- wp:paragraph {"className":"na-eyebrow na-eyebrow--dark"} -->
<p class="na-eyebrow na-eyebrow--dark">The Draft, monthly</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"na-letter__h"} -->
<h2 class="wp-block-heading na-letter__h">Request the letter</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"na-letter__p"} -->
<p class="na-letter__p">Enter your work email. This opens your email app so you can send the request. You are not subscribed until we confirm.</p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'cohorts@narau-academy.example', 'label' => narau_academy_t( 'forms_email' ), 'submit' => narau_academy_t( 'forms_subscribe' ), 'notice' => narau_academy_t( 'forms_mail_notice' ), 'subject' => narau_academy_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"na-sec na-prose na-prose--tight","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull na-sec na-prose na-prose--tight"><!-- wp:group {"className":"na-in","layout":{"type":"default"}} -->
<div class="wp-block-group na-in"><!-- wp:group {"className":"na-prose__grid","layout":{"type":"default"}} -->
<div class="wp-block-group na-prose__grid"><!-- wp:group {"className":"na-prose__l","layout":{"type":"default"}} -->
<div class="wp-block-group na-prose__l"><!-- wp:heading {"level":2,"className":"na-prose__h"} -->
<h2 class="wp-block-heading na-prose__h">Subscribing</h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"na-prose__b","layout":{"type":"default"}} -->
<div class="wp-block-group na-prose__b"><!-- wp:paragraph {"className":"na-body"} -->
<p class="na-body">The form on this page asks for an email address and sends the request to cohorts@narau-academy.example. Sending it opens your email app so you can complete the request. You are not subscribed until we confirm.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-body"} -->
<p class="na-body">Confirmation comes from the cohort desk in office hours, Monday to Thursday, 09:00 to 17:30, and Friday, 09:00 to 13:00 CET. A work email is the right address if you are subscribing with a team. The form does not ask for a cohort date or a fee, because those belong on the reserve page.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-body"} -->
<p class="na-body">A team that already holds a seat may still subscribe. The Draft arrives on the first Tuesday whether or not you are inside a six-week run. To stop the letter, write to the same desk and ask.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-body"} -->
<p class="na-body">We confirm that change in writing. If you prefer the phone, call +00 20 7000 4180 during office hours.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"na-sec na-notes na-notes--issues","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull na-sec na-notes na-notes--issues"><!-- wp:group {"className":"na-in","layout":{"type":"default"}} -->
<div class="wp-block-group na-in"><!-- wp:group {"className":"na-prose__grid","layout":{"type":"default"}} -->
<div class="wp-block-group na-prose__grid"><!-- wp:group {"className":"na-prose__l","layout":{"type":"default"}} -->
<div class="wp-block-group na-prose__l"><!-- wp:heading {"level":2,"className":"na-prose__h"} -->
<h2 class="wp-block-heading na-prose__h">What the letter comes back to</h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"na-prose__b","layout":{"type":"default"}} -->
<div class="wp-block-group na-prose__b"><!-- wp:paragraph {"className":"na-body"} -->
<p class="na-body">Each issue returns to one part of the same method, so a team between cohorts can keep the language of the studio.</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"na-nlist","layout":{"type":"default"}} -->
<div class="wp-block-group na-nlist"><!-- wp:group {"className":"na-nrow na-nrow--issue","layout":{"type":"default"}} -->
<div class="wp-block-group na-nrow na-nrow--issue"><!-- wp:paragraph {"className":"na-nrow__d"} -->
<p class="na-nrow__d">Issue</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-chip-pill na-nrow__c"} -->
<p class="na-chip-pill na-nrow__c">Brief</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"na-nrow__x","layout":{"type":"default"}} -->
<div class="wp-block-group na-nrow__x"><!-- wp:heading {"level":3,"className":"na-nrow__t"} -->
<h3 class="wp-block-heading na-nrow__t">The brief</h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"na-nrow__p"} -->
<p class="na-nrow__p">One month stays with the brief, the performance problem and who must finish.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="na-chev" width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="10.25" stroke="currentColor" stroke-width="1"/><path d="M7.5 11h7M11.5 7.8 14.7 11l-3.2 3.2" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"na-nrow na-nrow--issue","layout":{"type":"default"}} -->
<div class="wp-block-group na-nrow na-nrow--issue"><!-- wp:paragraph {"className":"na-nrow__d"} -->
<p class="na-nrow__d">Issue</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-chip-pill na-nrow__c"} -->
<p class="na-chip-pill na-nrow__c">Map</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"na-nrow__x","layout":{"type":"default"}} -->
<div class="wp-block-group na-nrow__x"><!-- wp:heading {"level":3,"className":"na-nrow__t"} -->
<h3 class="wp-block-heading na-nrow__t">The map</h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"na-nrow__p"} -->
<p class="na-nrow__p">Another stays with the map, tasks before topics, on a course the team actually owns.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="na-chev" width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="10.25" stroke="currentColor" stroke-width="1"/><path d="M7.5 11h7M11.5 7.8 14.7 11l-3.2 3.2" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"na-nrow na-nrow--issue","layout":{"type":"default"}} -->
<div class="wp-block-group na-nrow na-nrow--issue"><!-- wp:paragraph {"className":"na-nrow__d"} -->
<p class="na-nrow__d">Issue</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"na-chip-pill na-nrow__c"} -->
<p class="na-chip-pill na-nrow__c">Critique</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"na-nrow__x","layout":{"type":"default"}} -->
<div class="wp-block-group na-nrow__x"><!-- wp:heading {"level":3,"className":"na-nrow__t"} -->
<h3 class="wp-block-heading na-nrow__t">The critique</h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"na-nrow__p"} -->
<p class="na-nrow__p">Another stays with critique, and with what three readers can say in twenty minutes.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="na-chev" width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="10.25" stroke="currentColor" stroke-width="1"/><path d="M7.5 11h7M11.5 7.8 14.7 11l-3.2 3.2" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"na-body na-body--after"} -->
<p class="na-body na-body--after">The letter also sits with week six, the pilot of eight real learners and a reading of the data, and with the rebuilds we already tell. Those are a logistics onboarding course moved from forty-minute videos into four task practices, a pharmacy dosage-check refresher turned into case critiques, and a bank compliance course mapped to three real decisions tellers make. We attach no score to them. The next cohort date is stated as a fact. The next opening is 9 February 2027.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
