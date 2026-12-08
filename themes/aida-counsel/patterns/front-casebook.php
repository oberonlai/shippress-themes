<?php
/**
 * Title: Front: casebook panel and uneven tiles
 * Slug: aida-counsel/front-casebook
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Band head "Casebook", a 2:1 inset photograph panel in slow parallax with a docked case card, then three uneven-width tiles (wide, narrow, wide) with rounded corners and the caption beneath each photograph: title, client line and a thin long arrow.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ac-sec ac-casebook","anchor":"casebook","layout":{"type":"default"}} -->
<section id="casebook" class="wp-block-group alignfull ac-sec ac-casebook"><!-- wp:group {"className":"ac-band__head","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__head"><!-- wp:heading {"level":2,"fontSize":"band","className":"ac-band__word sp-reveal sp-reveal--mask"} -->
<h2 class="wp-block-heading ac-band__word sp-reveal sp-reveal--mask has-band-font-size"><?php echo esc_html( aida_counsel_t( 'case_word' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-band__label"} -->
<p class="ac-band__label"><?php echo esc_html( aida_counsel_t( 'case_label' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-band__intro","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__intro"><!-- wp:paragraph {"className":"ac-band__lede"} -->
<p class="ac-band__lede"><?php echo esc_html( aida_counsel_t( 'case_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-band__stack"} -->
<p class="ac-band__stack"><?php echo aida_counsel_lines( 'case_stack' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-panel","layout":{"type":"default"}} -->
<div class="wp-block-group ac-panel"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ac-panel__photo sp-parallax"} -->
<figure class="wp-block-image size-large ac-panel__photo sp-parallax"><img src="<?php echo aida_counsel_img( 'img-09.webp' ); ?>" alt="<?php echo aida_counsel_a( 'alt_img09' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ac-card ac-panel__card","layout":{"type":"default"}} -->
<div class="wp-block-group ac-card ac-panel__card"><!-- wp:paragraph {"className":"ac-micro"} -->
<p class="ac-micro"><?php echo esc_html( aida_counsel_t( 'panel_micro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-card__name"} -->
<p class="ac-card__name"><?php echo esc_html( aida_counsel_t( 'panel_name' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-card__body"} -->
<p class="ac-card__body"><?php echo esc_html( aida_counsel_t( 'panel_body' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="ac-card__go" href="/casebook/#renewal" aria-label="<?php echo aida_counsel_a( 'panel_name' ); ?>"><svg class="ac-arrow" width="40" height="8" viewBox="0 0 40 8" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false"><path d="M0 4h39M35 1l4 3-4 3"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-in ac-tiles sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-tiles sp-stagger"><!-- wp:group {"className":"ac-tile ac-tile--wide sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-tile ac-tile--wide sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ac-tile__photo"} -->
<figure class="wp-block-image size-large ac-tile__photo"><img src="<?php echo aida_counsel_img( 'img-06.webp' ); ?>" alt="<?php echo aida_counsel_a( 'alt_img06' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ac-tile__t"} -->
<p class="ac-tile__t"><a href="/casebook/#supply"><?php echo esc_html( aida_counsel_t( 'tile_1' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-tile__c"} -->
<p class="ac-tile__c"><?php echo esc_html( aida_counsel_t( 'tile_1c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="ac-tile__go" href="/casebook/#supply" aria-label="<?php echo aida_counsel_a( 'tile_1' ); ?>"><svg class="ac-arrow" width="40" height="8" viewBox="0 0 40 8" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false"><path d="M0 4h39M35 1l4 3-4 3"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-tile ac-tile--narrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-tile ac-tile--narrow sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ac-tile__photo"} -->
<figure class="wp-block-image size-large ac-tile__photo"><img src="<?php echo aida_counsel_img( 'img-07.webp' ); ?>" alt="<?php echo aida_counsel_a( 'alt_img07' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ac-tile__t"} -->
<p class="ac-tile__t"><a href="/casebook/#settlement"><?php echo esc_html( aida_counsel_t( 'tile_2' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-tile__c"} -->
<p class="ac-tile__c"><?php echo esc_html( aida_counsel_t( 'tile_2c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="ac-tile__go" href="/casebook/#settlement" aria-label="<?php echo aida_counsel_a( 'tile_2' ); ?>"><svg class="ac-arrow" width="40" height="8" viewBox="0 0 40 8" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false"><path d="M0 4h39M35 1l4 3-4 3"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-tile ac-tile--wide sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-tile ac-tile--wide sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ac-tile__photo"} -->
<figure class="wp-block-image size-large ac-tile__photo"><img src="<?php echo aida_counsel_img( 'img-08.webp' ); ?>" alt="<?php echo aida_counsel_a( 'alt_img08' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ac-tile__t"} -->
<p class="ac-tile__t"><a href="/casebook/#licence"><?php echo esc_html( aida_counsel_t( 'tile_3' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-tile__c"} -->
<p class="ac-tile__c"><?php echo esc_html( aida_counsel_t( 'tile_3c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="ac-tile__go" href="/casebook/#licence" aria-label="<?php echo aida_counsel_a( 'tile_3' ); ?>"><svg class="ac-arrow" width="40" height="8" viewBox="0 0 40 8" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false"><path d="M0 4h39M35 1l4 3-4 3"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ac-in ac-more"} -->
<p class="ac-in ac-more"><a href="/casebook/"><?php echo esc_html( aida_counsel_t( 'case_more' ) ); ?> →</a></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
