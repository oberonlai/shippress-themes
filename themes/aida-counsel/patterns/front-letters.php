<?php
/**
 * Title: Front: letters subscribe panel
 * Slug: aida-counsel/front-letters
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Panel-ground band with a light caps headline and one sentence at the left and the newsletter form slot at the right (email field and submit even without a plugin).
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ac-sec ac-letters","anchor":"letters","layout":{"type":"default"}} -->
<section id="letters" class="wp-block-group alignfull ac-sec ac-letters"><!-- wp:group {"className":"ac-in ac-letters__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-letters__grid"><!-- wp:group {"className":"ac-letters__l","layout":{"type":"default"}} -->
<div class="wp-block-group ac-letters__l"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ac-caps"} -->
<h2 class="wp-block-heading ac-caps has-x-large-font-size"><?php echo esc_html( aida_counsel_t( 'let_1a' ) ); ?> <span class="ac-small"><?php echo esc_html( aida_counsel_t( 'let_1b' ) ); ?></span> <?php echo esc_html( aida_counsel_t( 'let_1c' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-body"} -->
<p class="ac-body"><?php echo esc_html( aida_counsel_t( 'let_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-form ac-letters__r","layout":{"type":"default"}} -->
<div class="wp-block-group ac-form ac-letters__r"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'prep@aida-counsel.example',
	'label'   => aida_counsel_t( 'forms_email' ),
	'submit'  => aida_counsel_t( 'forms_subscribe' ),
	'notice'  => aida_counsel_t( 'forms_mail_notice' ),
	'subject' => aida_counsel_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
