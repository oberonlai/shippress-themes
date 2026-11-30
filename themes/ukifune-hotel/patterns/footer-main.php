<?php
/**
 * Title: Footer: links, page top, address
 * Slug: ukifune-hotel/footer-main
 * Categories: ukifune-hotel
 * Viewport Width: 1440
 * Description: White footer under a 3 px ink rule: five small links, a page-top link, the address line and the copyright.
 */
?>
<!-- wp:group {"className":"uk-foot","layout":{"type":"default"}} -->
<div class="wp-block-group uk-foot"><!-- wp:group {"className":"uk-foot__in","layout":{"type":"default"}} -->
<div class="wp-block-group uk-foot__in"><!-- wp:group {"className":"uk-foot__row","layout":{"type":"default"}} -->
<div class="wp-block-group uk-foot__row"><!-- wp:html -->
<ul class="uk-foot__links"><li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html( ukifune_hotel_t( 'f_contact' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>"><?php echo esc_html( ukifune_hotel_t( 'f_faq' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/the-crew/' ) ); ?>"><?php echo esc_html( ukifune_hotel_t( 'f_crew' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/newsletter/' ) ); ?>"><?php echo esc_html( ukifune_hotel_t( 'f_letter' ) ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>"><?php echo esc_html( ukifune_hotel_t( 'f_privacy' ) ); ?></a></li></ul>
<!-- /wp:html -->

<!-- wp:html -->
<a class="uk-foot__top" href="#top"><span><?php echo esc_html( ukifune_hotel_t( 'f_top' ) ); ?></span><?php echo ukifune_hotel_icon( 'caret', 'uk-caret' ); ?></a>
<!-- /wp:html -->

</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"uk-foot__addr"} -->
<p class="uk-foot__addr"><?php echo esc_html( ukifune_hotel_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"uk-foot__copy"} -->
<p class="uk-foot__copy"><?php echo esc_html( ukifune_hotel_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
