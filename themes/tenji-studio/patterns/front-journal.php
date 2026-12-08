<?php
/**
 * Title: Front: journal and studio letter
 * Slug: tenji-studio/front-journal
 * Categories: tenji-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Alt-night block: the three latest posts as text rows on hairlines (date, category, title) at the left and a night card with the studio letter and its email field and submit at the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tj-sec tj-sec--alt tj-journal","layout":{"type":"default"},"anchor":"journal"} -->
<section id="journal" class="wp-block-group alignfull tj-sec tj-sec--alt tj-journal"><!-- wp:group {"className":"tj-in tj-cols","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-cols"><!-- wp:group {"className":"tj-col","layout":{"type":"default"}} -->
<div class="wp-block-group tj-col"><!-- wp:heading {"level":2,"className":"tj-h2 tj-h2--s"} -->
<h2 class="wp-block-heading tj-h2 tj-h2--s"><?php echo wp_kses_post( tenji_studio_t( 'k6b2b5614' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"tj-posts"} -->
<div class="wp-block-query tj-posts"><!-- wp:post-template {"className":"sp-stagger","layout":{"type":"default"}} -->
<!-- wp:group {"className":"tj-post sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-post sp-reveal sp-reveal--up"><!-- wp:group {"className":"tj-post__meta","layout":{"type":"default"}} -->
<div class="wp-block-group tj-post__meta"><!-- wp:post-terms {"term":"category","className":"tj-tag"} /-->
<!-- wp:post-date {"format":"Y","className":"tj-tag"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"level":3,"className":"tj-post__title"} /-->
<!-- wp:post-excerpt {"excerptLength":22,"className":"tj-post__ex"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-col tj-letter","layout":{"type":"default"}} -->
<div class="wp-block-group tj-col tj-letter"><!-- wp:heading {"level":3,"className":"tj-letter__h"} -->
<h3 class="wp-block-heading tj-letter__h"><?php echo wp_kses_post( tenji_studio_t( 'k716728f1' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo wp_kses_post( tenji_studio_t( 'ke9067be8' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'letter@tenji.example',
	'label'   => tenji_studio_t( 'forms_email' ),
	'submit'  => tenji_studio_t( 'forms_subscribe' ),
	'notice'  => tenji_studio_t( 'forms_mail_notice' ),
	'subject' => tenji_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
