<?php
/**
 * Title: Footer: studio details and letter
 * Slug: tenji-studio/footer-main
 * Categories: tenji-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Night footer in four columns: the studio and its address, hours and site walks, the page links, and the studio letter with the email field and submit.
 */
?>
<!-- wp:group {"align":"full","className":"tj-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tj-footer"><!-- wp:group {"className":"tj-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-footer__grid"><!-- wp:group {"className":"tj-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group tj-footer__col"><!-- wp:paragraph {"className":"tj-footer__brand"} -->
<p class="tj-footer__brand">Tenji Studio</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-footer__text"} -->
<p class="tj-footer__text">An exhibition design studio for museums, archives and touring shows. Seven people, 46 exhibitions opened since 2014.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group tj-footer__col"><!-- wp:paragraph {"className":"tj-micro"} -->
<p class="tj-micro">Visit and hours</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-footer__text"} -->
<p class="tj-footer__text">Unit 4, 18 Quay Row, Northport<br>Tuesday-Saturday 10:00-18:00<br>Site walks Tuesday and Thursday</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-footer__text"} -->
<p class="tj-footer__text"><a href="mailto:brief@tenji.example">brief@tenji.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group tj-footer__col"><!-- wp:paragraph {"className":"tj-micro"} -->
<p class="tj-micro">On this site</p>
<!-- /wp:paragraph --><!-- wp:list {"className":"tj-footer__links"} -->
<ul class="wp-block-list tj-footer__links"><!-- wp:list-item -->
<li><a href="/about/">About the studio</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/process/">Process</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/projects/">Projects</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/services/">Services</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/fees/">Fees</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/book-a-site-walk/">Book a site walk</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/journal/">Journal</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/newsletter/">Studio letter</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="/contact/">Contact</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-footer__col tj-footer__news","layout":{"type":"default"}} -->
<div class="wp-block-group tj-footer__col tj-footer__news"><!-- wp:paragraph {"className":"tj-micro"} -->
<p class="tj-micro">Studio letter</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-footer__text"} -->
<p class="tj-footer__text">One note a month on process, materials and the rooms in weeks 1 to 16.</p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'letter@tenji.example',
	'label'   => tenji_studio_t( 'forms_email' ),
	'submit'  => tenji_studio_t( 'forms_subscribe' ),
	'notice'  => tenji_studio_t( 'forms_mail_notice' ),
	'subject' => tenji_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-footer__base","layout":{"type":"default"}} -->
<div class="wp-block-group tj-footer__base"><!-- wp:paragraph {"className":"tj-footer__copy"} -->
<p class="tj-footer__copy">© 2026 Tenji Studio, Northport. Prices in euros.</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-totop"} -->
<p class="tj-totop"><a href="#top" aria-label="Back to top">Back to top</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
