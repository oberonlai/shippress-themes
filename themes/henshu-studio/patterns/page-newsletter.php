<?php
/**
 * Title: Page: newsletter
 * Slug: henshu-studio/page-newsletter
 * Categories: henshu-studio
 * Viewport Width: 1440
 * Description: Newsletter page with the subscribe form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-pagehead ","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-pagehead "><!-- wp:group {"className":"hs-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pagehead__in"><!-- wp:paragraph {"className":"hs-eyebrow hs-eyebrow--light"} -->
<p class="hs-eyebrow hs-eyebrow--light">Newsletter</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"hs-pagehead__h1"} -->
<h1 class="wp-block-heading hs-pagehead__h1">The Flat-plan.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-lede"} -->
<p class="hs-lede">A monthly letter on making magazines, on the first Tuesday of each month at 08:00.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"hs-page","layout":{"type":"default"}} -->
<section class="wp-block-group hs-page"><!-- wp:paragraph {"className":"hs-body"} -->
<p class="hs-body">Each letter holds one spread, how it was made and what we learned at the press. A sample outline: the spread, the brief behind it, the stock, the correction we made at the press check. We do not share addresses and we write once a month.</p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'commissions@henshu-studio.example',
	'label'   => henshu_studio_t( 'forms_email' ),
	'submit'  => henshu_studio_t( 'forms_subscribe' ),
	'notice'  => henshu_studio_t( 'forms_mail_notice' ),
	'subject' => henshu_studio_t( 'forms_mail_subject' ),
) ); ?>
</section>
<!-- /wp:group -->
