<?php
/**
 * Title: Home: letter band
 * Slug: henshu-studio/front-letter
 * Categories: henshu-studio
 * Viewport Width: 1440
 * Description: Inset dark band with the monthly letter line and the newsletter form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-letter-wrap","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-letter-wrap"><!-- wp:group {"className":"hs-letter","layout":{"type":"default"}} -->
<div class="wp-block-group hs-letter"><!-- wp:heading {"level":2,"className":"hs-letter__t"} -->
<h2 class="wp-block-heading hs-letter__t">Subscribe to The Flat-plan, our monthly letter on making magazines</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-letter__s"} -->
<p class="hs-letter__s">First Tuesday of each month: one spread, how it was made, what we learned at the press. The letter goes out at 08:00.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"hs-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group hs-letter__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'commissions@henshu-studio.example',
	'label'   => henshu_studio_t( 'forms_email' ),
	'submit'  => henshu_studio_t( 'forms_subscribe' ),
	'notice'  => henshu_studio_t( 'forms_mail_notice' ),
	'subject' => henshu_studio_t( 'forms_mail_subject' ),
) ); ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
