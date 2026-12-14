<?php
/**
 * Title: Home: journal posts and the Thursday Letter box
 * Slug: kasetsu-cohort/front-notes
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Latest three posts as photo-top cards beside a pale tint box with the newsletter form slot (works without a plugin).
 */
?>
<!-- wp:group {"className":"kc-sec kc-notes","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-notes" id="notes"><!-- wp:group {"className":"kc-in kc-notes__grid","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-notes__grid"><!-- wp:group {"className":"kc-notes__l","layout":{"type":"default"}} -->
<div class="wp-block-group kc-notes__l"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2 has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'notes_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"kc-posts"} -->
<div class="wp-block-query kc-posts"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"kc-pcard","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pcard"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1.96/1","className":"kc-pcard__img"} /--><!-- wp:group {"className":"kc-pcard__body","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pcard__body"><!-- wp:post-date {"format":"j M Y","className":"kc-date-s"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"kc-pcard__t"} /-->
<!-- wp:read-more {"content":"<?php echo esc_html( kasetsu_cohort_t( 'read' ) ); ?>","className":"kc-more"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-letter","layout":{"type":"default"}} -->
<div class="wp-block-group kc-letter"><!-- wp:heading {"level":3,"className":"kc-h4"} -->
<h3 class="wp-block-heading kc-h4"><?php echo esc_html( kasetsu_cohort_t( 'let_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-letter__p"} -->
<p class="kc-letter__p"><?php echo esc_html( kasetsu_cohort_t( 'let_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"kc-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group kc-letter__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@kasetsu-cohort.example',
	'label'   => kasetsu_cohort_t( 'forms_email' ),
	'submit'  => kasetsu_cohort_t( 'forms_subscribe' ),
	'notice'  => kasetsu_cohort_t( 'forms_mail_notice' ),
	'subject' => kasetsu_cohort_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
