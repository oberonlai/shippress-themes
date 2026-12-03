<?php
/**
 * Title: Footer: letters
 * Slug: hamon-studio/foot-news
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Inserter: no
 * Description: Newsletter slot on ink.
 */
?>
<!-- wp:paragraph {"className":"hm-foot__label"} -->
<p class="hm-foot__label"><?php echo esc_html( hamon_studio_t( 'foot_news_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-foot__lines"} -->
<p class="hm-foot__lines"><?php echo esc_html( hamon_studio_t( 'foot_news_t' ) ); ?></p>
<!-- /wp:paragraph -->

<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@hamon-studio.example',
	'label'   => hamon_studio_t( 'forms_email' ),
	'submit'  => hamon_studio_t( 'forms_subscribe' ),
	'notice'  => hamon_studio_t( 'forms_mail_notice' ),
	'subject' => hamon_studio_t( 'forms_mail_subject' ),
) ); ?>
