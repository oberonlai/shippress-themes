<?php
/**
 * Title: Page: Newsletter
 * Slug: mihon-studio/page-newsletter
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Grid head, what each letter contains, a white band with the newsletter slot, a sample outline and the privacy line.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-sec--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-sec--head"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:html -->
<div class="mh-strip"><figure><img src="<?php echo mihon_studio_img( 'img-12.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img12' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure><img src="<?php echo mihon_studio_img( 'img-03.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img03' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure><img src="<?php echo mihon_studio_img( 'img-06.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img06' ); ?>" width="1400" height="1050" loading="eager"/></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"mh-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead"><!-- wp:heading {"level":1,"className":"mh-h1 mh-h1--inner","fontSize":"xx-large"} -->
<h1 class="wp-block-heading mh-h1 mh-h1--inner has-xx-large-font-size"><?php echo esc_html( mihon_studio_t( 'pg_newsletter_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:group {"className":"mh-pagehead__side","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead__side"><!-- wp:paragraph {"className":"mh-index"} -->
<p class="mh-index">09 / 10</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-crumb"} -->
<p class="mh-crumb"><?php echo esc_html( mihon_studio_t( 'crumb_newsletter' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-lede","fontSize":"lead"} -->
<p class="mh-lede has-lead-font-size"><?php echo esc_html( mihon_studio_t( 'pg_newsletter_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","anchor":"what-it-is","align":"full","className":"mh-sec mh-sec--inner","layout":{"type":"default"}} -->
<section id="what-it-is" class="wp-block-group alignfull mh-sec mh-sec--inner"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-isec","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec"><!-- wp:group {"className":"mh-isec__h","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__h"><!-- wp:heading {"level":2,"className":"mh-isec__t","fontSize":"x-large"} -->
<h2 class="wp-block-heading mh-isec__t has-x-large-font-size"><?php echo esc_html( mihon_studio_t( 'in_newsletter_0_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-isec__b","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__b"><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_newsletter_0_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_newsletter_0_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","anchor":"subscribe","align":"full","className":"mh-sec mh-sec--inner mh-sec--white mh-sec--letter","layout":{"type":"default"}} -->
<section id="subscribe" class="wp-block-group alignfull mh-sec mh-sec--inner mh-sec--white mh-sec--letter"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-isec","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec"><!-- wp:group {"className":"mh-isec__h","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__h"><!-- wp:paragraph {"className":"mh-tag mh-tag--w"} -->
<p class="mh-tag mh-tag--w"><?php echo esc_html( mihon_studio_t( 'letter_tag' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-letter__p"} -->
<p class="mh-letter__p"><?php echo esc_html( mihon_studio_t( 'letter_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-isec__b","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__b"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'studio@mihon-studio.example',
	'label'   => mihon_studio_t( 'forms_email' ),
	'submit'  => mihon_studio_t( 'forms_subscribe' ),
	'notice'  => mihon_studio_t( 'forms_mail_notice' ),
	'subject' => mihon_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","anchor":"sample","align":"full","className":"mh-sec mh-sec--inner","layout":{"type":"default"}} -->
<section id="sample" class="wp-block-group alignfull mh-sec mh-sec--inner"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-isec","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec"><!-- wp:group {"className":"mh-isec__h","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__h"><!-- wp:heading {"level":2,"className":"mh-isec__t","fontSize":"x-large"} -->
<h2 class="wp-block-heading mh-isec__t has-x-large-font-size"><?php echo esc_html( mihon_studio_t( 'in_newsletter_1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-isec__b","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__b"><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_newsletter_1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_newsletter_1_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","anchor":"privacy","align":"full","className":"mh-sec mh-sec--inner","layout":{"type":"default"}} -->
<section id="privacy" class="wp-block-group alignfull mh-sec mh-sec--inner"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-isec","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec"><!-- wp:group {"className":"mh-isec__h","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__h"><!-- wp:heading {"level":2,"className":"mh-isec__t","fontSize":"x-large"} -->
<h2 class="wp-block-heading mh-isec__t has-x-large-font-size"><?php echo esc_html( mihon_studio_t( 'in_newsletter_2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-isec__b","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__b"><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_newsletter_2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_newsletter_2_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
