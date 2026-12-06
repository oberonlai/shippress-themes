<?php
/**
 * Title: Footer: academy details
 * Slug: norikae-academy/footer-main
 * Categories: norikae-academy
 * Viewport Width: 1440
 * Inserter: no
 * Description: Deep-navy footer with the address, course and academy links and the waitlist form slot.
 */
?>
<!-- wp:group {"align":"full","className":"na-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull na-footer"><!-- wp:group {"className":"na-footer__in","layout":{"type":"default"}} -->
<div class="wp-block-group na-footer__in"><!-- wp:group {"className":"na-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group na-footer__grid"><!-- wp:group {"className":"na-fcol na-fcol--brand","layout":{"type":"default"}} -->
<div class="wp-block-group na-fcol na-fcol--brand"><!-- wp:paragraph {"className":"na-fbrand"} -->
<p class="na-fbrand">Norikae Academy</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp">Studio 3B, Havenkade 14, 3011 Rotterdam, Netherlands.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp">Enquiries answered Mon–Fri 09:00–17:00 CET, within one working day.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp"><a href="mailto:hello@norikae-academy.example">hello@norikae-academy.example</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"na-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group na-fcol"><!-- wp:heading {"level":3,"className":"na-fh"} -->
<h3 class="wp-block-heading na-fh">Course</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp"><a href="/preview/">Preview</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp"><a href="/curriculum/">Curriculum</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp"><a href="/enrol/">Enrol</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp"><a href="/#fees">Fees</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"na-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group na-fcol"><!-- wp:heading {"level":3,"className":"na-fh"} -->
<h3 class="wp-block-heading na-fh">Academy</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp"><a href="/about/">About</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp"><a href="/instructors/">Instructors</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp"><a href="/stories/">Stories</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp"><a href="/journal/">Journal</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp"><a href="/contact/">Contact</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"na-fcol na-fcol--wait","layout":{"type":"default"}} -->
<div class="wp-block-group na-fcol na-fcol--wait"><!-- wp:heading {"level":3,"className":"na-fh"} -->
<h3 class="wp-block-heading na-fh">Waitlist</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp">Waitlist for Cohort 08 and the monthly Handover Notes letter, sent on the first Tuesday.</p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@norikae-academy.example',
	'label'   => norikae_academy_t( 'forms_email' ),
	'submit'  => norikae_academy_t( 'forms_subscribe' ),
	'notice'  => norikae_academy_t( 'forms_mail_notice' ),
	'subject' => norikae_academy_t( 'forms_mail_subject' ),
) ); ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"na-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group na-footer__bar"><!-- wp:paragraph {"className":"na-fp"} -->
<p class="na-fp">© 2027 Norikae Academy</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"na-fp na-fp--links"} -->
<p class="na-fp na-fp--links"><a href="/privacy/">Privacy</a> · <a href="/terms/">Terms</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
