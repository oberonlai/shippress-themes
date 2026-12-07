<?php
/**
 * Title: Home: parallax wall band with quote box
 * Slug: sakiyomi-partners/front-band
 * Categories: sakiyomi-partners
 * Keywords: consulting, account-based marketing
 * Viewport Width: 1440
 * Description: Full-bleed parallax photograph of the whole wall with a white rounded quote box outside the moving layer.
 */
?>
<!-- wp:group {"className":"sk-band","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-band"><!-- wp:group {"className":"sk-band__img sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-band__img sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo sakiyomi_partners_img( 'wall-room.webp' ); ?>" alt="<?php echo sakiyomi_partners_a( 'alt_room' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-band__box","layout":{"type":"default"}} -->
<div class="wp-block-group sk-band__box"><!-- wp:html -->
<div class="sk-bar" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"sk-quote"} -->
<p class="sk-quote"><?php echo esc_html( sakiyomi_partners_t( 'q_text' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-quote__who"} -->
<p class="sk-quote__who"><?php echo esc_html( sakiyomi_partners_t( 'q_who' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
