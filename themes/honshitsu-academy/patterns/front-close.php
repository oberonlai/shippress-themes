<?php
/**
 * Title: Front: scarlet close with the waitlist form
 * Slug: honshitsu-academy/front-close
 * Categories: honshitsu-academy
 * Keywords: front
 * Viewport Width: 1440
 * Inserter: no
 * Description: Scarlet closing band: white headline, the preview button, a white card holding the newsletter form slot (real email field and submit) and a 3:2 photograph of a small group on the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ha-sec ha-sec--cls","anchor":"preview","layout":{"type":"default"}} -->
<section id="preview" class="wp-block-group alignfull ha-sec ha-sec--cls"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:group {"className":"ha-cls","layout":{"type":"default"}} -->
<div class="wp-block-group ha-cls"><!-- wp:group {"className":"ha-cls__l","layout":{"type":"default"}} -->
<div class="wp-block-group ha-cls__l"><!-- wp:heading {"level":2,"className":"ha-h2 ha-h2--w"} -->
<h2 class="wp-block-heading ha-h2 ha-h2--w"><?php echo esc_html( honshitsu_academy_t( 'cls_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-cls__p"} -->
<p class="ha-cls__p"><?php echo esc_html( honshitsu_academy_t( 'cls_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ha-btns ha-btn--white-wrap"} -->
<div class="wp-block-buttons ha-btns ha-btn--white-wrap"><!-- wp:button {"className":"ha-btn ha-btn--white"} -->
<div class="wp-block-button ha-btn ha-btn--white"><a class="wp-block-button__link wp-element-button" href="<?php echo honshitsu_academy_url( '/#curriculum' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'cta' ) ); ?> <svg class="ha-chev" viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 4l6 6-6 6"/></svg></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:group {"className":"ha-cls__card","layout":{"type":"default"}} -->
<div class="wp-block-group ha-cls__card"><!-- wp:heading {"level":3,"className":"ha-cls__ch"} -->
<h3 class="wp-block-heading ha-cls__ch"><?php echo esc_html( honshitsu_academy_t( 'cls_card_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-cls__cp"} -->
<p class="ha-cls__cp"><?php echo esc_html( honshitsu_academy_t( 'cls_card_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => honshitsu_academy_t( 'email_hello' ),
	'label'   => honshitsu_academy_t( 'forms_email' ),
	'submit'  => honshitsu_academy_t( 'forms_subscribe' ),
	'notice'  => honshitsu_academy_t( 'forms_mail_notice' ),
	'subject' => honshitsu_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ha-cls__r","layout":{"type":"default"}} -->
<div class="wp-block-group ha-cls__r"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ha-cls__fig"} -->
<figure class="wp-block-image size-full ha-cls__fig"><img src="<?php echo honshitsu_academy_img( 'cohort-room.webp' ); ?>" alt="<?php echo honshitsu_academy_a( 'alt_p10' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<div class="ha-deco ha-deco--cls" aria-hidden="true"><svg class="ha-dot" viewBox="0 0 12 12" width="12" height="12" aria-hidden="true" focusable="false"><circle cx="6" cy="6" r="6" fill="#FF0033"/></svg><svg class="ha-ring" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="11" fill="none" stroke="#FFC23D" stroke-width="2"/></svg></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="ha-deco ha-deco--cls2" aria-hidden="true"><svg class="ha-ring ha-ring--cls" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="11" fill="none" stroke="#FFFFFF" stroke-width="2"/></svg></div>
<!-- /wp:html --></section>
<!-- /wp:group -->
