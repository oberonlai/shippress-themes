<?php
/**
 * Title: Home: gradient-rim explainer panel with comparison grid
 * Slug: sakiyomi-partners/front-compare
 * Categories: sakiyomi-partners
 * Keywords: consulting, account-based marketing
 * Viewport Width: 1440
 * Description: Panel on a ground-grey band that runs into white: a rim-framed 880px panel with a photograph, a caption, a headline and a grey-versus-white comparison grid.
 */
?>
<!-- wp:group {"className":"sk-sec sk-compare","tagName":"section","anchor":"method","align":"full","layout":{"type":"default"}} -->
<section id="method" class="wp-block-group alignfull sk-sec sk-compare"><!-- wp:group {"className":"sk-compare__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-compare__in"><!-- wp:group {"className":"sk-frame sk-frame--panel","layout":{"type":"default"}} -->
<div class="wp-block-group sk-frame sk-frame--panel"><!-- wp:group {"className":"sk-cmp__photo sp-reveal sp-reveal--wipe","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__photo sp-reveal sp-reveal--wipe"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-photo sk-photo--169"} -->
<figure class="wp-block-image size-full sk-photo sk-photo--169"><img src="<?php echo sakiyomi_partners_img( 'wall-corner.webp' ); ?>" alt="<?php echo sakiyomi_partners_a( 'alt_corner' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"sk-cmp__capt"} -->
<p class="sk-cmp__capt"><?php echo esc_html( sakiyomi_partners_t( 'cmp_cap' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"sk-h2 sk-h2--panel"} -->
<h2 class="wp-block-heading sk-h2 sk-h2--panel"><mark class="sk-key"><?php echo esc_html( sakiyomi_partners_t( 'cmp_k' ) ); ?></mark><?php echo esc_html( sakiyomi_partners_t( 'cmp_post' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"sk-cmp","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp"><!-- wp:group {"className":"sk-cmp__row sk-cmp__row--head","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__row sk-cmp__row--head"><!-- wp:paragraph {"className":"sk-cmp__lab"} -->
<p class="sk-cmp__lab"></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-cmp__hd"} -->
<p class="sk-cmp__hd"><?php echo esc_html( sakiyomi_partners_t( 'cmp_sheet' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-cmp__hd sk-cmp__hd--map"} -->
<p class="sk-cmp__hd sk-cmp__hd--map"><mark class="sk-key"><?php echo esc_html( sakiyomi_partners_t( 'cmp_map' ) ); ?></mark></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-cmp__row","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__row"><!-- wp:paragraph {"className":"sk-cmp__lab"} -->
<p class="sk-cmp__lab"><?php echo esc_html( sakiyomi_partners_t( 'cmp_l1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-cmp__cell","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__cell"><!-- wp:paragraph {"className":"sk-cmp__cap"} -->
<p class="sk-cmp__cap"><?php echo esc_html( sakiyomi_partners_t( 'cmp_sheet' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-cmp__t"} -->
<p class="sk-cmp__t"><?php echo esc_html( sakiyomi_partners_t( 'cmp_a1' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-cmp__cell sk-cmp__cell--map","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__cell sk-cmp__cell--map"><!-- wp:paragraph {"className":"sk-cmp__cap"} -->
<p class="sk-cmp__cap"><?php echo esc_html( sakiyomi_partners_t( 'cmp_map' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-cmp__t"} -->
<p class="sk-cmp__t"><?php echo esc_html( sakiyomi_partners_t( 'cmp_b1' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-cmp__row","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__row"><!-- wp:paragraph {"className":"sk-cmp__lab"} -->
<p class="sk-cmp__lab"><?php echo esc_html( sakiyomi_partners_t( 'cmp_l2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-cmp__cell","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__cell"><!-- wp:paragraph {"className":"sk-cmp__cap"} -->
<p class="sk-cmp__cap"><?php echo esc_html( sakiyomi_partners_t( 'cmp_sheet' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-cmp__t"} -->
<p class="sk-cmp__t"><?php echo esc_html( sakiyomi_partners_t( 'cmp_a2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-cmp__cell sk-cmp__cell--map","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__cell sk-cmp__cell--map"><!-- wp:paragraph {"className":"sk-cmp__cap"} -->
<p class="sk-cmp__cap"><?php echo esc_html( sakiyomi_partners_t( 'cmp_map' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-cmp__t"} -->
<p class="sk-cmp__t"><?php echo esc_html( sakiyomi_partners_t( 'cmp_b2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-cmp__row","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__row"><!-- wp:paragraph {"className":"sk-cmp__lab"} -->
<p class="sk-cmp__lab"><?php echo esc_html( sakiyomi_partners_t( 'cmp_l3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-cmp__cell","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__cell"><!-- wp:paragraph {"className":"sk-cmp__cap"} -->
<p class="sk-cmp__cap"><?php echo esc_html( sakiyomi_partners_t( 'cmp_sheet' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-cmp__t"} -->
<p class="sk-cmp__t"><?php echo esc_html( sakiyomi_partners_t( 'cmp_a3' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-cmp__cell sk-cmp__cell--map","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__cell sk-cmp__cell--map"><!-- wp:paragraph {"className":"sk-cmp__cap"} -->
<p class="sk-cmp__cap"><?php echo esc_html( sakiyomi_partners_t( 'cmp_map' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-cmp__t"} -->
<p class="sk-cmp__t"><?php echo esc_html( sakiyomi_partners_t( 'cmp_b3' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-cmp__row","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__row"><!-- wp:paragraph {"className":"sk-cmp__lab"} -->
<p class="sk-cmp__lab"><?php echo esc_html( sakiyomi_partners_t( 'cmp_l4' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-cmp__cell","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__cell"><!-- wp:paragraph {"className":"sk-cmp__cap"} -->
<p class="sk-cmp__cap"><?php echo esc_html( sakiyomi_partners_t( 'cmp_sheet' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-cmp__t"} -->
<p class="sk-cmp__t"><?php echo esc_html( sakiyomi_partners_t( 'cmp_a4' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-cmp__cell sk-cmp__cell--map","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cmp__cell sk-cmp__cell--map"><!-- wp:paragraph {"className":"sk-cmp__cap"} -->
<p class="sk-cmp__cap"><?php echo esc_html( sakiyomi_partners_t( 'cmp_map' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-cmp__t"} -->
<p class="sk-cmp__t"><?php echo esc_html( sakiyomi_partners_t( 'cmp_b4' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"sk-link sk-link--c"} -->
<p class="sk-link sk-link--c"><a href="<?php echo sakiyomi_partners_url( '/method/' ); ?>"><?php echo esc_html( sakiyomi_partners_t( 'link_weeks' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
