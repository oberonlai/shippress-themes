<?php
/**
 * Title: Home: from the pontoon
 * Slug: ukifune-hotel/pontoon
 * Categories: ukifune-hotel
 * Viewport Width: 1440
 * Description: Three journal entries as one-line news rows under a heavy rule: italic date, category chip, title and a chevron.
 */
?>
<!-- wp:group {"anchor":"pontoon","tagName":"section","align":"full","className":"uk-block uk-block--tail","layout":{"type":"default"}} -->
<section id="pontoon" class="wp-block-group alignfull uk-block uk-block--tail"><!-- wp:group {"className":"uk-box uk-box--960","layout":{"type":"default"}} -->
<div class="wp-block-group uk-box uk-box--960"><!-- wp:group {"className":"uk-cover sp-reveal sp-reveal--up sp-reveal--wipe","layout":{"type":"default"}} -->
<div class="wp-block-group uk-cover sp-reveal sp-reveal--up sp-reveal--wipe"><!-- wp:heading {"level":2,"className":"uk-h2"} -->
<h2 class="wp-block-heading uk-h2"><?php echo esc_html( ukifune_hotel_t( 'pont_h' ) ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"uk-newslist sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group uk-newslist sp-stagger"><!-- wp:group {"className":"uk-newsrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group uk-newsrow sp-reveal sp-reveal--up"><!-- wp:html -->
<a class="uk-news" href="<?php echo esc_url( home_url( '/forty-centimetres-overnight/' ) ); ?>"><em class="uk-news__d"><?php echo esc_html( ukifune_hotel_t( 'news1_d' ) ); ?></em><span class="uk-chip"><?php echo esc_html( ukifune_hotel_t( 'news1_c' ) ); ?></span><span class="uk-news__t"><?php echo esc_html( ukifune_hotel_t( 'news1_t' ) ); ?></span><?php echo ukifune_hotel_icon( 'chev', 'uk-chev' ); ?></a>
<!-- /wp:html -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"uk-newsrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group uk-newsrow sp-reveal sp-reveal--up"><!-- wp:html -->
<a class="uk-news" href="<?php echo esc_url( home_url( '/supper-for-twelve-in-the-heron-saloon/' ) ); ?>"><em class="uk-news__d"><?php echo esc_html( ukifune_hotel_t( 'news2_d' ) ); ?></em><span class="uk-chip"><?php echo esc_html( ukifune_hotel_t( 'news2_c' ) ); ?></span><span class="uk-news__t"><?php echo esc_html( ukifune_hotel_t( 'news2_t' ) ); ?></span><?php echo ukifune_hotel_icon( 'chev', 'uk-chev' ); ?></a>
<!-- /wp:html -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"uk-newsrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group uk-newsrow sp-reveal sp-reveal--up"><!-- wp:html -->
<a class="uk-news" href="<?php echo esc_url( home_url( '/winter-on-the-pontoon/' ) ); ?>"><em class="uk-news__d"><?php echo esc_html( ukifune_hotel_t( 'news3_d' ) ); ?></em><span class="uk-chip"><?php echo esc_html( ukifune_hotel_t( 'news3_c' ) ); ?></span><span class="uk-news__t"><?php echo esc_html( ukifune_hotel_t( 'news3_t' ) ); ?></span><?php echo ukifune_hotel_icon( 'chev', 'uk-chev' ); ?></a>
<!-- /wp:html -->

</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"uk-more uk-more--l"} -->
<p class="uk-more uk-more--l"><a href="<?php echo esc_url( home_url( '/journal/' ) ); ?>"><?php echo esc_html( ukifune_hotel_t( 'pont_link' ) ); ?></a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
