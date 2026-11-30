<?php
/**
 * Title: Front: from the journal
 * Slug: moku-floors/front-journal
 * Categories: moku-floors
 * Keywords: flooring, showroom
 * Viewport Width: 1440
 * Inserter: no
 * Description: Three dated journal rows with a category tag and a chevron.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mk-sec mk-journal","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mk-sec mk-journal"><!-- wp:group {"className":"mk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mk-wrap"><!-- wp:group {"className":"mk-titlerow ","layout":{"type":"default"}} -->
<div class="wp-block-group mk-titlerow "><!-- wp:heading {"level":2,"className":"mk-title"} -->
<h2 class="wp-block-heading mk-title"><?php echo esc_html( moku_floors_t( 's9_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-sub"} -->
<p class="mk-sub"><?php echo esc_html( moku_floors_t( 's9_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="mk-jrows"><a class="mk-jrow" href="<?php echo moku_floors_url( '/why-we-judge-boards-at-the-north-window/' ); ?>"><time datetime="2026-11-20"><?php echo esc_html( moku_floors_t( 'j1_d' ) ); ?></time><span class="mk-tag"><?php echo esc_html( moku_floors_t( 'j1_c' ) ); ?></span><span class="mk-jrow__t"><?php echo esc_html( moku_floors_t( 'j1_t' ) ); ?></span><span class="mk-jrow__c"><svg viewBox="0 0 8 14" width="8" height="14" aria-hidden="true" focusable="false"><path d="M1 1l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></span></a><a class="mk-jrow" href="<?php echo moku_floors_url( '/seven-days-in-the-room/' ); ?>"><time datetime="2026-11-12"><?php echo esc_html( moku_floors_t( 'j2_d' ) ); ?></time><span class="mk-tag"><?php echo esc_html( moku_floors_t( 'j2_c' ) ); ?></span><span class="mk-jrow__t"><?php echo esc_html( moku_floors_t( 'j2_t' ) ); ?></span><span class="mk-jrow__c"><svg viewBox="0 0 8 14" width="8" height="14" aria-hidden="true" focusable="false"><path d="M1 1l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></span></a><a class="mk-jrow" href="<?php echo moku_floors_url( '/a-hallway-in-smoked-oak/' ); ?>"><time datetime="2026-11-04"><?php echo esc_html( moku_floors_t( 'j3_d' ) ); ?></time><span class="mk-tag"><?php echo esc_html( moku_floors_t( 'j3_c' ) ); ?></span><span class="mk-jrow__t"><?php echo esc_html( moku_floors_t( 'j3_t' ) ); ?></span><span class="mk-jrow__c"><svg viewBox="0 0 8 14" width="8" height="14" aria-hidden="true" focusable="false"><path d="M1 1l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></span></a></div>
<!-- /wp:html -->
<!-- wp:group {"className":"mk-right","layout":{"type":"default"}} -->
<div class="wp-block-group mk-right"><!-- wp:paragraph {"className":"mk-more"} -->
<p class="mk-more"><a href="<?php echo moku_floors_url( '/news/' ); ?>"><?php echo esc_html( moku_floors_t( 's9_cta' ) ); ?><svg class="mk-arr" viewBox="0 0 16 10" width="16" height="10" aria-hidden="true" focusable="false"><path d="M0 5h14M10 1l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
