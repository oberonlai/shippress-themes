<?php
/**
 * Title: Footer: practice details, link columns and the fixed note chip
 * Slug: nedan-partners/footer-main
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Inserter: no
 * Description: Deep slate footer with the wordmark, address, hours, phone and email, three link columns, the legal row and the fixed latest-note chip.
 */
?>
<!-- wp:group {"className":"np-f","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull np-f">
<!-- wp:group {"className":"np-f__top","layout":{"type":"default"}} -->
<div class="wp-block-group np-f__top"><!-- wp:group {"className":"np-f__id","layout":{"type":"default"}} -->
<div class="wp-block-group np-f__id"><!-- wp:html -->
<a class="np-brand np-brand--f" href="<?php echo nedan_partners_url( '/' ); ?>" aria-label="<?php echo nedan_partners_a( 'home_label' ); ?>"><span class="np-brand__t"><?php echo esc_html( nedan_partners_t( 'wm' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"np-f__p"} -->
<p class="np-f__p"><?php echo esc_html( nedan_partners_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-f__p"} -->
<p class="np-f__p"><?php echo esc_html( nedan_partners_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-f__p"} -->
<p class="np-f__p"><a href="tel:+00412280 6614"><?php echo esc_html( nedan_partners_t( 'f_phone' ) ); ?></a> · <a href="mailto:hello@nedanpartners.example"><?php echo esc_html( nedan_partners_t( 'f_email' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-f__col","layout":{"type":"default"}} -->
<div class="wp-block-group np-f__col"><!-- wp:paragraph {"className":"np-f__h"} -->
<p class="np-f__h"><?php echo esc_html( nedan_partners_t( 'f_h1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="np-f__list"><li><a href="<?php echo nedan_partners_url( '/about/' ); ?>"><?php echo esc_html( nedan_partners_t( 'f_about' ) ); ?></a></li><li><a href="<?php echo nedan_partners_url( '/team/' ); ?>"><?php echo esc_html( nedan_partners_t( 'f_team' ) ); ?></a></li><li><a href="<?php echo nedan_partners_url( '/cases/' ); ?>"><?php echo esc_html( nedan_partners_t( 'f_cases' ) ); ?></a></li><li><a href="<?php echo nedan_partners_url( '/faq/' ); ?>"><?php echo esc_html( nedan_partners_t( 'f_faq' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-f__col","layout":{"type":"default"}} -->
<div class="wp-block-group np-f__col"><!-- wp:paragraph {"className":"np-f__h"} -->
<p class="np-f__h"><?php echo esc_html( nedan_partners_t( 'f_h2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="np-f__list"><li><a href="<?php echo nedan_partners_url( '/method/' ); ?>"><?php echo esc_html( nedan_partners_t( 'f_method' ) ); ?></a></li><li><a href="<?php echo nedan_partners_url( '/diagnostic/' ); ?>"><?php echo esc_html( nedan_partners_t( 'f_diag' ) ); ?></a></li><li><a href="<?php echo nedan_partners_url( '/fees/' ); ?>"><?php echo esc_html( nedan_partners_t( 'f_fees' ) ); ?></a></li><li><a href="<?php echo nedan_partners_url( '/contact/' ); ?>"><?php echo esc_html( nedan_partners_t( 'f_contact' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-f__col","layout":{"type":"default"}} -->
<div class="wp-block-group np-f__col"><!-- wp:paragraph {"className":"np-f__h"} -->
<p class="np-f__h"><?php echo esc_html( nedan_partners_t( 'f_h3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="np-f__list"><li><a href="<?php echo nedan_partners_url( '/notes/' ); ?>"><?php echo esc_html( nedan_partners_t( 'f_notes' ) ); ?></a></li><li><a href="<?php echo nedan_partners_url( '/newsletter/' ); ?>"><?php echo esc_html( nedan_partners_t( 'f_letter' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-f__bottom","layout":{"type":"default"}} -->
<div class="wp-block-group np-f__bottom"><!-- wp:paragraph {"className":"np-f__c"} -->
<p class="np-f__c"><?php echo esc_html( nedan_partners_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-f__c"} -->
<p class="np-f__c"><a href="<?php echo nedan_partners_url( '/privacy/' ); ?>"><?php echo esc_html( nedan_partners_t( 'f_privacy' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:query {"queryId":9,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"np-chipq"} -->
<div class="wp-block-query np-chipq"><!-- wp:post-template -->
<!-- wp:group {"className":"np-chip-card","layout":{"type":"default"}} -->
<div class="wp-block-group np-chip-card"><!-- wp:html -->
<span class="np-chip-card__thumb" aria-hidden="true"><svg viewBox="0 0 20 20" width="20" height="20" fill="none" stroke="#3A4654" stroke-width="1.4" stroke-linejoin="round"><path d="M2.5 2.5h7.5l7.5 7.5-7.5 7.5-7.5-7.5z"/><circle cx="6.2" cy="6.2" r="1.1"/></svg></span>
<!-- /wp:html -->
<!-- wp:group {"className":"np-chip-card__txt","layout":{"type":"default"}} -->
<div class="wp-block-group np-chip-card__txt"><!-- wp:post-date {"className":"np-chip-card__d","format":"M j, Y"} /-->
<!-- wp:post-title {"level":4,"isLink":true,"className":"np-chip-card__t"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
