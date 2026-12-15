<?php
/**
 * Title: Page: The plate letter
 * Slug: mihari-photograph/page-newsletter
 * Categories: mihari-photograph
 * Inserter: no
 * Viewport Width: 1440
 * Description: The standalone plate letter page: a matted plate, how the letter works and an email slot that works without plugins (opens the email app, disclosed, not a subscription).
 */
?>
<!-- wp:group {"tagName":"section","className":"mp-sec mp-inner","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mp-sec mp-inner"><!-- wp:group {"className":"mp-in mp-line mp-line--head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-line mp-line--head"><!-- wp:paragraph {"className":"mp-line__label"} -->
<p class="mp-line__label"><?php echo esc_html( mihari_photograph_t( 'nlp_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"mp-rule mp-rule--head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-rule mp-rule--head"><!-- wp:paragraph {"className":"mp-rule__sp"} -->
<p class="mp-rule__sp"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-intro","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-intro"><!-- wp:paragraph {"className":"mp-lead"} -->
<p class="mp-lead"><?php echo esc_html( mihari_photograph_t( 'newsletter_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-split mp-split--plate","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-split mp-split--plate"><!-- wp:group {"className":"mp-split__fig","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__fig"><!-- wp:group {"className":"mp-fig mp-fig--wide","layout":{"type":"default"}} -->
<div class="wp-block-group mp-fig mp-fig--wide"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mp-fig__img"} -->
<figure class="wp-block-image size-full mp-fig__img"><img src="<?php echo mihari_photograph_img( 'newsletter-prints.webp' ); ?>" alt="<?php echo mihari_photograph_a( 'alt_p17' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"mp-capline"} -->
<p class="mp-capline"><?php echo esc_html( mihari_photograph_t( 'nlp_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-split__body mp-aside","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__body mp-aside"><!-- wp:paragraph {"className":"mp-prose mp-prose--sm"} -->
<p class="mp-prose mp-prose--sm"><?php echo esc_html( mihari_photograph_t( 'nl_text' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-split mp-split--sec ","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-split mp-split--sec "><!-- wp:group {"className":"mp-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__head"><!-- wp:paragraph {"className":"mp-label"} -->
<p class="mp-label">01</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"mp-h2 mp-h2--sec"} -->
<h2 class="wp-block-heading mp-h2 mp-h2--sec"><?php echo esc_html( mihari_photograph_t( 'newsletter_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-split__body sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__body sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mp-prose"} -->
<p class="mp-prose"><?php echo esc_html( mihari_photograph_t( 'newsletter_s1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-split mp-split--sec","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-split mp-split--sec"><!-- wp:group {"className":"mp-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__head"><!-- wp:paragraph {"className":"mp-label"} -->
<p class="mp-label">02</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"mp-h2 mp-h2--sec"} -->
<h2 class="wp-block-heading mp-h2 mp-h2--sec"><?php echo esc_html( mihari_photograph_t( 'newsletter_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-split__body","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__body"><!-- wp:paragraph {"className":"mp-prose"} -->
<p class="mp-prose"><?php echo esc_html( mihari_photograph_t( 'newsletter_s2_b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"mp-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group mp-formbox"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'studio@mihari-photograph.example',
	'label'   => mihari_photograph_t( 'forms_email' ),
	'submit'  => mihari_photograph_t( 'forms_subscribe' ),
	'notice'  => mihari_photograph_t( 'forms_mail_notice' ),
	'subject' => mihari_photograph_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
