<?php
/**
 * Title: Home: journal rows beside the Launch Notes signup panel
 * Slug: kikaku-office/front-journal
 * Categories: kikaku-office
 * Keywords: consulting, startup
 * Viewport Width: 1440
 * Description: White block with three latest notes as text rows and a grey panel carrying the newsletter slot.
 */
?>
<!-- wp:group {"className":"kk-sec kk-journal","tagName":"section","anchor":"journal","align":"full","layout":{"type":"default"}} -->
<section id="journal" class="wp-block-group alignfull kk-sec kk-journal"><!-- wp:group {"className":"kk-journal__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-journal__in"><!-- wp:group {"className":"kk-journal__l","layout":{"type":"default"}} -->
<div class="wp-block-group kk-journal__l"><!-- wp:heading {"level":2,"className":"kk-h2"} -->
<h2 class="wp-block-heading kk-h2"><?php echo esc_html( kikaku_office_t( 'jo_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:query {"queryId":7,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"kk-query"} -->
<div class="wp-block-query kk-query"><!-- wp:post-template -->
<!-- wp:group {"className":"kk-qrow","layout":{"type":"default"}} -->
<div class="wp-block-group kk-qrow"><!-- wp:group {"className":"kk-qrow__meta","layout":{"type":"default"}} -->
<div class="wp-block-group kk-qrow__meta"><!-- wp:post-date {"className":"kk-qrow__d"} /--><!-- wp:post-terms {"term":"category","className":"kk-qrow__c"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"level":3,"className":"kk-qrow__t"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-panel","layout":{"type":"default"}} -->
<div class="wp-block-group kk-panel"><!-- wp:heading {"level":3,"className":"kk-h3 kk-h3--s"} -->
<h3 class="wp-block-heading kk-h3 kk-h3--s"><?php echo esc_html( kikaku_office_t( 'newsletter_title' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'newsletter_lead' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@kikaku-office.example',
	'label'   => kikaku_office_t( 'forms_email' ),
	'submit'  => kikaku_office_t( 'forms_subscribe' ),
	'notice'  => kikaku_office_t( 'forms_mail_notice' ),
	'subject' => kikaku_office_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
