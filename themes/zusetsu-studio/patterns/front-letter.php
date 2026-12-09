<?php
/**
 * Title: Home: the plate letter (newsletter)
 * Slug: zusetsu-studio/front-letter
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Pale panel with a heading, one line and the newsletter form slot (email field and submit even without a plugin).
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--letter","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--letter"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:group {"className":"zs-letter","layout":{"type":"default"}} -->
<div class="wp-block-group zs-letter"><!-- wp:group {"className":"zs-letter__l","layout":{"type":"default"}} -->
<div class="wp-block-group zs-letter__l"><!-- wp:heading {"level":3,"fontSize":"large","className":"zs-h3"} -->
<h3 class="wp-block-heading zs-h3 has-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'letter_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body"} -->
<p class="zs-body"><?php echo esc_html( zusetsu_studio_t( 'letter_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-letter__r","layout":{"type":"default"}} -->
<div class="wp-block-group zs-letter__r"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'studio@zusetsu.example',
	'label'   => zusetsu_studio_t( 'forms_email' ),
	'submit'  => zusetsu_studio_t( 'forms_subscribe' ),
	'notice'  => zusetsu_studio_t( 'forms_mail_notice' ),
	'subject' => zusetsu_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
