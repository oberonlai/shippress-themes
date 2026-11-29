<?php
/**
 * Title: Home: strip hero with frosted card shelf
 * Slug: keisan-actuaries/front-hero
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, hero
 * Viewport Width: 1440
 * Description: Framed photo strip on the right with the headline, lead and request button beside it, and a shelf of three frosted cards docked on the lower edge of the photo.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"top","className":"kz-hero","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull kz-hero"><!-- wp:group {"className":"kz-hero__in","layout":{"type":"default"}} -->
<div class="wp-block-group kz-hero__in"><!-- wp:group {"className":"kz-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group kz-hero__grid"><!-- wp:group {"className":"kz-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group kz-hero__text"><!-- wp:paragraph {"className":"kz-eyebrow"} -->
<p class="kz-eyebrow"><?php echo esc_html( keisan_actuaries_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"kz-h1"} -->
<h1 class="wp-block-heading kz-h1"><?php echo esc_html( keisan_actuaries_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-lead"} -->
<p class="kz-lead"><?php echo esc_html( keisan_actuaries_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"kz-hero__btns"} -->
<div class="wp-block-buttons kz-hero__btns">
<!-- wp:button {"className":"kz-btn kz-btn--chev"} -->
<div class="wp-block-button kz-btn kz-btn--chev"><a class="wp-block-button__link wp-element-button" href="<?php echo keisan_actuaries_url( '/request-a-brief/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'cta' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kz-hero__photo sp-parallax"} -->
<figure class="wp-block-image size-full kz-hero__photo sp-parallax"><img src="<?php echo keisan_actuaries_img( 'hero-table.webp' ); ?>" alt="<?php echo esc_attr( keisan_actuaries_t( 'alt_hero' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-shelf","layout":{"type":"default"}} -->
<div class="wp-block-group kz-shelf"><!-- wp:group {"className":"kz-frost","layout":{"type":"default"}} -->
<div class="wp-block-group kz-frost"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kz-frost__thumb"} -->
<figure class="wp-block-image size-full kz-frost__thumb"><img src="<?php echo keisan_actuaries_img( 'card-rate-table.webp' ); ?>" alt="<?php echo esc_attr( keisan_actuaries_t( 'alt_card1' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kz-frost__body","layout":{"type":"default"}} -->
<div class="wp-block-group kz-frost__body"><!-- wp:heading {"level":3,"className":"kz-frost__t"} -->
<h3 class="wp-block-heading kz-frost__t"><?php echo esc_html( keisan_actuaries_t( 'card1_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-frost__p"} -->
<p class="kz-frost__p"><?php echo esc_html( keisan_actuaries_t( 'card1_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-frost__more"} -->
<p class="kz-frost__more"><a href="<?php echo keisan_actuaries_url( '/engagements/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'card_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-frost","layout":{"type":"default"}} -->
<div class="wp-block-group kz-frost"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kz-frost__thumb"} -->
<figure class="wp-block-image size-full kz-frost__thumb"><img src="<?php echo keisan_actuaries_img( 'card-reports.webp' ); ?>" alt="<?php echo esc_attr( keisan_actuaries_t( 'alt_card2' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kz-frost__body","layout":{"type":"default"}} -->
<div class="wp-block-group kz-frost__body"><!-- wp:heading {"level":3,"className":"kz-frost__t"} -->
<h3 class="wp-block-heading kz-frost__t"><?php echo esc_html( keisan_actuaries_t( 'card2_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-frost__p"} -->
<p class="kz-frost__p"><?php echo esc_html( keisan_actuaries_t( 'card2_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-frost__more"} -->
<p class="kz-frost__more"><a href="<?php echo keisan_actuaries_url( '/engagements/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'card_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-frost","layout":{"type":"default"}} -->
<div class="wp-block-group kz-frost"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kz-frost__thumb"} -->
<figure class="wp-block-image size-full kz-frost__thumb"><img src="<?php echo keisan_actuaries_img( 'card-chart.webp' ); ?>" alt="<?php echo esc_attr( keisan_actuaries_t( 'alt_card3' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kz-frost__body","layout":{"type":"default"}} -->
<div class="wp-block-group kz-frost__body"><!-- wp:heading {"level":3,"className":"kz-frost__t"} -->
<h3 class="wp-block-heading kz-frost__t"><?php echo esc_html( keisan_actuaries_t( 'card3_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-frost__p"} -->
<p class="kz-frost__p"><?php echo esc_html( keisan_actuaries_t( 'card3_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-frost__more"} -->
<p class="kz-frost__more"><a href="<?php echo keisan_actuaries_url( '/fees/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'card_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<p class="kz-dots" aria-hidden="true"><i class="is-on"></i><i></i><i></i></p>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
