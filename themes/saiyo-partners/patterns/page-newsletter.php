<?php
/**
 * Title: Page: newsletter
 * Slug: saiyo-partners/page-newsletter
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Newsletter page: standalone subscribe form and what the letter is.
 */
?>
<!-- wp:group {"className":"sy-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-phead"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:paragraph {"className":"sy-label"} -->
<p class="sy-label"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sy-h1 sy-h1--page"} -->
<h1 class="wp-block-heading sy-h1 sy-h1--page"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_t' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-lead"} -->
<p class="sy-lead"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-nbar","layout":{"type":"default"}} -->
<div class="wp-block-group sy-nbar"><!-- wp:paragraph {"className":"sy-chip sy-chip--line"} -->
<p class="sy-chip sy-chip--line"><?php echo esc_html( saiyo_partners_t( 'nx_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-nbar__t"} -->
<p class="sy-nbar__t"><a href="/contact/"><?php echo esc_html( saiyo_partners_t( 'nx_newsletter' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-bar__go"} -->
<p class="sy-bar__go"><a class="sy-disc" href="/contact/" aria-label="<?php echo saiyo_partners_a( 'nx_go' ); ?>">→</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-nlf","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-nlf"><!-- wp:group {"className":"sy-in sy-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-in--760"><!-- wp:group {"className":"sy-nlf__box","layout":{"type":"default"}} -->
<div class="wp-block-group sy-nlf__box"><!-- wp:paragraph {"className":"sy-label"} -->
<p class="sy-label"><?php echo esc_html( saiyo_partners_t( 'nl_form_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sy-slot","layout":{"type":"default"}} -->
<div class="wp-block-group sy-slot"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'brief@saiyo-partners.example',
	'label'   => saiyo_partners_t( 'forms_email' ),
	'submit'  => saiyo_partners_t( 'forms_subscribe' ),
	'notice'  => saiyo_partners_t( 'forms_mail_notice' ),
	'subject' => saiyo_partners_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-csw","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-csw"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:group {"className":"sy-cs__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__in"><!-- wp:group {"className":"sy-cs__l","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__l"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_s0_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_s0_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_s0_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__in"><!-- wp:group {"className":"sy-cs__l","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__l"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_s1_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_s1_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__in"><!-- wp:group {"className":"sy-cs__l","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__l"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_s2_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_newsletter_s2_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
