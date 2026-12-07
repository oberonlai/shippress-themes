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
<p class="ak-label">Monthly, first Tuesday</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"ak-h1 ak-h1--inner"} -->
<h1 class="wp-block-heading ak-h1 ak-h1--inner">The order-week letter</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ak-lead"} -->
<p class="ak-lead">The order-week letter is a monthly note for shop owners who want the next Review Week dates before a public page repeats them.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ak-phead__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ak-phead__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ak-phead__img"} -->
<figure class="wp-block-image size-full ak-phead__img"><img src="<?php echo akinai_cohort_img( 'img-16-order-hands.webp' ); ?>" alt="Hands writing an order on a clipboard beside cloth swatches and a cobalt pen."/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"className":"ak-sec ak-letter ak-letter--page","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull ak-sec ak-letter ak-letter--page"><!-- wp:group {"className":"ak-sec__in ak-news ak-newsgrid","layout":{"type":"default"}} -->
<div class="wp-block-group ak-sec__in ak-news ak-newsgrid"><!-- wp:group {"className":"ak-news__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ak-news__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body">It goes out on the first Tuesday. You can unsubscribe at any time.</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"ak-h2 ak-h2--block"} -->
<h2 class="wp-block-heading ak-h2 ak-h2--block">What each issue holds</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body">Each issue holds three things, and it does not hold a sales list. First, one line read with the six questions, in the same order used in the room: cloth, cost, margin, minimum, lead time, and fit with the shop. The margin figure, when a sheet states one, is the maker's RRP divided by wholesale, and it is printed as the sheet's own figure. Second, the next week's seat dates, ahead of a wider repeat. The 2027 weeks already published are Week 14, 8–12 February; Week 15, 12–16 April; Week 16, 14–18 June; and Week 17, 20–24 September, each with 12 seats. Third, one note from the order desk: something written down on a Friday, with the shop's name only when the shop has agreed to be in a story.</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"ak-h2 ak-h2--block"} -->
<h2 class="wp-block-heading ak-h2 ak-h2--block">When it arrives</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body">The letter goes out once a month, on the first Tuesday. There is no weekly edition and no extra issue when a week fills. If a seat count changes, the next first Tuesday carries it. You can unsubscribe at any time, from the link in the letter or by writing to seats@akinai-cohort.example. You are not on the list until we reply. Sending the form only opens your email app. The notice on the form says the same thing: you are not on the list until we reply. Studio hours for that reply are Monday to Friday, 09:00–17:30. The subject line that reaches the right desk is Join The order-week letter.</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"ak-h2 ak-h2--block"} -->
<h2 class="wp-block-heading ak-h2 ak-h2--block">A sample issue, in outline</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body">A sample issue runs in this order. The date line names the first Tuesday it was sent. One line is read in six short sentences: for example Kettle &amp; Loom spring shirting, clothing, minimum 12 units, lead time 8 weeks, margin at RRP 2.2× as the sheet states it. Then the seat dates: the next open week, the dates, the twelve seats, and the fee of €1,450 excluding VAT, with the second seat from the same shop at €980. Then one note from the order desk, in the voice of the room, not a result. The issue ends with how to reserve a seat and how to unsubscribe. It does not include a private rail day pitch, a press clipping, or a promise about how a line will sell.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ak-formcard ak-formcard--side","layout":{"type":"default"}} -->
<div class="wp-block-group ak-formcard ak-formcard--side"><!-- wp:heading {"level":2,"className":"ak-h2 ak-h2--block"} -->
<h2 class="wp-block-heading ak-h2 ak-h2--block">Your address, and nothing else</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ak-body"} -->
<p class="ak-body">The letter form asks for your email and nothing more. The request goes to seats@akinai-cohort.example. We use that address to send the letter and to reply. We do not ask for a shop name, a town, or a card number on this page. If you would rather not use the form, write to seats@akinai-cohort.example with the subject Join The order-week letter. To book a chair, use Reserve a seat instead. A seat is held for five working days after we confirm it, invoiced in 14 days, with a full refund up to 21 days before the week and a free transfer up to 7 days before. The letter is the dates. The seat is a separate step.</p>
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
