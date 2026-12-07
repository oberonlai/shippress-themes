<?php
/**
 * Title: Footer: desk details and newsletter
 * Slug: baitai-desk/footer-main
 * Categories: baitai-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Charcoal footer in four columns: the desk and address, hours, anchors and legal links, and the Rate Notes email strip, then the round back-to-top button.
 */
?>
<!-- wp:group {"align":"full","className":"bd-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bd-footer"><!-- wp:group {"className":"bd-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group bd-footer__grid"><!-- wp:group {"className":"bd-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group bd-footer__col"><!-- wp:paragraph {"className":"bd-footer__brand"} -->
<p class="bd-footer__brand">Baitai Desk</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-footer__text"} -->
<p class="bd-footer__text">A sponsorship sales desk for B2B podcast shows. Twelve shows, four slots per episode, 18 percent on booked slots, no retainer.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"bd-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group bd-footer__col"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro">● Visit and hours</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-footer__text"} -->
<p class="bd-footer__text">Wijnhaven 88, 3011 WS Rotterdam, NL<br>Monday to Thursday, 09:00–17:30 CET<br>Friday closed for a writing day</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-footer__text"} -->
<p class="bd-footer__text"><a href="mailto:desk@baitaidesk.example">desk@baitaidesk.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"bd-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group bd-footer__col"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro">● On this site</p>
<!-- /wp:paragraph --><!-- wp:list {"className":"bd-footer__links"} -->
<ul class="wp-block-list bd-footer__links"><!-- wp:list-item -->
<li><a href="/about/">The desk</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/kit/">Sample kit</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/rates/">Rates</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/shows/">Shows</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/process/">How it works</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/stories/">Case notes</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/contact/">Contact</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/newsletter/">Rate Notes</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/privacy/">Privacy</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/terms/">Terms</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"bd-footer__col bd-footer__news","layout":{"type":"default"}} -->
<div class="wp-block-group bd-footer__col bd-footer__news"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro">● Rate Notes</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-footer__text"} -->
<p class="bd-footer__text">The waitlist for the 2027 rate card.</p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'desk@baitaidesk.example',
	'label'   => baitai_desk_t( 'forms_email' ),
	'submit'  => baitai_desk_t( 'forms_subscribe' ),
	'notice'  => baitai_desk_t( 'forms_mail_notice' ),
	'subject' => baitai_desk_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"bd-footer__base","layout":{"type":"default"}} -->
<div class="wp-block-group bd-footer__base"><!-- wp:paragraph {"className":"bd-footer__copy"} -->
<p class="bd-footer__copy">© 2027 Baitai Desk, Rotterdam. Prices in euros, per episode.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-totop"} -->
<p class="bd-totop"><a href="#top" aria-label="Back to top"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 12V2M2.500 6.500 7 2l4.500 4.500"/></svg></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
