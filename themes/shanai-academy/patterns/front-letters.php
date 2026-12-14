<?php
/**
 * Title: Home: Friday Memo newsletter band
 * Slug: shanai-academy/front-letters
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Deep green full-width band: heading and two lines left, the newsletter form slot right.
 */
?>
<!-- wp:group {"className":"sa-letters","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-letters" id="letters"><!-- wp:group {"className":"sa-in sa-letters__in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-letters__in"><!-- wp:group {"className":"sa-letters__l","layout":{"type":"default"}} -->
<div class="wp-block-group sa-letters__l"><!-- wp:heading {"level":3,"className":"sa-h3 sa-h3--w"} -->
<h3 class="wp-block-heading sa-h3 sa-h3--w"><?php echo esc_html( shanai_academy_t( 'let_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sa-letters__p"} -->
<p class="sa-letters__p"><?php echo esc_html( shanai_academy_t( 'let_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-letters__r","layout":{"type":"default"}} -->
<div class="wp-block-group sa-letters__r"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@shanai-academy.example',
	'label'   => shanai_academy_t( 'forms_email' ),
	'submit'  => shanai_academy_t( 'forms_subscribe' ),
	'notice'  => shanai_academy_t( 'forms_mail_notice' ),
	'subject' => shanai_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
