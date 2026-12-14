<?php
/**
 * Title: Home: deck grid hero, name below, founder logo row
 * Slug: mihon-studio/front-hero
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Charcoal and film grain: a five-column grid of seven deck photographs with an arch-topped magenta halftone centre tile and dashed arcs, the studio name set giant below the grid with a statement and meta line, and a row of six founder wordmarks.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mh-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-hero"><!-- wp:group {"className":"mh-hero__in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-hero__in"><!-- wp:html -->
<div class="mh-gridwrap"><svg class="mh-arcs" viewBox="0 0 1200 1200" aria-hidden="true" focusable="false"><circle cx="600" cy="600" r="250"/><circle cx="600" cy="600" r="330"/><circle cx="600" cy="600" r="410"/><circle cx="600" cy="600" r="490"/><circle cx="600" cy="600" r="570"/></svg><div class="mh-grid"><figure class="mh-tile mh-tile--a"><img src="<?php echo mihon_studio_img( 'img-01.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img01' ); ?>" width="1000" height="1500" loading="eager" fetchpriority="high"/></figure><figure class="mh-tile mh-tile--b"><img src="<?php echo mihon_studio_img( 'img-02.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img02' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure class="mh-tile mh-tile--c"><img src="<?php echo mihon_studio_img( 'img-03.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img03' ); ?>" width="1400" height="1050" loading="eager"/></figure><div class="mh-archwrap"><figure class="mh-tile mh-arch sp-parallax"><img src="<?php echo mihon_studio_img( 'img-04.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img04' ); ?>" width="1000" height="1500" loading="eager"/></figure><p class="mh-note"><span><?php echo esc_html( mihon_studio_t( 'hero_note' ) ); ?></span></p></div><figure class="mh-tile mh-tile--d"><img src="<?php echo mihon_studio_img( 'img-05.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img05' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure class="mh-tile mh-tile--e"><img src="<?php echo mihon_studio_img( 'img-06.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img06' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure class="mh-tile mh-tile--f"><img src="<?php echo mihon_studio_img( 'img-07.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img07' ); ?>" width="1000" height="1500" loading="eager"/></figure></div></div>
<!-- /wp:html --><!-- wp:group {"className":"mh-hero__name","layout":{"type":"default"}} -->
<div class="wp-block-group mh-hero__name"><!-- wp:heading {"level":1,"className":"mh-h1","fontSize":"huge"} -->
<h1 class="wp-block-heading mh-h1 has-huge-font-size"><?php echo esc_html( mihon_studio_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:group {"className":"mh-hero__side","layout":{"type":"default"}} -->
<div class="wp-block-group mh-hero__side"><!-- wp:paragraph {"className":"mh-statement","fontSize":"medium"} -->
<p class="mh-statement has-medium-font-size"><?php echo esc_html( mihon_studio_t( 'hero_statement' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-meta"} -->
<p class="mh-meta"><?php echo esc_html( mihon_studio_t( 'hero_meta' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-meta mh-meta--cue"} -->
<p class="mh-meta mh-meta--cue"><a href="#work"><?php echo esc_html( mihon_studio_t( 'hero_cue' ) ); ?> <span aria-hidden="true">↓</span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-logos","layout":{"type":"default"}} -->
<div class="wp-block-group mh-logos"><!-- wp:paragraph {"className":"mh-logos__label"} -->
<p class="mh-logos__label"><?php echo esc_html( mihon_studio_t( 'logos_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-logo mh-logo--1"} -->
<p class="mh-logo mh-logo--1"><?php echo esc_html( mihon_studio_t( 'logo_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-logo mh-logo--2"} -->
<p class="mh-logo mh-logo--2"><?php echo esc_html( mihon_studio_t( 'logo_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-logo mh-logo--3"} -->
<p class="mh-logo mh-logo--3"><?php echo esc_html( mihon_studio_t( 'logo_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-logo mh-logo--4"} -->
<p class="mh-logo mh-logo--4"><span><?php echo esc_html( mihon_studio_t( 'logo_4a' ) ); ?></span><i>/</i><span><?php echo esc_html( mihon_studio_t( 'logo_4b' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-logo mh-logo--5"} -->
<p class="mh-logo mh-logo--5"><?php echo esc_html( mihon_studio_t( 'logo_5' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-logo mh-logo--6"} -->
<p class="mh-logo mh-logo--6"><span><?php echo esc_html( mihon_studio_t( 'logo_6' ) ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
