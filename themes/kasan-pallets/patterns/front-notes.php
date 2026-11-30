<?php
/**
 * Title: Home: yard notes in a grey news panel
 * Slug: kasan-pallets/front-notes
 * Categories: kasan-pallets
 * Keywords: pallet pool, depot, landing
 * Viewport Width: 1440
 * Description: Section word and rule, then a grey r30 panel of three dated rows: date, category chip, title and chevron.
 */
?>
<!-- wp:group {"className":"kp-sec","tagName":"section","anchor":"notes","align":"full","layout":{"type":"default"}} -->
<section id="notes" class="wp-block-group alignfull kp-sec"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-sechead sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kp-sechead sp-reveal sp-reveal--up"><!-- wp:heading {"className":"kp-word"} -->
<h2 class="wp-block-heading kp-word"><?php echo esc_html( kasan_pallets_t( 'notes_word' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kp-leadstate"} -->
<p class="kp-leadstate"><?php echo esc_html( kasan_pallets_t( 'notes_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-news","layout":{"type":"default"}} -->
<div class="wp-block-group kp-news"><!-- wp:group {"className":"kp-nrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kp-nrow sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kp-nrow__date"} -->
<p class="kp-nrow__date"><?php echo esc_html( kasan_pallets_t( 'note1_date' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-nrow__cat"} -->
<p class="kp-nrow__cat"><?php echo esc_html( kasan_pallets_t( 'note1_cat' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kp-nrow__title"} -->
<h3 class="wp-block-heading kp-nrow__title"><a href="<?php echo kasan_pallets_url( '/why-our-pallets-have-painted-ends/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'note1_title' ) ); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:html -->
<span class="kp-nrow__chev" aria-hidden="true"></span>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-nrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kp-nrow sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kp-nrow__date"} -->
<p class="kp-nrow__date"><?php echo esc_html( kasan_pallets_t( 'note2_date' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-nrow__cat"} -->
<p class="kp-nrow__cat"><?php echo esc_html( kasan_pallets_t( 'note2_cat' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kp-nrow__title"} -->
<h3 class="wp-block-heading kp-nrow__title"><a href="<?php echo kasan_pallets_url( '/counting-a-stack-in-two-minutes/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'note2_title' ) ); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:html -->
<span class="kp-nrow__chev" aria-hidden="true"></span>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-nrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kp-nrow sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kp-nrow__date"} -->
<p class="kp-nrow__date"><?php echo esc_html( kasan_pallets_t( 'note3_date' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-nrow__cat"} -->
<p class="kp-nrow__cat"><?php echo esc_html( kasan_pallets_t( 'note3_cat' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kp-nrow__title"} -->
<h3 class="wp-block-heading kp-nrow__title"><a href="<?php echo kasan_pallets_url( '/a-spring-with-600-extra-pallets/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'note3_title' ) ); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:html -->
<span class="kp-nrow__chev" aria-hidden="true"></span>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"kp-pill kp-pill--end"} -->
<p class="kp-pill kp-pill--end"><a href="<?php echo kasan_pallets_url( '/yard-notes/' ); ?>"><span class="kp-pill__t"><?php echo esc_html( kasan_pallets_t( 'notes_cta' ) ); ?></span><span class="kp-pill__c" aria-hidden="true"></span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
