<?php
/**
 * Title: Page: newsletter
 * Slug: zusetsu-studio/page-newsletter
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: The plate letter: heading, what arrives and the subscribe form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--pagehead"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:paragraph {"className":"zs-label"} -->
<p class="zs-label"><?php echo esc_html( zusetsu_studio_t( 'nl_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"zs-h1 zs-h1--inner"} -->
<h1 class="wp-block-heading zs-h1 zs-h1--inner has-xx-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'nl_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-sub","fontSize":"lead"} -->
<p class="zs-sub has-lead-font-size"><?php echo esc_html( zusetsu_studio_t( 'nl_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"zs-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec"><!-- wp:group {"className":"zs-in zs-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in zs-in--760"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"zs-h2 zs-h2--md"} -->
<h2 class="wp-block-heading zs-h2 zs-h2--md has-x-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'nl_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body zs-body--lg"} -->
<p class="zs-body zs-body--lg"><?php echo esc_html( zusetsu_studio_t( 'nl_p1' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'studio@zusetsu.example',
	'label'   => zusetsu_studio_t( 'forms_email' ),
	'submit'  => zusetsu_studio_t( 'forms_subscribe' ),
	'notice'  => zusetsu_studio_t( 'forms_mail_notice' ),
	'subject' => zusetsu_studio_t( 'forms_mail_subject' ),
) ); ?><!-- wp:paragraph {"className":"zs-body"} -->
<p class="zs-body"><?php echo esc_html( zusetsu_studio_t( 'nl_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
