<?php
/**
 * Title: Page: Rate Notes
 * Slug: baitai-desk/page-newsletter
 * Categories: baitai-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Rate Notes: the 2027 rate card waitlist, an email field and a send-by-mail request.
 */
?>
<!-- wp:group {"className":"bd-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull bd-pagehead"><!-- wp:group {"className":"bd-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-pagehead__text"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro">● Rate Notes</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"bd-h1 bd-h1--inner"} -->
<h1 class="wp-block-heading bd-h1 bd-h1--inner">Rate Notes</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-lead"} -->
<p class="bd-lead">Rate Notes is the waitlist for the 2027 rate card. Leave a work email and we will send the card when it is issued to the list. You are not subscribed by typing alone.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"bd-sec bd-sec--dark bd-contact-sec","layout":{"type":"default"},"anchor":"signup"} -->
<section id="signup" class="wp-block-group alignfull bd-sec bd-sec--dark bd-contact-sec"><!-- wp:group {"className":"bd-sec__in","layout":{"type":"default"}} -->
<div class="wp-block-group bd-sec__in"><!-- wp:group {"className":"bd-contact","layout":{"type":"default"}} -->
<div class="wp-block-group bd-contact"><!-- wp:group {"className":"bd-contact__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-contact__text"><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule">The 2027 rate card, by email</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">Rate Notes is one email list, for one object: the 2027 rate card. The card is the six lines the desk already sells. Pre-roll 15 seconds €280. Mid-roll 60 seconds €640. Mid-roll 90 seconds host-read €820. Post-roll 30 seconds €190. Episode presenting sponsor €1,450.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">Quarter package, four episodes of the 60-second mid-roll, €2,300. The note does not carry a different set of prices for people who read it early. It is the same card hosts keep and sponsors see on the one-sheet. Twelve shows are on the desk. The list is how a buyer or a host asks to receive that card in the inbox. It is not a feed of sponsor leads, and it is not a discount list.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"bd-contact__form","layout":{"type":"default"}} -->
<div class="wp-block-group bd-contact__form"><!-- wp:group {"className":"bd-formcard","layout":{"type":"default"}} -->
<div class="wp-block-group bd-formcard"><!-- wp:heading {"level":2,"className":"bd-h3"} -->
<h2 class="wp-block-heading bd-h3">Join the waitlist</h2>
<!-- /wp:heading --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'desk@baitaidesk.example',
	'label'   => baitai_desk_t( 'forms_email' ),
	'submit'  => baitai_desk_t( 'forms_subscribe' ),
	'notice'  => baitai_desk_t( 'forms_mail_notice' ),
	'subject' => baitai_desk_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"bd-sec bd-sec--pale","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull bd-sec bd-sec--pale"><!-- wp:group {"className":"bd-sec__in","layout":{"type":"default"}} -->
<div class="wp-block-group bd-sec__in"><!-- wp:group {"className":"bd-split","layout":{"type":"default"}} -->
<div class="wp-block-group bd-split"><!-- wp:group {"className":"bd-split__img","layout":{"type":"default"}} -->
<div class="wp-block-group bd-split__img"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"bd-split__fig"} -->
<figure class="wp-block-image size-full bd-split__fig"><img src="<?php echo baitai_desk_img( '18-headphones-shelf.webp' ); ?>" alt="A shelf of headphones and cables in fine film grain"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"bd-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-split__text"><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule">How signup works</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">The page asks for one field: your email. Submit sends the request. If no newsletter plugin is connected, the form opens your mail app with the address you typed and the notice: this opens your mail app to send the request — you are not subscribed yet. Until that mail is sent, and until the desk confirms it, you are not on Rate Notes. We would rather say that in the sentence under the button than imply a subscription that did not happen.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">The same strip appears on the home page and in the footer. All three use the same single email field. Consent language on the contact form is separate. This page does not ask for a show name.</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule">What the note will not do</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">A Rate Note will not offer a price below the card, a fifth slot, or a retainer. The desk fee remains 18% of booked slots. The audience floor remains 3,000 verified listeners per episode. Reports remain due within 7 days of an episode.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">Hours remain Monday to Thursday, 09:00–17:30 CET, and the address remains Wijnhaven 88, 3011 WS Rotterdam. If your question is about a specific show — Ledger Hours, Fleet Notes, Stack &amp; Margin, The Procurement Room, Quiet Compliance, Shift Report, Unit Economics Weekly, or The Freight Desk — write to desk@baitaidesk.example instead of waiting for the list. To see paper now, request the sample kit. The kit is the card, the script, and the desk sheet, not a preview of a lower rate.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
