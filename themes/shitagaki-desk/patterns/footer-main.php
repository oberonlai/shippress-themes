<?php
/**
 * Title: Footer: desk address, hours and subscribe line
 * Slug: shitagaki-desk/footer-main
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Hairline-topped footer in three columns on white: the desk, the address and hours, and the review-window subscribe line.
 */
?>
<!-- wp:group {"align":"full","className":"sd-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sd-foot"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:group {"className":"sd-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sd-foot__grid"><!-- wp:group {"className":"sd-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group sd-foot__c"><!-- wp:heading {"level":3,"className":"sd-foot__h"} -->
<h3 class="wp-block-heading sd-foot__h"><?php echo esc_html( shitagaki_desk_t( 'foot_brand_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-foot__p"} -->
<p class="sd-foot__p"><?php echo esc_html( shitagaki_desk_t( 'foot_brand_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group sd-foot__c"><!-- wp:heading {"level":3,"className":"sd-foot__h"} -->
<h3 class="wp-block-heading sd-foot__h"><?php echo esc_html( shitagaki_desk_t( 'foot_visit_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-foot__p"} -->
<p class="sd-foot__p"><?php echo esc_html( shitagaki_desk_t( 'foot_addr' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sd-foot__p"} -->
<p class="sd-foot__p"><?php echo esc_html( shitagaki_desk_t( 'foot_mail' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sd-foot__p"} -->
<p class="sd-foot__p"><?php echo esc_html( shitagaki_desk_t( 'foot_hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-foot__c sd-foot__sub","layout":{"type":"default"}} -->
<div class="wp-block-group sd-foot__c sd-foot__sub"><!-- wp:heading {"level":3,"className":"sd-foot__h"} -->
<h3 class="wp-block-heading sd-foot__h"><?php echo esc_html( shitagaki_desk_t( 'foot_sub_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-foot__p"} -->
<p class="sd-foot__p"><?php echo esc_html( shitagaki_desk_t( 'foot_sub_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@shitagaki-desk.example',
	'label'   => shitagaki_desk_t( 'forms_email' ),
	'submit'  => shitagaki_desk_t( 'forms_subscribe' ),
	'notice'  => shitagaki_desk_t( 'forms_mail_notice' ),
	'subject' => shitagaki_desk_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-foot__legal","layout":{"type":"default"}} -->
<div class="wp-block-group sd-foot__legal"><!-- wp:paragraph {"className":"sd-foot__links"} -->
<p class="sd-foot__links"><a href="/reviews/"><?php echo esc_html( shitagaki_desk_t( 'fl_reviews' ) ); ?></a> · <a href="/process/"><?php echo esc_html( shitagaki_desk_t( 'fl_process' ) ); ?></a> · <a href="/fees/"><?php echo esc_html( shitagaki_desk_t( 'fl_fees' ) ); ?></a> · <a href="/drafts/"><?php echo esc_html( shitagaki_desk_t( 'fl_drafts' ) ); ?></a> · <a href="/journal/"><?php echo esc_html( shitagaki_desk_t( 'fl_journal' ) ); ?></a> · <a href="/newsletter/"><?php echo esc_html( shitagaki_desk_t( 'fl_news' ) ); ?></a> · <a href="/privacy/"><?php echo esc_html( shitagaki_desk_t( 'fl_privacy' ) ); ?></a> · <a href="/terms/"><?php echo esc_html( shitagaki_desk_t( 'fl_terms' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sd-foot__fine"} -->
<p class="sd-foot__fine"><?php echo esc_html( shitagaki_desk_t( 'foot_legal' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
