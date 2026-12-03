<?php
/**
 * Title: Home: founders' notes
 * Slug: hamon-studio/front-notes
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Description: Three text rows: date, title and category.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-notessec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-notessec"><!-- wp:group {"className":"hm-wrap hm-wrap--col","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--col"><!-- wp:group {"className":"hm-lockup hm-lockup--center","layout":{"type":"default"}} -->
<div class="wp-block-group hm-lockup hm-lockup--center"><!-- wp:heading {"className":"hm-title"} -->
<h2 class="wp-block-heading hm-title"><?php echo esc_html( hamon_studio_t( 'notes_title' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-sublabel"} -->
<p class="hm-sublabel"><?php echo esc_html( hamon_studio_t( 'notes_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-notes sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group hm-notes sp-stagger"><!-- wp:group {"className":"hm-note sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hm-note sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"hm-note__date"} -->
<p class="hm-note__date"><?php echo esc_html( hamon_studio_t( 'note1_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"hm-note__title"} -->
<h3 class="wp-block-heading hm-note__title"><a href="/what-to-wear-to-a-sitting/"><?php echo esc_html( hamon_studio_t( 'note1_t' ) ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-note__cat"} -->
<p class="hm-note__cat"><?php echo esc_html( hamon_studio_t( 'note1_c' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-note sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hm-note sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"hm-note__date"} -->
<p class="hm-note__date"><?php echo esc_html( hamon_studio_t( 'note2_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"hm-note__title"} -->
<h3 class="wp-block-heading hm-note__title"><a href="/why-we-still-shoot-one-roll-of-film/"><?php echo esc_html( hamon_studio_t( 'note2_t' ) ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-note__cat"} -->
<p class="hm-note__cat"><?php echo esc_html( hamon_studio_t( 'note2_c' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-note sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hm-note sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"hm-note__date"} -->
<p class="hm-note__date"><?php echo esc_html( hamon_studio_t( 'note3_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"hm-note__title"} -->
<h3 class="wp-block-heading hm-note__title"><a href="/a-team-day-at-orchard-lane-bakery/"><?php echo esc_html( hamon_studio_t( 'note3_t' ) ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-note__cat"} -->
<p class="hm-note__cat"><?php echo esc_html( hamon_studio_t( 'note3_c' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"hm-plans__more hm-plans__more--right"} -->
<p class="hm-plans__more hm-plans__more--right"><a href="/notes/"><?php echo esc_html( hamon_studio_t( 'notes_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
