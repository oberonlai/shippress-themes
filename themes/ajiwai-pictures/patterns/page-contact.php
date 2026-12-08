<?php
/**
 * Title: Page: Contact
 * Slug: ajiwai-pictures/page-contact
 * Categories: ajiwai-pictures
 * Inserter: no
 * Viewport Width: 1440
 * Description: Head, who replies, the booking form slot and the studio facts.
 */
?>
<!-- wp:group {"className":"aj-phead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull aj-phead"><!-- wp:group {"className":"aj-rebate","layout":{"type":"default"}} -->
<div class="wp-block-group aj-rebate"><!-- wp:group {"className":"aj-plate","layout":{"type":"default"}} -->
<div class="wp-block-group aj-plate"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo ajiwai_pictures_img( 'img-16-studio-window.webp' ); ?>" alt="<?php echo esc_attr( ajiwai_pictures_t( 'aafe423a6' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"aj-frame-code"} -->
<p class="aj-frame-code"><?php echo wp_kses_post( ajiwai_pictures_t( 'k77a4e728' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group aj-phead__text"><!-- wp:paragraph {"className":"aj-label"} -->
<p class="aj-label"><?php echo wp_kses_post( ajiwai_pictures_t( 'kbbaff128' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"aj-h1 aj-h1--inner"} -->
<h1 class="wp-block-heading aj-h1 aj-h1--inner"><?php echo wp_kses_post( ajiwai_pictures_t( 'k23b6c19d' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"aj-lede"} -->
<p class="aj-lede"><?php echo wp_kses_post( ajiwai_pictures_t( 'kb54a6a1a' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"aj-page","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull aj-page"><!-- wp:group {"className":"aj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group aj-wrap"><!-- wp:group {"className":"aj-col","layout":{"type":"default"}} -->
<div class="wp-block-group aj-col"><!-- wp:paragraph {"className":"aj-label"} -->
<p class="aj-label"><?php echo wp_kses_post( ajiwai_pictures_t( 'k786e3cc6' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"aj-actions__btn"} -->
<div class="wp-block-buttons aj-actions__btn"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@ajiwai-pictures.example?subject=<?php echo rawurlencode( ajiwai_pictures_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( ajiwai_pictures_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$aj_fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $aj_fallback ) );
?></div>
<!-- /wp:group --><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"aj-label"} -->
<p class="aj-label"><?php echo wp_kses_post( ajiwai_pictures_t( 'kf7d93d46' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-list","layout":{"type":"default"}} -->
<div class="wp-block-group aj-list"><!-- wp:group {"className":"aj-row aj-row--term","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">01</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'kdd7bf230' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'ke50160b7' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-row aj-row--term","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">02</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'kde0a6840' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'ka53629e6' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-row aj-row--term","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">03</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'k259e2713' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'k5fbd4b9f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-row aj-row--term","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">04</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'kce8ae9da' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'kae3b54b5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"aj-label"} -->
<p class="aj-label"><?php echo wp_kses_post( ajiwai_pictures_t( 'kc346a63b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-list","layout":{"type":"default"}} -->
<div class="wp-block-group aj-list"><!-- wp:group {"className":"aj-row aj-row--term","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">01</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'k2a889c7a' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'kb4eecd66' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-row aj-row--term","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">02</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'k8cf5d05b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'k22b4e874' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-row aj-row--term","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">03</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'kb360692b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'k16ac3190' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-row aj-row--term","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">04</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'k6ac65708' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'k38045447' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-row aj-row--term","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">05</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'ka533fc53' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'k641c773f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-col","layout":{"type":"default"}} -->
<div class="wp-block-group aj-col"><!-- wp:paragraph {"className":"aj-body"} -->
<p class="aj-body"><?php echo wp_kses_post( ajiwai_pictures_t( 'k5f203550' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-col","layout":{"type":"default"}} -->
<div class="wp-block-group aj-col"><!-- wp:heading {"level":2,"className":"aj-h2 aj-h2--s"} -->
<h2 class="wp-block-heading aj-h2 aj-h2--s"><?php echo wp_kses_post( ajiwai_pictures_t( 'k84eec029' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"aj-body"} -->
<p class="aj-body"><?php echo wp_kses_post( ajiwai_pictures_t( 'kd9831e08' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-body"} -->
<p class="aj-body"><?php echo wp_kses_post( ajiwai_pictures_t( 'k650752c9' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-body"} -->
<p class="aj-body"><?php echo wp_kses_post( ajiwai_pictures_t( 'k2619349f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
