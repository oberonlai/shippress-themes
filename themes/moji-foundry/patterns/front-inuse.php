<?php
/**
 * Title: Front: in-use strip
 * Slug: moji-foundry/front-inuse
 * Categories: moji-foundry
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Hairline opener and a horizontal scroll-snap strip of four 16:9 rounded photo slides with the next one peeking, a category pill, client name, one line and a button; four anchor dots.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--use","anchor":"in-use","layout":{"type":"default"}} -->
<section id="in-use" class="wp-block-group alignfull mj-sec mj-sec--use"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'op_inuse' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"><a href="<?php echo moji_foundry_url( '/in-use/' ); ?>"><?php echo esc_html( moji_foundry_t( 'op_inuse_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:html -->
<ul class="mj-strip"><li id="inuse-1" class="mj-slide"><img src="<?php echo moji_foundry_img( 'p07.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p07' ); ?>" width="1600" height="900"/><div class="mj-slide__in"><span class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'iu1_c' ) ); ?></span><h3 class="mj-slide__n"><?php echo esc_html( moji_foundry_t( 'iu1_n' ) ); ?></h3><p class="mj-slide__l"><?php echo esc_html( moji_foundry_t( 'iu1_l' ) ); ?></p><a class="mj-btn-w" href="<?php echo moji_foundry_url( '/in-use/#case-1' ); ?>"><?php echo esc_html( moji_foundry_t( 'iu_btn' ) ); ?></a></div></li><li id="inuse-2" class="mj-slide"><img src="<?php echo moji_foundry_img( 'p08.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p08' ); ?>" width="1600" height="900"/><div class="mj-slide__in"><span class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'iu2_c' ) ); ?></span><h3 class="mj-slide__n"><?php echo esc_html( moji_foundry_t( 'iu2_n' ) ); ?></h3><p class="mj-slide__l"><?php echo esc_html( moji_foundry_t( 'iu2_l' ) ); ?></p><a class="mj-btn-w" href="<?php echo moji_foundry_url( '/in-use/#case-2' ); ?>"><?php echo esc_html( moji_foundry_t( 'iu_btn' ) ); ?></a></div></li><li id="inuse-3" class="mj-slide"><img src="<?php echo moji_foundry_img( 'p09.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p09' ); ?>" width="1600" height="900"/><div class="mj-slide__in"><span class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'iu3_c' ) ); ?></span><h3 class="mj-slide__n"><?php echo esc_html( moji_foundry_t( 'iu3_n' ) ); ?></h3><p class="mj-slide__l"><?php echo esc_html( moji_foundry_t( 'iu3_l' ) ); ?></p><a class="mj-btn-w" href="<?php echo moji_foundry_url( '/in-use/#case-3' ); ?>"><?php echo esc_html( moji_foundry_t( 'iu_btn' ) ); ?></a></div></li><li id="inuse-4" class="mj-slide"><img src="<?php echo moji_foundry_img( 'p10.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p10' ); ?>" width="1600" height="900"/><div class="mj-slide__in"><span class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'iu4_c' ) ); ?></span><h3 class="mj-slide__n"><?php echo esc_html( moji_foundry_t( 'iu4_n' ) ); ?></h3><p class="mj-slide__l"><?php echo esc_html( moji_foundry_t( 'iu4_l' ) ); ?></p><a class="mj-btn-w" href="<?php echo moji_foundry_url( '/in-use/#case-4' ); ?>"><?php echo esc_html( moji_foundry_t( 'iu_btn' ) ); ?></a></div></li></ul>
<!-- /wp:html --><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:html -->
<p class="mj-dots"><a href="#inuse-1" aria-label="<?php echo esc_attr( moji_foundry_t( 'iu_dots' ) ); ?> 1"></a><a href="#inuse-2" aria-label="<?php echo esc_attr( moji_foundry_t( 'iu_dots' ) ); ?> 2"></a><a href="#inuse-3" aria-label="<?php echo esc_attr( moji_foundry_t( 'iu_dots' ) ); ?> 3"></a><a href="#inuse-4" aria-label="<?php echo esc_attr( moji_foundry_t( 'iu_dots' ) ); ?> 4"></a></p>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
