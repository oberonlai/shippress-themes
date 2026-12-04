<?php
/**
 * Title: Footer: office details, link columns and Launch Notes signup
 * Slug: kikaku-office/footer-main
 * Categories: kikaku-office
 * Keywords: consulting, startup
 * Viewport Width: 1440
 * Inserter: no
 * Description: Ink footer with the wordmark, address, hours, two link columns and the Launch Notes newsletter slot.
 */
?>
<!-- wp:group {"className":"kk-f","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-f">
<!-- wp:group {"className":"kk-f__top","layout":{"type":"default"}} -->
<div class="wp-block-group kk-f__top"><!-- wp:group {"className":"kk-f__id","layout":{"type":"default"}} -->
<div class="wp-block-group kk-f__id"><!-- wp:html -->
<a class="kk-brand kk-brand--f" href="<?php echo kikaku_office_url( '/' ); ?>" aria-label="<?php echo kikaku_office_a( 'home_label' ); ?>"><svg class="kk-mark" viewBox="0 0 28 28" width="28" height="28" aria-hidden="true" focusable="false"><rect width="28" height="28" fill="#06C755"/><path d="M7 21V7h3v5.5L15.5 7h3.8l-6 6.2L19.6 21h-3.8l-4.4-5.8L10 16.6V21z" fill="#1E1E1E"/></svg><span class="kk-brand__t"><?php echo esc_html( kikaku_office_t( 'wm' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kk-f__p"} -->
<p class="kk-f__p"><?php echo esc_html( kikaku_office_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-f__p"} -->
<p class="kk-f__p"><?php echo esc_html( kikaku_office_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-f__p"} -->
<p class="kk-f__p"><?php echo esc_html( kikaku_office_t( 'f_sessions' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-f__p"} -->
<p class="kk-f__p"><a href="tel:+000030552 10718"><?php echo esc_html( kikaku_office_t( 'f_phone' ) ); ?></a> · <a href="mailto:hello@kikaku-office.example"><?php echo esc_html( kikaku_office_t( 'f_email' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-f__col","layout":{"type":"default"}} -->
<div class="wp-block-group kk-f__col"><!-- wp:paragraph {"className":"kk-f__h"} -->
<p class="kk-f__h"><?php echo esc_html( kikaku_office_t( 'f_h1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="kk-f__list"><li><a href="<?php echo kikaku_office_url( '/about/' ); ?>"><?php echo esc_html( kikaku_office_t( 'f_adviser' ) ); ?></a></li><li><a href="<?php echo kikaku_office_url( '/ninety-days/' ); ?>"><?php echo esc_html( kikaku_office_t( 'f_ninety' ) ); ?></a></li><li><a href="<?php echo kikaku_office_url( '/working-session/' ); ?>"><?php echo esc_html( kikaku_office_t( 'f_session' ) ); ?></a></li><li><a href="<?php echo kikaku_office_url( '/cases/' ); ?>"><?php echo esc_html( kikaku_office_t( 'f_cases' ) ); ?></a></li><li><a href="<?php echo kikaku_office_url( '/fees/' ); ?>"><?php echo esc_html( kikaku_office_t( 'f_fees' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-f__col","layout":{"type":"default"}} -->
<div class="wp-block-group kk-f__col"><!-- wp:paragraph {"className":"kk-f__h"} -->
<p class="kk-f__h"><?php echo esc_html( kikaku_office_t( 'f_h2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="kk-f__list"><li><a href="<?php echo kikaku_office_url( '/team/' ); ?>"><?php echo esc_html( kikaku_office_t( 'f_team' ) ); ?></a></li><li><a href="<?php echo kikaku_office_url( '/faq/' ); ?>"><?php echo esc_html( kikaku_office_t( 'f_faq' ) ); ?></a></li><li><a href="<?php echo kikaku_office_url( '/journal/' ); ?>"><?php echo esc_html( kikaku_office_t( 'f_journal' ) ); ?></a></li><li><a href="<?php echo kikaku_office_url( '/newsletter/' ); ?>"><?php echo esc_html( kikaku_office_t( 'f_newsletter' ) ); ?></a></li><li><a href="<?php echo kikaku_office_url( '/contact/' ); ?>"><?php echo esc_html( kikaku_office_t( 'f_contact' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-f__letter","layout":{"type":"default"}} -->
<div class="wp-block-group kk-f__letter"><!-- wp:paragraph {"className":"kk-f__h"} -->
<p class="kk-f__h"><?php echo esc_html( kikaku_office_t( 'newsletter_title' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-f__p"} -->
<p class="kk-f__p"><?php echo esc_html( kikaku_office_t( 'newsletter_lead' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@kikaku-office.example',
	'label'   => kikaku_office_t( 'forms_email' ),
	'submit'  => kikaku_office_t( 'forms_subscribe' ),
	'notice'  => kikaku_office_t( 'forms_mail_notice' ),
	'subject' => kikaku_office_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-f__bar","layout":{"type":"default"}} -->
<div class="wp-block-group kk-f__bar"><!-- wp:paragraph {"className":"kk-f__c"} -->
<p class="kk-f__c"><?php echo esc_html( kikaku_office_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-f__c"} -->
<p class="kk-f__c"><?php echo esc_html( kikaku_office_t( 'f_fict' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
