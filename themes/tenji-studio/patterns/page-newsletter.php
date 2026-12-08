<?php
/**
 * Title: Page: studio letter
 * Slug: tenji-studio/page-newsletter
 * Categories: tenji-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Newsletter page: what the monthly letter contains and the subscribe slot, which works without any plugin.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tj-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-pagehead"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:html -->
<span class="tj-dim tj-dim--full" aria-hidden="true"><i>1240</i></span>
<!-- /wp:html --><!-- wp:paragraph {"className":"tj-micro"} -->
<p class="tj-micro"><?php echo wp_kses_post( tenji_studio_t( 'k716728f1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"tj-bar-h tj-bar-h--page"} -->
<h1 class="wp-block-heading tj-bar-h tj-bar-h--page"><?php echo wp_kses_post( tenji_studio_t( 'k716728f1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-lead tj-lead--page"} -->
<p class="tj-lead tj-lead--page"><?php echo wp_kses_post( tenji_studio_t( 'ka7c10349' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tj-sec tj-sec--night","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--night"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:group {"className":"tj-cols","layout":{"type":"default"}} -->
<div class="wp-block-group tj-cols"><!-- wp:group {"className":"tj-col","layout":{"type":"default"}} -->
<div class="wp-block-group tj-col"><!-- wp:html -->
<span class="tj-dim" aria-hidden="true"><i>7460</i></span>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tj-h3 sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading tj-h3 sp-reveal sp-reveal--up"><?php echo wp_kses_post( tenji_studio_t( 'kc7f92163' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-body sp-reveal sp-reveal--up"} -->
<p class="tj-body sp-reveal sp-reveal--up"><?php echo wp_kses_post( tenji_studio_t( 'k5407e494' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"tj-list"} -->
<ul class="wp-block-list tj-list"><!-- wp:list-item -->
<li><?php echo wp_kses_post( tenji_studio_t( 'k152c2670' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo wp_kses_post( tenji_studio_t( 'k5c525f65' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo wp_kses_post( tenji_studio_t( 'kd73d769c' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-col","layout":{"type":"default"}} -->
<div class="wp-block-group tj-col"><!-- wp:html -->
<span class="tj-dim" aria-hidden="true"><i>4360</i></span>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tj-h3"} -->
<h2 class="wp-block-heading tj-h3"><?php echo wp_kses_post( tenji_studio_t( 'k0e145efd' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo wp_kses_post( tenji_studio_t( 'k3065844f' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tj-formcard","layout":{"type":"default"}} -->
<div class="wp-block-group tj-formcard"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'letter@tenji.example',
	'label'   => tenji_studio_t( 'forms_email' ),
	'submit'  => tenji_studio_t( 'forms_subscribe' ),
	'notice'  => tenji_studio_t( 'forms_mail_notice' ),
	'subject' => tenji_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
