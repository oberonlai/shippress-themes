<?php
/**
 * Title: News: head and list
 * Slug: keisan-actuaries/tpl-journal
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, notes
 * Viewport Width: 1440
 * Inserter: no
 * Description: News page head and the post list.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kz-phead kz-phead--inner","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kz-phead kz-phead--inner"><!-- wp:group {"className":"kz-phead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group kz-phead__panel"><!-- wp:paragraph {"className":"kz-phead__label"} -->
<p class="kz-phead__label"><?php echo esc_html( keisan_actuaries_t( 'news_label' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"kz-h1 kz-h1--page kz-phead__h"} -->
<h1 class="wp-block-heading kz-h1 kz-h1--page kz-phead__h"><?php echo esc_html( keisan_actuaries_t( 'news_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-lead kz-phead__lead"} -->
<p class="kz-lead kz-phead__lead"><?php echo esc_html( keisan_actuaries_t( 'news_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kz-phead__img sp-parallax"} -->
<figure class="wp-block-image size-full kz-phead__img sp-parallax"><img src="<?php echo keisan_actuaries_img( 'window-bench.webp' ); ?>" alt=""/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->


<!-- wp:pattern {"slug":"keisan-actuaries/tpl-archive-list"} /-->

<!-- wp:group {"tagName":"section","align":"full","className":"kz-sec kz-jfoot","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kz-sec kz-jfoot"><!-- wp:paragraph {"className":"kz-body kz-jnote"} -->
<p class="kz-body kz-jnote"><strong><?php echo esc_html( keisan_actuaries_t( 'news_arr_h' ) ); ?>.</strong> <?php echo esc_html( keisan_actuaries_t( 'news_arr_p' ) ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"kz-sec kz-auroraSec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kz-sec kz-auroraSec"><!-- wp:group {"className":"kz-aurora","layout":{"type":"default"}} -->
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
<p class="kz-eyebrow"><?php echo esc_html( keisan_actuaries_t( 'news_use_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"kz-title"} -->
<h2 class="wp-block-heading kz-title"><?php echo esc_html( keisan_actuaries_t( 'news_use_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-body"} -->
<p class="kz-body"><?php echo esc_html( keisan_actuaries_t( 'news_use_p' ) ); ?></p>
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
<div class="wp-block-group kz-fcard"><!-- wp:heading {"level":3,"className":"kz-fcard__t"} -->
<h3 class="wp-block-heading kz-fcard__t"><?php echo esc_html( keisan_actuaries_t( 'news_join' ) ); ?></h3>
<!-- /wp:heading -->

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
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
