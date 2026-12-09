<?php
/**
 * Title: Footer: newsletter row, address, hours, pages and contact
 * Slug: keisho-advisors/footer-main
 * Categories: keisho-advisors
 * Inserter: no
 * Viewport Width: 1440
 * Description: Deep iron footer: a newsletter row with the Handover Letter slot (email field and submit work without plugins), four columns (wordmark and address, hours, pages, emails and phone) and a copyright strip.
 */
?>
<!-- wp:group {"align":"full","className":"kd-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kd-foot"><!-- wp:group {"className":"kd-foot__top","layout":{"type":"default"}} -->
<div class="wp-block-group kd-foot__top"><!-- wp:group {"className":"kd-in kd-foot__news","layout":{"type":"default"}} -->
<div class="wp-block-group kd-in kd-foot__news"><!-- wp:group {"className":"kd-foot__nl","layout":{"type":"default"}} -->
<div class="wp-block-group kd-foot__nl"><!-- wp:heading {"level":3,"className":"kd-foot__nh"} -->
<h3 class="wp-block-heading kd-foot__nh">The Handover Letter</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kd-foot__ns"} -->
<p class="kd-foot__ns">Four letters a year. One case, one question, one date.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kd-foot__nr","layout":{"type":"default"}} -->
<div class="wp-block-group kd-foot__nr"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'briefings@keisho-advisors.example',
	'label'   => keisho_advisors_t( 'forms_email' ),
	'submit'  => keisho_advisors_t( 'forms_subscribe' ),
	'notice'  => keisho_advisors_t( 'forms_mail_notice' ),
	'subject' => keisho_advisors_t( 'forms_mail_subject' ),
) ); ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kd-in kd-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group kd-in kd-foot__grid"><!-- wp:group {"className":"kd-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group kd-foot__col"><!-- wp:html -->
<p class="kd-foot__brand"><svg class="kd-mark" width="22" height="22" viewBox="0 0 22 22" aria-hidden="true" focusable="false"><rect x="1" y="1" width="13" height="13" fill="none" stroke="#FFFFFF" stroke-width="2"/><rect x="8" y="8" width="13" height="13" fill="#FFFFFF"/></svg><span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></p>
<!-- /wp:html -->
<!-- wp:paragraph -->
<p>4 Archive Lane<br>Westerholm</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kd-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group kd-foot__col"><!-- wp:paragraph {"className":"kd-foot__h"} -->
<p class="kd-foot__h">Hours</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Office Mon–Fri 08:30–17:30 (CET)<br>Briefings Tue–Thu<br>Replies within 3 working days</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kd-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group kd-foot__col"><!-- wp:paragraph {"className":"kd-foot__h"} -->
<p class="kd-foot__h">Pages</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kd-foot__links"} -->
<p class="kd-foot__links"><a href="/about/">About</a><br><a href="/approach/">Approach</a><br><a href="/advisers/">Advisers</a><br><a href="/cases/">Cases</a><br><a href="/fees/">Fees</a><br><a href="/notes/">Notes</a><br><a href="/handover-letter/">The Handover Letter</a><br><a href="/briefing/">Briefing</a><br><a href="/contact/">Contact</a><br><a href="/privacy/">Privacy</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kd-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group kd-foot__col"><!-- wp:paragraph {"className":"kd-foot__h"} -->
<p class="kd-foot__h">Write or call</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Briefings<br><a href="mailto:briefings@keisho-advisors.example">briefings@keisho-advisors.example</a><br>Office<br><a href="mailto:hello@keisho-advisors.example">hello@keisho-advisors.example</a><br><a href="tel:+004055502186">+00 40 5550 2186</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kd-in kd-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group kd-in kd-foot__base"><!-- wp:paragraph {"className":"kd-foot__copy"} -->
<p class="kd-foot__copy">© Keisho Advisors · Westerholm</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
