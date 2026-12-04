<?php
/**
 * Title: Template: not found
 * Slug: shokan-studio/tpl-404
 * Categories: shokan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: 404 head and a way home.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-head sk-head--e404","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-head sk-head--e404">
<!-- wp:group {"className":"sk-head__panel","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__panel">
<!-- wp:html -->
<div class="sk-stripe sk-stripe--tl" aria-hidden="true"></div>
<div class="sk-stripe sk-stripe--br" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"sk-head__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__grid">
<!-- wp:group {"className":"sk-head__text","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__text">
<!-- wp:paragraph {"className":"sk-head__eyebrow"} -->
<p class="sk-head__eyebrow"><?php echo esc_html( shokan_studio_t( 'hd_e404_e' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"sk-head__h1","level":1} -->
<h1 class="wp-block-heading sk-head__h1"><?php echo esc_html( shokan_studio_t( 'hd_e404_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-head__lead"} -->
<p class="sk-head__lead"><?php echo esc_html( shokan_studio_t( 'hd_e404_l' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-head__media sk-head__msolo","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__media sk-head__msolo">
<!-- wp:paragraph {"className":"sk-head__num"} -->
<p class="sk-head__num">404</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"sk-sec sk-sec--s","layout":{"type":"default"}} -->
<section class="wp-block-group sk-sec sk-sec--s">
<!-- wp:group {"className":"sk-wrap sk-wrap--n","layout":{"type":"default"}} -->
<div class="wp-block-group sk-wrap sk-wrap--n">
<!-- wp:paragraph {"className":"sk-prose"} -->
<p class="sk-prose"><?php echo esc_html( shokan_studio_t( 'e404_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"sk-pill"} -->
<div class="wp-block-buttons sk-pill"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/"><?php echo esc_html( shokan_studio_t( 'e404_home' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
