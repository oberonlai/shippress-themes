<?php
/**
 * Title: Page: Newsletter
 * Slug: akinai-cohort/page-newsletter
 * Categories: akinai-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Newsletter: split head, what each issue holds, when it arrives, and the early-access letter form slot with a visible mailto notice.
 */
?>
<!-- wp:group {"className":"ak-phead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull ak-phead"><!-- wp:group {"className":"ak-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ak-phead__grid"><!-- wp:group {"className":"ak-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group ak-phead__text"><!-- wp:paragraph {"className":"ak-label"} -->
<p class="ak-label"><?php echo wp_kses_post( akinai_cohort_t( 'k2231db0f' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"ak-h1 ak-h1--inner"} -->
<h1 class="wp-block-heading ak-h1 ak-h1--inner"><?php echo wp_kses_post( akinai_cohort_t( 'k5203e1c6' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ak-lead"} -->
<p class="ak-lead"><?php echo wp_kses_post( akinai_cohort_t( 'kf8a95d6e' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ak-phead__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ak-phead__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ak-phead__img"} -->
<figure class="wp-block-image size-full ak-phead__img"><img src="<?php echo akinai_cohort_img( 'img-16-order-hands.webp' ); ?>" alt="<?php echo esc_attr( akinai_cohort_t( 'af72ebe06' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"ak-sec ak-letter ak-letter--page","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull ak-sec ak-letter ak-letter--page"><!-- wp:group {"className":"ak-sec__in ak-news ak-newsgrid","layout":{"type":"default"}} -->
<div class="wp-block-group ak-sec__in ak-news ak-newsgrid"><!-- wp:group {"className":"ak-news__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ak-news__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body"><?php echo wp_kses_post( akinai_cohort_t( 'kb667e9d3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"ak-h2 ak-h2--block"} -->
<h2 class="wp-block-heading ak-h2 ak-h2--block"><?php echo wp_kses_post( akinai_cohort_t( 'k806db5cf' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body"><?php echo wp_kses_post( akinai_cohort_t( 'kcdc5467d' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"ak-h2 ak-h2--block"} -->
<h2 class="wp-block-heading ak-h2 ak-h2--block"><?php echo wp_kses_post( akinai_cohort_t( 'k8115abad' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body"><?php echo wp_kses_post( akinai_cohort_t( 'k930e36d9' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"ak-h2 ak-h2--block"} -->
<h2 class="wp-block-heading ak-h2 ak-h2--block"><?php echo wp_kses_post( akinai_cohort_t( 'k09e101b7' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body"><?php echo wp_kses_post( akinai_cohort_t( 'k0615f512' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ak-formcard ak-formcard--side","layout":{"type":"default"}} -->
<div class="wp-block-group ak-formcard ak-formcard--side"><!-- wp:heading {"level":2,"className":"ak-h2 ak-h2--block"} -->
<h2 class="wp-block-heading ak-h2 ak-h2--block"><?php echo wp_kses_post( akinai_cohort_t( 'k336b5274' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body"><?php echo wp_kses_post( akinai_cohort_t( 'kb3ced506' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"ak-formcard__slot ak-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group ak-formcard__slot ak-letter__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'seats@akinai-cohort.example',
	'label'   => akinai_cohort_t( 'forms_email' ),
	'submit'  => akinai_cohort_t( 'forms_subscribe' ),
	'notice'  => akinai_cohort_t( 'forms_mail_notice' ),
	'subject' => akinai_cohort_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
