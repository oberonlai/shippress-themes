<?php
/**
 * Title: Footer: studio, links and waitlist
 * Slug: kikitori-cohort/footer-main
 * Categories: kikitori-cohort
 * Keywords: footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: Off-white footer with a hairline top: wordmark and line, studio address and hours, six links and the waitlist form slot.
 */
?>
<!-- wp:group {"className":"kc-footer","layout":{"type":"default"}} -->
<div class="wp-block-group kc-footer"><!-- wp:group {"className":"kc-wide kc-footer__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide kc-footer__in"><!-- wp:group {"className":"kc-footer__c kc-footer__c--brand","layout":{"type":"default"}} -->
<div class="wp-block-group kc-footer__c kc-footer__c--brand"><!-- wp:paragraph {"className":"kc-footer__wm"} -->
<p class="kc-footer__wm"><?php echo esc_html( kikitori_cohort_t( 'wm' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-footer__tag"} -->
<p class="kc-footer__tag"><?php echo esc_html( kikitori_cohort_t( 'ft_tag' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-footer__c","layout":{"type":"default"}} -->
<div class="wp-block-group kc-footer__c"><!-- wp:paragraph {"className":"kc-footer__h"} -->
<p class="kc-footer__h"><?php echo esc_html( kikitori_cohort_t( 'ft_h_visit' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-footer__p"} -->
<p class="kc-footer__p"><?php echo esc_html( kikitori_cohort_t( 'ft_addr' ) ); ?><br><?php echo esc_html( kikitori_cohort_t( 'ft_hours' ) ); ?><br><a href="mailto:hello@kikitori-cohort.example">hello@kikitori-cohort.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-footer__c","layout":{"type":"default"}} -->
<div class="wp-block-group kc-footer__c"><!-- wp:paragraph {"className":"kc-footer__h"} -->
<p class="kc-footer__h"><?php echo esc_html( kikitori_cohort_t( 'ft_h_go' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="kc-footer__links"><li><a href="<?php echo kikitori_cohort_url( '/syllabus/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'ft_l1' ) ); ?></a></li><li><a href="<?php echo kikitori_cohort_url( '/dates/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'ft_l2' ) ); ?></a></li><li><a href="<?php echo kikitori_cohort_url( '/fees/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'ft_l3' ) ); ?></a></li><li><a href="<?php echo kikitori_cohort_url( '/admissions/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'ft_l4' ) ); ?></a></li><li><a href="<?php echo kikitori_cohort_url( '/newsletter/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'ft_l5' ) ); ?></a></li><li><a href="<?php echo kikitori_cohort_url( '/news/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'ft_l6' ) ); ?></a></li><li><a href="<?php echo kikitori_cohort_url( '/about/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'ft_l7' ) ); ?></a></li><li><a href="<?php echo kikitori_cohort_url( '/contact/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'ft_l8' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-footer__c kc-footer__c--form","layout":{"type":"default"}} -->
<div class="wp-block-group kc-footer__c kc-footer__c--form"><!-- wp:paragraph {"className":"kc-footer__h"} -->
<p class="kc-footer__h"><?php echo esc_html( kikitori_cohort_t( 'ft_h_wait' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-footer__wait"} -->
<p class="kc-footer__wait"><?php echo esc_html( kikitori_cohort_t( 'ft_wait_p' ) ); ?> <a href="<?php echo kikitori_cohort_url( '/newsletter/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'ft_wait_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"kc-wide kc-footer__copy"} -->
<p class="kc-wide kc-footer__copy"><?php echo esc_html( kikitori_cohort_t( 'ft_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<p class="kc-wide kc-footer__legal"><a href="<?php echo kikitori_cohort_url( '/privacy/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'ft_l9' ) ); ?></a> · <a href="<?php echo kikitori_cohort_url( '/terms/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'ft_l10' ) ); ?></a></p>
<!-- /wp:html --></div>
<!-- /wp:group -->
