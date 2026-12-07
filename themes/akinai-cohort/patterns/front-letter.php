<?php
/**
 * Title: Front: the letter
 * Slug: akinai-cohort/front-letter
 * Categories: akinai-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Early-access letter: copy left, white card with photo strip and the newsletter form slot right.
 */
?>
<!-- wp:group {"className":"ak-letter","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section id="letter" class="wp-block-group alignfull ak-letter"><!-- wp:group {"className":"ak-letter__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ak-letter__grid"><!-- wp:group {"className":"ak-letter__text","layout":{"type":"default"}} -->
<div class="wp-block-group ak-letter__text"><!-- wp:paragraph {"className":"ak-tab"} -->
<p class="ak-tab">The letter</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ak-h2 ak-h2--block"} -->
<h2 class="wp-block-heading ak-h2 ak-h2--block">Seat dates before anyone else</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body">The order-week letter arrives once a month, on the first Tuesday. Each issue reads one line with the six questions, lists the next seat dates before they go public, and ends with a short note from the order desk.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body">Leave your email and we send the request on to the Rail Room. Unsubscribe any time by writing back.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ak-letter__card","layout":{"type":"default"}} -->
<div class="wp-block-group ak-letter__card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ak-letter__img"} -->
<figure class="wp-block-image size-full ak-letter__img"><img src="<?php echo akinai_cohort_img( 'img-16-order-hands.webp' ); ?>" alt="Hands writing an order on a clipboard beside cloth swatches and a cobalt pen."/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ak-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group ak-letter__form"><?php echo shippress_form_slot( array(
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
