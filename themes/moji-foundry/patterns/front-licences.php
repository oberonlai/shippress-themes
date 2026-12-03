<?php
/**
 * Title: Front: licence cards
 * Slug: moji-foundry/front-licences
 * Categories: moji-foundry
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Hairline opener, four licence cards in the specimen-card shape with the price on the foot (no table), a hairline line of the other prices and an outline pill.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--lic","anchor":"licences","layout":{"type":"default"}} -->
<section id="licences" class="wp-block-group alignfull mj-sec mj-sec--lic"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'op_lic' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"><a href="<?php echo moji_foundry_url( '/licensing/' ); ?>"><?php echo esc_html( moji_foundry_t( 'op_lic_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<ul class="mj-specs mj-specs--lic sp-stagger"><li class="mj-specs__i sp-reveal sp-reveal--up"><div class="mj-spec mj-spec--lic"><span class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'lic_pill_per' ) ); ?></span><span class="mj-spec__name"><?php echo esc_html( moji_foundry_t( 'l1_n' ) ); ?></span><span class="mj-spec__meta"><?php echo esc_html( moji_foundry_t( 'l1_m' ) ); ?></span><span class="mj-spec__w"><?php echo esc_html( moji_foundry_t( 'l1_w' ) ); ?></span><span class="mj-spec__price"><?php echo esc_html( moji_foundry_t( 'l1_p' ) ); ?></span></div></li><li class="mj-specs__i sp-reveal sp-reveal--up"><div class="mj-spec mj-spec--lic"><span class="mj-spec__name"><?php echo esc_html( moji_foundry_t( 'l2_n' ) ); ?></span><span class="mj-spec__meta"><?php echo esc_html( moji_foundry_t( 'l2_m' ) ); ?></span><span class="mj-spec__w"><?php echo esc_html( moji_foundry_t( 'l2_w' ) ); ?></span><span class="mj-spec__price"><?php echo esc_html( moji_foundry_t( 'l2_p' ) ); ?></span></div></li><li class="mj-specs__i sp-reveal sp-reveal--up"><div class="mj-spec mj-spec--lic"><span class="mj-spec__name"><?php echo esc_html( moji_foundry_t( 'l3_n' ) ); ?></span><span class="mj-spec__meta"><?php echo esc_html( moji_foundry_t( 'l3_m' ) ); ?></span><span class="mj-spec__w"><?php echo esc_html( moji_foundry_t( 'l3_w' ) ); ?></span><span class="mj-spec__price"><?php echo esc_html( moji_foundry_t( 'l3_p' ) ); ?></span></div></li><li class="mj-specs__i sp-reveal sp-reveal--up"><div class="mj-spec mj-spec--lic"><span class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'lic_pill_from' ) ); ?></span><span class="mj-spec__name"><?php echo esc_html( moji_foundry_t( 'l4_n' ) ); ?></span><span class="mj-spec__meta"><?php echo esc_html( moji_foundry_t( 'l4_m' ) ); ?></span><span class="mj-spec__w"><?php echo esc_html( moji_foundry_t( 'l4_w' ) ); ?></span><span class="mj-spec__price mj-spec__price--sm"><?php echo esc_html( moji_foundry_t( 'l4_p' ) ); ?></span></div></li></ul>
<!-- /wp:html --><!-- wp:html -->
<div class="mj-licline"><p class="mj-licline__t"><span><?php echo esc_html( moji_foundry_t( 'lic_line_1' ) ); ?> <strong><?php echo esc_html( moji_foundry_t( 'lic_line_1p' ) ); ?></strong></span><span><?php echo esc_html( moji_foundry_t( 'lic_line_2' ) ); ?> <strong><?php echo esc_html( moji_foundry_t( 'lic_line_2p' ) ); ?></strong></span><span><?php echo esc_html( moji_foundry_t( 'lic_line_3' ) ); ?> <strong><?php echo esc_html( moji_foundry_t( 'lic_line_3p' ) ); ?></strong> <?php echo esc_html( moji_foundry_t( 'lic_line_3s' ) ); ?></span><span><?php echo esc_html( moji_foundry_t( 'lic_line_4' ) ); ?></span></p><a class="mj-pill-out" href="<?php echo moji_foundry_url( '/licensing/' ); ?>"><?php echo esc_html( moji_foundry_t( 'lic_terms' ) ); ?></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
