<?php
/**
 * Title: Front: two pipe-linked service cards
 * Slug: ondo-partners/front-services
 * Categories: ondo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Pale band with a centred hairline section word, then two white cards: a 2.4:1 photograph, a centred steel title, a 1px steel rule, text, a nowrap price and a row of pipe-separated links; an outline button below.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"on-sec on-sec--pale on-services","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull on-sec on-sec--pale on-services"><!-- wp:group {"className":"on-in on-in--1000","layout":{"type":"default"}} -->
<div class="wp-block-group on-in on-in--1000"><!-- wp:group {"className":"on-head","layout":{"type":"default"}} -->
<div class="wp-block-group on-head"><!-- wp:heading {"level":2,"className":"on-word sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading on-word sp-reveal sp-reveal--up"><?php echo esc_html( ondo_partners_t( 'svc_word' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"on-sub"} -->
<p class="on-sub"><?php echo esc_html( ondo_partners_t( 'svc_sub' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-center"} -->
<p class="on-center"><?php echo esc_html( ondo_partners_t( 'svc_line' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group on-cards sp-stagger"><!-- wp:group {"className":"on-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group on-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"on-card__img"} -->
<figure class="wp-block-image size-large on-card__img"><img src="<?php echo ondo_partners_img( 'img-05.webp' ); ?>" alt="<?php echo ondo_partners_a( 'alt_img05' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"on-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group on-card__body"><!-- wp:heading {"level":3,"className":"on-card__t"} -->
<h3 class="wp-block-heading on-card__t"><?php echo esc_html( ondo_partners_t( 'svc1_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:separator {"className":"on-card__rule is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity on-card__rule is-style-wide"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"on-card__p"} -->
<p class="on-card__p"><?php echo esc_html( ondo_partners_t( 'svc1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-card__price"} -->
<p class="on-card__price"><?php echo esc_html( ondo_partners_t( 'svc1_price' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-pipes"} -->
<p class="on-pipes"><a href="/services/#review"><?php echo esc_html( ondo_partners_t( 'pipe_scope' ) ); ?></a><a href="/approach/#weeks"><?php echo esc_html( ondo_partners_t( 'pipe_weeks' ) ); ?></a><a href="/fees/"><?php echo esc_html( ondo_partners_t( 'nav_fees' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group on-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"on-card__img"} -->
<figure class="wp-block-image size-large on-card__img"><img src="<?php echo ondo_partners_img( 'img-06.webp' ); ?>" alt="<?php echo ondo_partners_a( 'alt_img06' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"on-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group on-card__body"><!-- wp:heading {"level":3,"className":"on-card__t"} -->
<h3 class="wp-block-heading on-card__t"><?php echo esc_html( ondo_partners_t( 'svc2_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:separator {"className":"on-card__rule is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity on-card__rule is-style-wide"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"on-card__p"} -->
<p class="on-card__p"><?php echo esc_html( ondo_partners_t( 'svc2_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-card__price"} -->
<p class="on-card__price"><?php echo esc_html( ondo_partners_t( 'svc2_price' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-pipes"} -->
<p class="on-pipes"><a href="/ledger/#method"><?php echo esc_html( ondo_partners_t( 'pipe_method' ) ); ?></a><a href="/ledger/#sample"><?php echo esc_html( ondo_partners_t( 'pipe_sample' ) ); ?></a><a href="/fees/"><?php echo esc_html( ondo_partners_t( 'nav_fees' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"on-btns on-btns--center"} -->
<div class="wp-block-buttons on-btns on-btns--center"><!-- wp:button {"className":"on-btn is-style-outline"} -->
<div class="wp-block-button on-btn is-style-outline"><a class="wp-block-button__link wp-element-button" href="/services/"><?php echo esc_html( ondo_partners_t( 'svc_all' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
