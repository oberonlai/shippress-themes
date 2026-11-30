<?php
/**
 * Title: Page: Yard Notes (newsletter)
 * Slug: kuren-college/page-newsletter
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Description: An outline frame holding the newsletter form slot (required email and submit, honest mail notice), then what the letter contains and who it is for.
 */
?>
<!-- wp:group {"className":"kc-pagehead kc-pagehead--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-pagehead kc-pagehead--plain"><!-- wp:group {"className":"kc-in kc-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pagehead__in"><!-- wp:paragraph {"className":"kc-crumb"} -->
<p class="kc-crumb"><a href="<?php echo kuren_college_url( '/' ); ?>"><?php echo esc_html( kuren_college_t( 'crumb_home' ) ); ?></a> <span aria-hidden="true">/</span> <?php echo esc_html( kuren_college_t( 't_newsletter' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-title {"level":1,"className":"kc-h1 kc-h1--page"} /-->
<!-- wp:paragraph {"className":"kc-lede kc-lede--plain"} -->
<p class="kc-lede kc-lede--plain"><?php echo esc_html( kuren_college_t( 'newsletter_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-pad kc-notespage","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-pad kc-notespage"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-frame kc-frame--notes kc-frame--form","layout":{"type":"default"}} -->
<div class="wp-block-group kc-frame kc-frame--notes kc-frame--form"><!-- wp:paragraph {"className":"kc-card__legend"} -->
<p class="kc-card__legend"><?php echo esc_html( kuren_college_t( 'news_leg' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"kc-h3 kc-h3--sm"} -->
<h2 class="wp-block-heading kc-h3 kc-h3--sm"><?php echo esc_html( kuren_college_t( 'news_form_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-form","layout":{"type":"default"}} -->
<div class="wp-block-group kc-form"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'office@kuren-college.example', 'label' => kuren_college_t( 'forms_email' ), 'submit' => kuren_college_t( 'forms_subscribe' ), 'notice' => kuren_college_t( 'forms_mail_notice' ), 'subject' => kuren_college_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-split-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-split-sec"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-split kc-split--media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split kc-split--media"><!-- wp:group {"className":"kc-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-photo--32"} -->
<figure class="wp-block-image size-full kc-photo kc-photo--32"><img src="<?php echo kuren_college_img( 'p11-mat-laying.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p11' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__text"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'newsletter_h0' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'newsletter_b0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'newsletter_h1' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'newsletter_b1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'newsletter_h2' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'newsletter_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
