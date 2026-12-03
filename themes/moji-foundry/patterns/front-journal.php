<?php
/**
 * Title: Front: journal rows
 * Slug: moji-foundry/front-journal
 * Categories: moji-foundry
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Hairline opener, a count line and three hairline rows: thumbnail, title with one line, category pill and date.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--journal","anchor":"journal","layout":{"type":"default"}} -->
<section id="journal" class="wp-block-group alignfull mj-sec mj-sec--journal"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'op_journal' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"><a href="<?php echo moji_foundry_url( '/journal/' ); ?>"><?php echo esc_html( moji_foundry_t( 'op_journal_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<ul class="mj-jrows sp-stagger"><li class="mj-jrow sp-reveal sp-reveal--up"><a class="mj-jrow__a" href="<?php echo moji_foundry_url( '/moji-sans-2-0-is-out/' ); ?>"><span class="mj-jrow__th"><img src="<?php echo moji_foundry_img( 'p12.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p12' ); ?>" width="1500" height="1000"/></span><span class="mj-jrow__tx"><span class="mj-jrow__t"><?php echo esc_html( moji_foundry_t( 'j1_t' ) ); ?></span><span class="mj-jrow__e"><?php echo esc_html( moji_foundry_t( 'j1_e' ) ); ?></span></span><span class="mj-jrow__c"><span class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'j1_c' ) ); ?></span></span><span class="mj-jrow__d"><?php echo esc_html( moji_foundry_t( 'j1_d' ) ); ?></span></a></li><li class="mj-jrow sp-reveal sp-reveal--up"><a class="mj-jrow__a" href="<?php echo moji_foundry_url( '/proof-room-thursdays/' ); ?>"><span class="mj-jrow__th"><img src="<?php echo moji_foundry_img( 'p13.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p13' ); ?>" width="1500" height="1000"/></span><span class="mj-jrow__tx"><span class="mj-jrow__t"><?php echo esc_html( moji_foundry_t( 'j2_t' ) ); ?></span><span class="mj-jrow__e"><?php echo esc_html( moji_foundry_t( 'j2_e' ) ); ?></span></span><span class="mj-jrow__c"><span class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'j2_c' ) ); ?></span></span><span class="mj-jrow__d"><?php echo esc_html( moji_foundry_t( 'j2_d' ) ); ?></span></a></li><li class="mj-jrow sp-reveal sp-reveal--up"><a class="mj-jrow__a" href="<?php echo moji_foundry_url( '/a-drawer-of-metal-sorts/' ); ?>"><span class="mj-jrow__th"><img src="<?php echo moji_foundry_img( 'p14.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p14' ); ?>" width="1500" height="1000"/></span><span class="mj-jrow__tx"><span class="mj-jrow__t"><?php echo esc_html( moji_foundry_t( 'j3_t' ) ); ?></span><span class="mj-jrow__e"><?php echo esc_html( moji_foundry_t( 'j3_e' ) ); ?></span></span><span class="mj-jrow__c"><span class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'j3_c' ) ); ?></span></span><span class="mj-jrow__d"><?php echo esc_html( moji_foundry_t( 'j3_d' ) ); ?></span></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
