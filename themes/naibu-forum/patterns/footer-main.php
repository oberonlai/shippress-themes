<?php
/**
 * Title: Footer: four columns
 * Slug: naibu-forum/footer-main
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Paper footer: brand and address, association links, membership fees, newsletter slot and hours.
 */
?>
<!-- wp:group {"tagName":"footer","className":"nf-foot","align":"full","layout":{"type":"default"}} -->
<footer class="wp-block-group alignfull nf-foot"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:group {"className":"nf-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group nf-foot__grid"><!-- wp:group {"className":"nf-foot__c nf-foot__c--brand","layout":{"type":"default"}} -->
<div class="wp-block-group nf-foot__c nf-foot__c--brand"><!-- wp:paragraph {"className":"nf-wm nf-wm--foot"} -->
<p class="nf-wm nf-wm--foot"><a href="/"><?php echo esc_html( naibu_forum_t( 'wm' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-foot__t"} -->
<p class="nf-foot__t"><?php echo esc_html( naibu_forum_t( 'foot_about' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-foot__t"} -->
<p class="nf-foot__t"><strong><?php echo esc_html( naibu_forum_t( 'foot_addr_h' ) ); ?></strong><br><?php echo esc_html( naibu_forum_t( 'foot_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group nf-foot__c"><!-- wp:heading {"level":3,"className":"nf-foot__h"} -->
<h3 class="wp-block-heading nf-foot__h"><?php echo esc_html( naibu_forum_t( 'foot_assoc_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"nf-flist"} -->
<ul class="wp-block-list nf-flist"><!-- wp:list-item -->
<li><a href="/notices/"><?php echo esc_html( naibu_forum_t( 'l_notices' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/briefings/"><?php echo esc_html( naibu_forum_t( 'l_briefings' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/chapters/"><?php echo esc_html( naibu_forum_t( 'l_chapters' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/stories/"><?php echo esc_html( naibu_forum_t( 'l_stories' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/about/"><?php echo esc_html( naibu_forum_t( 'l_about' ) ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group nf-foot__c"><!-- wp:heading {"level":3,"className":"nf-foot__h"} -->
<h3 class="wp-block-heading nf-foot__h"><?php echo esc_html( naibu_forum_t( 'foot_mem_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"nf-flist"} -->
<ul class="wp-block-list nf-flist"><!-- wp:list-item -->
<li><a href="/membership/"><?php echo esc_html( naibu_forum_t( 'foot_mem_1' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/membership/"><?php echo esc_html( naibu_forum_t( 'foot_mem_2' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/membership/"><?php echo esc_html( naibu_forum_t( 'foot_mem_3' ) ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/membership/"><?php echo esc_html( naibu_forum_t( 'foot_mem_4' ) ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --><!-- wp:paragraph {"className":"nf-foot__t nf-foot__t--s"} -->
<p class="nf-foot__t nf-foot__t--s"><?php echo esc_html( naibu_forum_t( 'foot_mem_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group nf-foot__c"><!-- wp:heading {"level":3,"className":"nf-foot__h"} -->
<h3 class="wp-block-heading nf-foot__h"><?php echo esc_html( naibu_forum_t( 'foot_news_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:group {"className":"nf-foot__form","layout":{"type":"default"}} -->
<div class="wp-block-group nf-foot__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'membership@naibuforum.example',
	'label'   => naibu_forum_t( 'forms_email' ),
	'submit'  => naibu_forum_t( 'forms_subscribe' ),
	'notice'  => naibu_forum_t( 'forms_mail_notice' ),
	'subject' => naibu_forum_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"nf-foot__t nf-foot__t--s"} -->
<p class="nf-foot__t nf-foot__t--s"><strong><?php echo esc_html( naibu_forum_t( 'foot_hours_h' ) ); ?></strong><br><?php echo esc_html( naibu_forum_t( 'foot_hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"nf-foot__legal"} -->
<p class="nf-foot__legal"><?php echo esc_html( naibu_forum_t( 'foot_legal' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></footer>
<!-- /wp:group -->
