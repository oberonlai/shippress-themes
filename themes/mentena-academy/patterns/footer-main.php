<?php
/**
 * Title: Footer: four columns
 * Slug: mentena-academy/footer-main
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: White footer with a top rule: wordmark and address, programme links, company links and the newsletter line with hours.
 */
?>
<!-- wp:group {"className":"ma-foot","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ma-foot"><!-- wp:group {"className":"ma-in","layout":{"type":"default"}} -->
<div class="wp-block-group ma-in"><!-- wp:group {"className":"ma-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ma-foot__grid"><!-- wp:group {"className":"ma-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group ma-foot__c"><!-- wp:paragraph {"className":"ma-wm ma-wm--foot"} -->
<p class="ma-wm ma-wm--foot"><a href="/"><?php echo esc_html( mentena_academy_t( 'wm' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-foot__t"} -->
<p class="ma-foot__t"><?php echo esc_html( mentena_academy_t( 'foot_about' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-foot__t"} -->
<p class="ma-foot__t"><strong><?php echo esc_html( mentena_academy_t( 'foot_addr_h' ) ); ?></strong><br><?php echo esc_html( mentena_academy_t( 'foot_addr' ) ); ?><br><a href="mailto:hello@mentena-academy.example">hello@mentena-academy.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group ma-foot__c"><!-- wp:heading {"level":3,"className":"ma-foot__h"} -->
<h3 class="wp-block-heading ma-foot__h"><?php echo esc_html( mentena_academy_t( 'foot_prog_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"ma-flist"} -->
<ul class="wp-block-list ma-flist"><!-- wp:list-item -->
<li><a href="/programme/"><?php echo esc_html( mentena_academy_t( 'l_programme' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/cohorts/"><?php echo esc_html( mentena_academy_t( 'l_cohorts' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/plans/"><?php echo esc_html( mentena_academy_t( 'l_plans' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/enrol/"><?php echo esc_html( mentena_academy_t( 'l_enrol' ) ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group ma-foot__c"><!-- wp:heading {"level":3,"className":"ma-foot__h"} -->
<h3 class="wp-block-heading ma-foot__h"><?php echo esc_html( mentena_academy_t( 'foot_co_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"ma-flist"} -->
<ul class="wp-block-list ma-flist"><!-- wp:list-item -->
<li><a href="/mentors/"><?php echo esc_html( mentena_academy_t( 'l_mentors' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/stories/"><?php echo esc_html( mentena_academy_t( 'l_stories' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/journal/"><?php echo esc_html( mentena_academy_t( 'l_journal' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/about/"><?php echo esc_html( mentena_academy_t( 'l_about' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/contact/"><?php echo esc_html( mentena_academy_t( 'l_contact' ) ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group ma-foot__c"><!-- wp:heading {"level":3,"className":"ma-foot__h"} -->
<h3 class="wp-block-heading ma-foot__h"><?php echo esc_html( mentena_academy_t( 'foot_news_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:group {"className":"ma-foot__form","layout":{"type":"default"}} -->
<div class="wp-block-group ma-foot__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@mentena-academy.example',
	'label'   => mentena_academy_t( 'forms_email' ),
	'submit'  => mentena_academy_t( 'forms_subscribe' ),
	'notice'  => mentena_academy_t( 'forms_mail_notice' ),
	'subject' => mentena_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ma-foot__t ma-foot__t--s"} -->
<p class="ma-foot__t ma-foot__t--s"><strong><?php echo esc_html( mentena_academy_t( 'foot_hours_h' ) ); ?></strong><br><?php echo esc_html( mentena_academy_t( 'foot_hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ma-foot__legal"} -->
<p class="ma-foot__legal"><?php echo esc_html( mentena_academy_t( 'foot_legal' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
