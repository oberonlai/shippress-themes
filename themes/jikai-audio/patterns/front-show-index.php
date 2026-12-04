<?php
/**
 * Title: Front: show index with icon rail
 * Slug: jikai-audio/front-show-index
 * Categories: jikai-audio
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: A dark wine band with a 304px rail of icon rows (the active row outlined in oxblood) beside a two-tone title and three show cards with underlined titles, a grey pill tag and hash links, and an outline pill with an arrow disc.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--index","anchor":"shows","layout":{"type":"default"}} -->
<section id="shows" class="wp-block-group alignfull ja-sec ja-sec--index"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-index","layout":{"type":"default"}} -->
<div class="wp-block-group ja-index"><!-- wp:html -->
<nav class="ja-rail" aria-label="<?php echo jikai_audio_a( 'idx_rail_label' ); ?>"><p class="ja-rail__label"><?php echo esc_html( jikai_audio_t( 'idx_label' ) ); ?></p><ul class="ja-rail__list"><li class="is-active"><a href="<?php echo jikai_audio_url( '/shows/#all' ); ?>" aria-current="true"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'all' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'idx_all' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/shows/#interview' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'interview' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'fmt_1' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/shows/#roundtable' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'roundtable' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'fmt_2' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/shows/#narrative' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'narrative' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'fmt_3' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/shows/#field' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'field' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'fmt_4' ) ); ?></span></a></li></ul></nav>
<!-- /wp:html --><!-- wp:group {"className":"ja-index__main","layout":{"type":"default"}} -->
<div class="wp-block-group ja-index__main"><!-- wp:heading {"level":2,"className":"ja-h2 ja-h2--dark sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading ja-h2 ja-h2--dark sp-reveal sp-reveal--up"><?php echo esc_html( jikai_audio_t( 'idx_h_a' ) ); ?> <span class="ja-h2__b"><?php echo esc_html( jikai_audio_t( 'idx_h_b' ) ); ?></span></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-index__p"} -->
<p class="ja-index__p"><?php echo esc_html( jikai_audio_t( 'idx_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<div class="ja-scards sp-stagger">
<article class="ja-scard sp-reveal sp-reveal--left"><a class="ja-scard__img" href="<?php echo jikai_audio_url( '/shows/#interview' ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo jikai_audio_img( 'p07.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p07' ); ?>" width="800" height="408" loading="eager"/></a><p class="ja-scard__c"><?php echo esc_html( jikai_audio_t( 'sh_1_c' ) ); ?></p><h3 class="ja-scard__t"><a href="<?php echo jikai_audio_url( '/shows/#interview' ); ?>"><?php echo esc_html( jikai_audio_t( 'sh_1_t' ) ); ?></a></h3><p class="ja-scard__tag"><span class="ja-tag"><?php echo esc_html( jikai_audio_t( 'sh_1_f' ) ); ?></span></p><p class="ja-scard__h"><?php echo esc_html( jikai_audio_t( 'sh_1_h' ) ); ?></p></article>
<article class="ja-scard sp-reveal sp-reveal--left"><a class="ja-scard__img" href="<?php echo jikai_audio_url( '/shows/#roundtable' ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo jikai_audio_img( 'p08.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p08' ); ?>" width="800" height="408" loading="eager"/></a><p class="ja-scard__c"><?php echo esc_html( jikai_audio_t( 'sh_2_c' ) ); ?></p><h3 class="ja-scard__t"><a href="<?php echo jikai_audio_url( '/shows/#roundtable' ); ?>"><?php echo esc_html( jikai_audio_t( 'sh_2_t' ) ); ?></a></h3><p class="ja-scard__tag"><span class="ja-tag"><?php echo esc_html( jikai_audio_t( 'sh_2_f' ) ); ?></span></p><p class="ja-scard__h"><?php echo esc_html( jikai_audio_t( 'sh_2_h' ) ); ?></p></article>
<article class="ja-scard sp-reveal sp-reveal--left"><a class="ja-scard__img" href="<?php echo jikai_audio_url( '/shows/#field' ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo jikai_audio_img( 'p09.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p09' ); ?>" width="800" height="408" loading="eager"/></a><p class="ja-scard__c"><?php echo esc_html( jikai_audio_t( 'sh_3_c' ) ); ?></p><h3 class="ja-scard__t"><a href="<?php echo jikai_audio_url( '/shows/#field' ); ?>"><?php echo esc_html( jikai_audio_t( 'sh_3_t' ) ); ?></a></h3><p class="ja-scard__tag"><span class="ja-tag"><?php echo esc_html( jikai_audio_t( 'sh_3_f' ) ); ?></span></p><p class="ja-scard__h"><?php echo esc_html( jikai_audio_t( 'sh_3_h' ) ); ?></p></article>
</div>
<div class="ja-index__foot"><a class="ja-pd ja-pd--light" href="<?php echo jikai_audio_url( '/shows/' ); ?>"><span class="ja-pd__pill"><?php echo esc_html( jikai_audio_t( 'idx_cta' ) ); ?></span><span class="ja-pd__disc"><svg viewBox="0 0 22 22" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h15M12.5 5.5L18 11l-5.5 5.5"/></svg></span></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
