<?php
/**
 * Title: Front: the table, parallax photo
 * Slug: iroha-identity/front-table
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Home full-bleed parallax photo of the white studio table with a caption box
 */
?>
<!-- wp:cover {"url":"<?php echo iroha_identity_img( 'img-08.webp' ); ?>","dimRatio":0,"minHeight":640,"minHeightUnit":"px","contentPosition":"bottom left","isDark":false,"align":"full","className":"sp-parallax ii-table-band"} -->
<div class="wp-block-cover alignfull is-light has-custom-content-position is-position-bottom-left sp-parallax ii-table-band" style="min-height:640px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo iroha_identity_a( 'alt_img08' ); ?>" src="<?php echo iroha_identity_img( 'img-08.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"ii-table-band__box","layout":{"type":"default"}} -->
<div class="wp-block-group ii-table-band__box"><!-- wp:paragraph {"className":"ii-eyebrow"} -->
<p class="ii-eyebrow"><?php echo esc_html( iroha_identity_t( 'table_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"ii-table-band__h"} -->
<h3 class="wp-block-heading ii-table-band__h"><?php echo esc_html( iroha_identity_t( 'table_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ii-table-band__p"} -->
<p class="ii-table-band__p"><?php echo esc_html( iroha_identity_t( 'table_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
