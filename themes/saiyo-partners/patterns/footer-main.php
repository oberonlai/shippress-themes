<?php
/**
 * Title: Footer: charcoal, four columns and a newsletter slot
 * Slug: saiyo-partners/footer-main
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Charcoal footer with wordmark, two link columns, address and hours, and the newsletter slot.
 */
?>
<!-- wp:group {"className":"sy-foot","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sy-foot"><!-- wp:group {"className":"sy-in sy-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-foot__grid"><!-- wp:group {"className":"sy-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group sy-foot__col"><!-- wp:paragraph {"className":"sy-foot__mark"} -->
<p class="sy-foot__mark"><?php echo esc_html( saiyo_partners_t( 'wm' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-foot__t"} -->
<p class="sy-foot__t"><?php echo esc_html( saiyo_partners_t( 'foot_blurb' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group sy-foot__col"><!-- wp:paragraph {"className":"sy-foot__h"} -->
<p class="sy-foot__h"><?php echo esc_html( saiyo_partners_t( 'foot_h1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-foot__links"} -->
<p class="sy-foot__links"><a href="/cases/"><?php echo esc_html( saiyo_partners_t( 'nav_cases' ) ); ?></a><br><a href="/services/"><?php echo esc_html( saiyo_partners_t( 'nav_services' ) ); ?></a><br><a href="/hiring-breakfasts/"><?php echo esc_html( saiyo_partners_t( 'nav_breakfasts' ) ); ?></a><br><a href="/process/"><?php echo esc_html( saiyo_partners_t( 'nav_process' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group sy-foot__col"><!-- wp:paragraph {"className":"sy-foot__h"} -->
<p class="sy-foot__h"><?php echo esc_html( saiyo_partners_t( 'foot_h2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-foot__links"} -->
<p class="sy-foot__links"><a href="/fees/"><?php echo esc_html( saiyo_partners_t( 'nav_fees' ) ); ?></a><br><a href="/about/"><?php echo esc_html( saiyo_partners_t( 'nav_about' ) ); ?></a><br><a href="/journal/"><?php echo esc_html( saiyo_partners_t( 'nav_journal' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( saiyo_partners_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group sy-foot__col"><!-- wp:paragraph {"className":"sy-foot__h"} -->
<p class="sy-foot__h"><?php echo esc_html( saiyo_partners_t( 'foot_h3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-foot__t"} -->
<p class="sy-foot__t"><?php echo esc_html( saiyo_partners_t( 'foot_addr' ) ); ?><br><?php echo esc_html( saiyo_partners_t( 'foot_hours' ) ); ?><br><?php echo esc_html( saiyo_partners_t( 'foot_calls' ) ); ?><br><a href="mailto:brief@saiyo-partners.example">brief@saiyo-partners.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-in sy-foot__news","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-foot__news"><!-- wp:paragraph {"className":"sy-foot__h"} -->
<p class="sy-foot__h"><?php echo esc_html( saiyo_partners_t( 'foot_h4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sy-slot sy-slot--dark","layout":{"type":"default"}} -->
<div class="wp-block-group sy-slot sy-slot--dark"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'brief@saiyo-partners.example',
	'label'   => saiyo_partners_t( 'forms_email' ),
	'submit'  => saiyo_partners_t( 'forms_subscribe' ),
	'notice'  => saiyo_partners_t( 'forms_mail_notice' ),
	'subject' => saiyo_partners_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-in sy-foot__legal","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-foot__legal"><!-- wp:paragraph {"className":"sy-foot__c"} -->
<p class="sy-foot__c"><?php echo esc_html( saiyo_partners_t( 'foot_copy' ) ); ?> <a href="/privacy/"><?php echo esc_html( saiyo_partners_t( 'nav_privacy' ) ); ?></a> · <a href="/terms/"><?php echo esc_html( saiyo_partners_t( 'nav_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
