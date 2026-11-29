<?php
/**
 * Title: Home: request an engagement brief (aurora panel)
 * Slug: keisan-actuaries/front-request
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, request, newsletter
 * Viewport Width: 1440
 * Description: Rounded aurora panel with blurred pastel blobs, the lead and the request button on the left and a white feature card on the right, then a slim newsletter row with the subscribe slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"request","className":"kz-sec kz-request","layout":{"type":"default"}} -->
<section id="request" class="wp-block-group alignfull kz-sec kz-request"><!-- wp:group {"className":"kz-aurora","layout":{"type":"default"}} -->
<div class="wp-block-group kz-aurora"><!-- wp:group {"className":"kz-aurora__blobs","layout":{"type":"default"}} -->
<div class="wp-block-group kz-aurora__blobs" aria-hidden="true"><!-- wp:group {"className":"kz-blob kz-blob--1","layout":{"type":"default"}} -->
<div class="wp-block-group kz-blob kz-blob--1"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-blob kz-blob--2","layout":{"type":"default"}} -->
<div class="wp-block-group kz-blob kz-blob--2"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-blob kz-blob--3","layout":{"type":"default"}} -->
<div class="wp-block-group kz-blob kz-blob--3"></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-aurora__in","layout":{"type":"default"}} -->
<div class="wp-block-group kz-aurora__in"><!-- wp:group {"className":"kz-aurora__l","layout":{"type":"default"}} -->
<div class="wp-block-group kz-aurora__l"><!-- wp:paragraph {"className":"kz-eyebrow"} -->
<p class="kz-eyebrow"><?php echo esc_html( keisan_actuaries_t( 'req_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"kz-title"} -->
<h2 class="wp-block-heading kz-title"><?php echo esc_html( keisan_actuaries_t( 'req_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-lead"} -->
<p class="kz-lead"><?php echo esc_html( keisan_actuaries_t( 'req_lead' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-body"} -->
<p class="kz-body"><?php echo esc_html( keisan_actuaries_t( 'req_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"kz-req__btns"} -->
<div class="wp-block-buttons kz-req__btns">
<!-- wp:button {"className":"kz-btn kz-btn--wide kz-btn--chev"} -->
<div class="wp-block-button kz-btn kz-btn--wide kz-btn--chev"><a class="wp-block-button__link wp-element-button" href="<?php echo keisan_actuaries_url( '/request-a-brief/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'cta' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-fcard","layout":{"type":"default"}} -->
<div class="wp-block-group kz-fcard"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kz-fcard__img"} -->
<figure class="wp-block-image size-full kz-fcard__img"><img src="<?php echo keisan_actuaries_img( 'letter-desk.webp' ); ?>" alt="<?php echo esc_attr( keisan_actuaries_t( 'alt_letter' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"kz-fcard__t"} -->
<h3 class="wp-block-heading kz-fcard__t"><?php echo esc_html( keisan_actuaries_t( 'feat_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-fcard__d"} -->
<p class="kz-fcard__d"><?php echo esc_html( keisan_actuaries_t( 'feat_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-nl","layout":{"type":"default"}} -->
<div class="wp-block-group kz-nl"><!-- wp:group {"className":"kz-nl__text","layout":{"type":"default"}} -->
<div class="wp-block-group kz-nl__text"><!-- wp:heading {"level":3,"className":"kz-nl__t"} -->
<h3 class="wp-block-heading kz-nl__t"><?php echo esc_html( keisan_actuaries_t( 'nl_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-nl__p"} -->
<p class="kz-nl__p"><?php echo esc_html( keisan_actuaries_t( 'nl_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-nl__form","layout":{"type":"default"}} -->
<div class="wp-block-group kz-nl__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@keisan-actuaries.example',
	'label'   => keisan_actuaries_t( 'forms_email' ),
	'submit'  => keisan_actuaries_t( 'forms_subscribe' ),
	'notice'  => keisan_actuaries_t( 'forms_mail_notice' ),
	'subject' => keisan_actuaries_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
