<?php
/**
 * Title: Footer: address, hours, contact, pipe links
 * Slug: kumori-layover/footer-main
 * Categories: kumori-layover
 * Viewport Width: 1440
 * Description: Dark footer with a navy rule on top: wordmark and address, hours, contact, a pipe-separated link row (not a second menu) and the page-top link.
 */
?>
<!-- wp:group {"className":"kl-foot kl-dark","layout":{"type":"default"}} -->
<div class="wp-block-group kl-foot kl-dark"><!-- wp:group {"className":"kl-foot__in","layout":{"type":"default"}} -->
<div class="wp-block-group kl-foot__in"><!-- wp:group {"className":"kl-foot__cols","layout":{"type":"default"}} -->
<div class="wp-block-group kl-foot__cols"><!-- wp:group {"className":"kl-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group kl-foot__c"><!-- wp:html -->
<a class="kl-logo kl-logo--foot" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="kl-logo__a"><?php echo esc_html( kumori_layover_t( 'logo_a' ) ); ?></span><span class="kl-logo__b"><?php echo esc_html( kumori_layover_t( 'logo_b' ) ); ?></span></a>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"kl-foot__p"} -->
<p class="kl-foot__p"><?php echo esc_html( kumori_layover_t( 'foot_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group kl-foot__c"><!-- wp:paragraph {"className":"kl-label"} -->
<p class="kl-label"><?php echo esc_html( kumori_layover_t( 'foot_hours_h' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-foot__p"} -->
<p class="kl-foot__p"><?php echo wp_kses_post( kumori_layover_t( 'foot_hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-foot__c","layout":{"type":"default"}} -->
<div class="wp-block-group kl-foot__c"><!-- wp:paragraph {"className":"kl-label"} -->
<p class="kl-label"><?php echo esc_html( kumori_layover_t( 'foot_contact_h' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-foot__p"} -->
<p class="kl-foot__p"><?php echo wp_kses_post( kumori_layover_t( 'foot_contact' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<ul class="kl-foot__pipes"><li><a href="<?php echo esc_url( home_url( '/crews/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'm_crews' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/rooms/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'm_rooms' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/book-a-block/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'm_book' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/crew-rates/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'm_rates' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/facilities/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'm_fac' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/getting-here/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'm_get' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/night-desk/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'm_desk' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'm_faq' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/newsletter/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'm_notes' ) ); ?></a></li></ul>
<!-- /wp:html -->

<!-- wp:html -->
<p class="kl-foot__bottom"><span><?php echo esc_html( kumori_layover_t( 'foot_note' ) ); ?></span><a class="kl-top" href="#top"><?php echo esc_html( kumori_layover_t( 'foot_top' ) ); ?></a></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
