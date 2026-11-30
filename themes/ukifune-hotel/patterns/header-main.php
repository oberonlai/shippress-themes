<?php
/**
 * Title: Header: centred masthead and strip
 * Slug: ukifune-hotel/header-main
 * Categories: ukifune-hotel
 * Viewport Width: 1440
 * Description: Centred wordmark over a 3 px ink rule, one spaced-caps menu, a 1 px rule and a one-line news strip with a vertical double chevron.
 */
?>
<!-- wp:group {"className":"uk-mast","layout":{"type":"default"}} -->
<div class="wp-block-group uk-mast"><!-- wp:group {"className":"uk-mast__top","layout":{"type":"default"}} -->
<div class="wp-block-group uk-mast__top"><!-- wp:html -->
<p class="uk-mast__langs"><span class="uk-l uk-l--en">EN</span> <i>&middot;</i> <span class="uk-l uk-l--zh">ZH</span> <i>&middot;</i> <span class="uk-l uk-l--ja">JA</span> <i>&middot;</i> <span class="uk-l uk-l--fr">FR</span> <i>&middot;</i> <span class="uk-l uk-l--de">DE</span></p>
<!-- /wp:html -->

<!-- wp:html -->
<a class="uk-wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="uk-wordmark__mark"><?php echo ukifune_hotel_icon( 'hull', 'uk-hull' ); ?></span><span class="uk-wordmark__name"><?php echo esc_html( ukifune_hotel_t( 'wordmark' ) ); ?></span><span class="uk-wordmark__sub"><?php echo esc_html( ukifune_hotel_t( 'wordmark_sub' ) ); ?></span></a>
<!-- /wp:html -->

<!-- wp:html -->
<a class="uk-book" href="<?php echo esc_url( home_url( '/book/' ) ); ?>"><b><?php echo esc_html( ukifune_hotel_t( 'book_b' ) ); ?></b> <span><?php echo esc_html( ukifune_hotel_t( 'book_t' ) ); ?></span> &rarr;</a>
<!-- /wp:html -->

</div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"mobile","hasIcon":false,"className":"uk-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"space-between"}} /-->

<!-- wp:html -->
<div class="uk-strip"><div class="uk-strip__items"><p class="uk-strip__item"><em class="uk-strip__lab"><?php echo esc_html( ukifune_hotel_t( 'strip1_l' ) ); ?></em><span class="uk-chip"><?php echo esc_html( ukifune_hotel_t( 'strip1_c' ) ); ?></span><span class="uk-strip__txt"><?php echo esc_html( ukifune_hotel_t( 'strip1_t' ) ); ?></span></p><p class="uk-strip__item"><em class="uk-strip__lab"><?php echo esc_html( ukifune_hotel_t( 'strip2_l' ) ); ?></em><span class="uk-chip"><?php echo esc_html( ukifune_hotel_t( 'strip2_c' ) ); ?></span><span class="uk-strip__txt"><?php echo esc_html( ukifune_hotel_t( 'strip2_t' ) ); ?></span></p><p class="uk-strip__item"><em class="uk-strip__lab"><?php echo esc_html( ukifune_hotel_t( 'strip3_l' ) ); ?></em><span class="uk-chip"><?php echo esc_html( ukifune_hotel_t( 'strip3_c' ) ); ?></span><span class="uk-strip__txt"><?php echo esc_html( ukifune_hotel_t( 'strip3_t' ) ); ?></span></p></div><?php echo ukifune_hotel_icon( 'pager', 'uk-pager' ); ?></div>
<!-- /wp:html -->

</div>
<!-- /wp:group -->
