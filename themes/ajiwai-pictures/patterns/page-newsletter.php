<?php
/**
 * Title: Page: Newsletter
 * Slug: ajiwai-pictures/page-newsletter
 * Categories: ajiwai-pictures
 * Inserter: no
 * Viewport Width: 1440
 * Description: Head, what the letter carries and the newsletter form slot with a visible mailto notice.
 */
?>
<!-- wp:group {"className":"aj-phead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull aj-phead"><!-- wp:group {"className":"aj-rebate","layout":{"type":"default"}} -->
<div class="wp-block-group aj-rebate"><!-- wp:group {"className":"aj-plate","layout":{"type":"default"}} -->
<div class="wp-block-group aj-plate"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo ajiwai_pictures_img( 'img-06-mackerel.webp' ); ?>" alt="<?php echo esc_attr( ajiwai_pictures_t( 'a94de58d3' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"aj-frame-code"} -->
<p class="aj-frame-code"><?php echo wp_kses_post( ajiwai_pictures_t( 'k2bfd437a' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group aj-phead__text"><!-- wp:paragraph {"className":"aj-label"} -->
<p class="aj-label"><?php echo wp_kses_post( ajiwai_pictures_t( 'k7a93eaa6' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"aj-h1 aj-h1--inner"} -->
<h1 class="wp-block-heading aj-h1 aj-h1--inner"><?php echo wp_kses_post( ajiwai_pictures_t( 'kdd663dc6' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"aj-lede"} -->
<p class="aj-lede"><?php echo wp_kses_post( ajiwai_pictures_t( 'k8437b0f2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"aj-page","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull aj-page"><!-- wp:group {"className":"aj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group aj-wrap"><!-- wp:group {"className":"aj-col","layout":{"type":"default"}} -->
<div class="wp-block-group aj-col"><!-- wp:paragraph {"className":"aj-label"} -->
<p class="aj-label"><?php echo wp_kses_post( ajiwai_pictures_t( 'k80578cbc' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@ajiwai-pictures.example',
	'label'   => ajiwai_pictures_t( 'forms_email' ),
	'submit'  => ajiwai_pictures_t( 'forms_subscribe' ),
	'notice'  => ajiwai_pictures_t( 'forms_mail_notice' ),
	'subject' => ajiwai_pictures_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"aj-label"} -->
<p class="aj-label"><?php echo wp_kses_post( ajiwai_pictures_t( 'k251201d6' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-list sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group aj-list sp-stagger"><!-- wp:group {"className":"aj-row aj-row--term sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">01</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'k7a93eaa6' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'k74358e73' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-row aj-row--term sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">02</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'k2d9e6ade' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'k135972c0' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-row aj-row--term sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">03</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'kcc4546fa' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'k3eafd79b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-row aj-row--term sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row aj-row--term sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"aj-row__n"} -->
<p class="aj-row__n">04</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-row__line","layout":{"type":"default"}} -->
<div class="wp-block-group aj-row__line"><!-- wp:paragraph {"className":"aj-row__title"} -->
<p class="aj-row__title"><?php echo wp_kses_post( ajiwai_pictures_t( 'k60181a0c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-row__note"} -->
<p class="aj-row__note"><?php echo wp_kses_post( ajiwai_pictures_t( 'k24f34920' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-col","layout":{"type":"default"}} -->
<div class="wp-block-group aj-col"><!-- wp:paragraph {"className":"aj-body"} -->
<p class="aj-body"><?php echo wp_kses_post( ajiwai_pictures_t( 'k23313dc6' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-body"} -->
<p class="aj-body"><?php echo wp_kses_post( ajiwai_pictures_t( 'k7a41542d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-col","layout":{"type":"default"}} -->
<div class="wp-block-group aj-col"><!-- wp:heading {"level":2,"className":"aj-h2 aj-h2--s"} -->
<h2 class="wp-block-heading aj-h2 aj-h2--s"><?php echo wp_kses_post( ajiwai_pictures_t( 'k24e058d1' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"aj-body"} -->
<p class="aj-body"><?php echo wp_kses_post( ajiwai_pictures_t( 'kcfafc199' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-body"} -->
<p class="aj-body"><?php echo wp_kses_post( ajiwai_pictures_t( 'k6351bd18' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-body"} -->
<p class="aj-body"><?php echo wp_kses_post( ajiwai_pictures_t( 'kb82340bf' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-body"} -->
<p class="aj-body"><?php echo wp_kses_post( ajiwai_pictures_t( 'k238ea725' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
