<?php
/**
 * Title: Home: request panel
 * Slug: shokan-studio/front-request
 * Categories: shokan-studio
 * Viewport Width: 1440
 * Description: Sunflower request panel with the four request parts, one pill and a circle photo with a stamp.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-request","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-request" id="request">
<!-- wp:group {"className":"sk-request__panel","layout":{"type":"default"}} -->
<div class="wp-block-group sk-request__panel">
<!-- wp:html -->
<div class="sk-stripe sk-stripe--tl" aria-hidden="true"></div>
<div class="sk-stripe sk-stripe--br" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"sk-request__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-request__grid">
<!-- wp:group {"className":"sk-request__text","layout":{"type":"default"}} -->
<div class="wp-block-group sk-request__text">
<!-- wp:heading {"className":"sk-h2 sk-h2--req"} -->
<h2 class="wp-block-heading sk-h2 sk-h2--req"><?php echo esc_html( shokan_studio_t( 'rq_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-prose"} -->
<p class="sk-prose"><strong><?php echo esc_html( shokan_studio_t( 'rq_a' ) ); ?></strong> <?php echo esc_html( shokan_studio_t( 'rq_a2' ) ); ?> <strong><?php echo esc_html( shokan_studio_t( 'rq_b' ) ); ?></strong> <?php echo esc_html( shokan_studio_t( 'rq_b2' ) ); ?> <strong><?php echo esc_html( shokan_studio_t( 'rq_c' ) ); ?></strong> <?php echo esc_html( shokan_studio_t( 'rq_c2' ) ); ?> <strong><?php echo esc_html( shokan_studio_t( 'rq_d' ) ); ?></strong> <?php echo esc_html( shokan_studio_t( 'rq_d2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"sk-pill sk-pill--sun"} -->
<div class="wp-block-buttons sk-pill sk-pill--sun"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/request/"><?php echo esc_html( shokan_studio_t( 'cta3' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"sk-request__mail"} -->
<p class="sk-request__mail"><a href="mailto:hello@shokan-studio.example"><?php echo esc_html( shokan_studio_t( 'rq_mail' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-request__media","layout":{"type":"default"}} -->
<div class="wp-block-group sk-request__media">
<!-- wp:group {"className":"sk-circle sk-circle--q sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-circle sk-circle--q sp-parallax">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo shokan_studio_img( 'request-ines.webp' ); ?>" alt="<?php echo shokan_studio_a( 'alt_q1' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"sk-stamp sk-stamp--q"} -->
<p class="sk-stamp sk-stamp--q"><em><?php echo esc_html( shokan_studio_t( 'rq_st_d' ) ); ?></em><strong><mark><?php echo esc_html( shokan_studio_t( 'rq_st_m' ) ); ?></mark></strong></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
