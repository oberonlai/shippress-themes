<?php
/**
 * Title: Front: how a commission runs
 * Slug: moji-foundry/front-custom
 * Categories: moji-foundry
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Hairline opener, one intro paragraph and three equal horizontal hairline cells (number, stage, weeks, text, a 4:3 photograph at the foot). No vertical timeline.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--custom","anchor":"custom","layout":{"type":"default"}} -->
<section id="custom" class="wp-block-group alignfull mj-sec mj-sec--custom"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'op_custom' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"><a href="<?php echo moji_foundry_url( '/custom-type/' ); ?>"><?php echo esc_html( moji_foundry_t( 'op_custom_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"mj-intro"} -->
<p class="mj-intro"><?php echo esc_html( moji_foundry_t( 'cu_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<div class="mj-cells sp-stagger"><div class="mj-cell sp-reveal sp-reveal--up"><p class="mj-cell__n"><?php echo esc_html( moji_foundry_t( 'cu1_n' ) ); ?></p><h3 class="mj-cell__t"><?php echo esc_html( moji_foundry_t( 'cu1_t' ) ); ?></h3><p class="mj-cell__w"><?php echo esc_html( moji_foundry_t( 'cu1_w' ) ); ?></p><p class="mj-cell__p"><?php echo esc_html( moji_foundry_t( 'cu1_p' ) ); ?></p><figure class="mj-cell__img"><img src="<?php echo moji_foundry_img( 'p04.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p04' ); ?>" width="1200" height="900"/></figure></div><div class="mj-cell sp-reveal sp-reveal--up"><p class="mj-cell__n"><?php echo esc_html( moji_foundry_t( 'cu2_n' ) ); ?></p><h3 class="mj-cell__t"><?php echo esc_html( moji_foundry_t( 'cu2_t' ) ); ?></h3><p class="mj-cell__w"><?php echo esc_html( moji_foundry_t( 'cu2_w' ) ); ?></p><p class="mj-cell__p"><?php echo esc_html( moji_foundry_t( 'cu2_p' ) ); ?></p><figure class="mj-cell__img"><img src="<?php echo moji_foundry_img( 'p05.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p05' ); ?>" width="1200" height="900"/></figure></div><div class="mj-cell sp-reveal sp-reveal--up"><p class="mj-cell__n"><?php echo esc_html( moji_foundry_t( 'cu3_n' ) ); ?></p><h3 class="mj-cell__t"><?php echo esc_html( moji_foundry_t( 'cu3_t' ) ); ?></h3><p class="mj-cell__w"><?php echo esc_html( moji_foundry_t( 'cu3_w' ) ); ?></p><p class="mj-cell__p"><?php echo esc_html( moji_foundry_t( 'cu3_p' ) ); ?></p><figure class="mj-cell__img"><img src="<?php echo moji_foundry_img( 'p06.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p06' ); ?>" width="1200" height="900"/></figure></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
