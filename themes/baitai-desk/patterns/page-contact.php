<?php
/**
 * Title: Page: Contact
 * Slug: baitai-desk/page-contact
 * Categories: baitai-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Contact: address, hours, the form with a mailto fallback, and directions.
 */
?>
<!-- wp:group {"className":"bd-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull bd-pagehead"><!-- wp:group {"className":"bd-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-pagehead__text"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro">● Contact</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"bd-h1 bd-h1--inner"} -->
<h1 class="wp-block-heading bd-h1 bd-h1--inner">Contact</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-lead"} -->
<p class="bd-lead">The desk is at Wijnhaven 88, 3011 WS Rotterdam. Write to us, book a fit check, or request the sample kit. We answer Monday to Thursday.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"bd-sec bd-sec--dark bd-contact-sec","layout":{"type":"default"},"anchor":"contact-form"} -->
<section id="contact-form" class="wp-block-group alignfull bd-sec bd-sec--dark bd-contact-sec"><!-- wp:group {"className":"bd-sec__in","layout":{"type":"default"}} -->
<div class="wp-block-group bd-sec__in"><!-- wp:group {"className":"bd-contact","layout":{"type":"default"}} -->
<div class="wp-block-group bd-contact"><!-- wp:group {"className":"bd-contact__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-contact__text"><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule">Address and hours</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">Baitai Desk, Wijnhaven 88, 3011 WS Rotterdam, NL. The office has been here since the desk was founded in 2019. Hours are Monday to Thursday, 09:00–17:30 CET. Friday is closed. Friday is the writing day: Kenji Oduya is on scripts, Aiyana Moreau is on kit pages, and the office does not take calls.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">Email desk@baitaidesk.example is read on the days we are open. Use it for a fit check, a rate question, billing, or a request for the sample kit. The subject line we expect for a kit is the one on the button: email the desk for a sample kit. There is no second office and no weekend cover. If you write on Friday, you will hear back from Monday.</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule">Finding the office</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">There is no map on this page. The address is enough for a car or a note to a guest: Wijnhaven 88, 3011 WS Rotterdam, NL. Come during Monday to Thursday, 09:00–17:30 CET, and only when a time has been agreed by email. The people you may be meeting are Mara Lindqvist, Tobias Achterberg, Ines Duarte, Kenji Oduya, Leila Haddad, Samuel Brandt, and Aiyana Moreau. Seven of us share the table where rate sheets are reviewed.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body">We do not hold walk-in pitches. A first conversation is still the 30-minute fit check, which can be a call rather than a visit. Request the sample kit if you want the paper before you travel. Bring the show name either way.</p>
<!-- /wp:paragraph --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"bd-figure"} -->
<figure class="wp-block-image size-full bd-figure"><img src="<?php echo baitai_desk_img( '17-desk-team.webp' ); ?>" alt="A small team around a table reviewing printed rate sheets"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"bd-contact__form","layout":{"type":"default"}} -->
<div class="wp-block-group bd-contact__form"><!-- wp:group {"className":"bd-formcard","layout":{"type":"default"}} -->
<div class="wp-block-group bd-formcard"><!-- wp:heading {"level":2,"className":"bd-h3"} -->
<h2 class="wp-block-heading bd-h3">Write to the desk</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body bd-formcard__note"} -->
<p class="bd-body bd-formcard__note">The contact form asks for your name, your work email, the show name, the average listeners per episode, a message, and consent. The listener field is a choice of three: under 3,000, 3,000 to 10,000, or 10,000 and above. If you are under 3,000 verified listeners, say so. We would rather decline in week 0 than build a kit we cannot stand behind. The form is a request, not a booking. A slot is booked only when it is on the card and Samuel Brandt has a contract. If the form is unavailable, use the mailto fallback and email the desk for a sample kit at desk@baitaidesk.example. Do not look for a separate contact address. This is the desk.</p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:paragraph {"className":"bd-body bd-formcard__note"} -->
<p class="bd-body bd-formcard__note">Send the show name, your work email and your average listeners per episode. The desk replies within two working days.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"bd-cta"} -->
<div class="wp-block-buttons bd-cta"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:desk@baitaidesk.example?subject=<?php echo rawurlencode( baitai_desk_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( baitai_desk_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$bd_fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $bd_fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
