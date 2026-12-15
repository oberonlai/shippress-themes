<?php
/**
 * Title: Home: book a site walk
 * Slug: kukan-studio/front-book
 * Categories: kukan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Night band: large booking bar, address and hours, and the early walk list newsletter slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--night kk-book","anchor":"book","layout":{"type":"default"}} -->
<section id="book" class="wp-block-group alignfull kk-sec kk-sec--night kk-book"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:heading {"level":2,"className":"kk-caps kk-caps--white"} -->
<h2 class="wp-block-heading kk-caps kk-caps--white"><?php echo esc_html( kukan_studio_t( 'book_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"align":"full","className":"kk-bar kk-bar--lg","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-bar kk-bar--lg"><!-- wp:group {"className":"kk-in kk-bar__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-bar__in"><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-btn kk-btn--acid"} -->
<div class="wp-block-button kk-btn kk-btn--acid"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( kukan_studio_t( 'cta_book' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-in kk-book__cols","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-book__cols"><!-- wp:group {"className":"kk-book__l","layout":{"type":"default"}} -->
<div class="wp-block-group kk-book__l"><!-- wp:paragraph {"className":"kk-book__p"} -->
<p class="kk-book__p"><?php echo esc_html( kukan_studio_t( 'book_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-book__addr"} -->
<p class="kk-book__addr"><?php echo esc_html( kukan_studio_t( 'book_addr' ) ); ?><br><?php echo esc_html( kukan_studio_t( 'book_hours' ) ); ?><br><a href="mailto:walk@kukan-studio.example">walk@kukan-studio.example</a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-book__p"} -->
<p class="kk-book__p"><?php echo esc_html( kukan_studio_t( 'book_reply' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-book__r","layout":{"type":"default"}} -->
<div class="wp-block-group kk-book__r"><!-- wp:heading {"level":3,"className":"kk-book__nh"} -->
<h3 class="wp-block-heading kk-book__nh"><?php echo esc_html( kukan_studio_t( 'nl_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-book__p"} -->
<p class="kk-book__p"><?php echo esc_html( kukan_studio_t( 'nl_line' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'walk@kukan-studio.example',
	'label'   => kukan_studio_t( 'forms_email' ),
	'submit'  => kukan_studio_t( 'forms_subscribe' ),
	'notice'  => kukan_studio_t( 'forms_mail_notice' ),
	'subject' => kukan_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
