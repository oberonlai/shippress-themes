<?php
/**
 * Title: Page: Services and prices
 * Slug: fuda-signworks/page-services
 * Categories: fuda-signworks
 * Keywords: signage, services, prices
 * Viewport Width: 1440
 * Inserter: no
 * Description: Services: three sign families, then the full price list as a table that stacks on phones.
 */
?>
<!-- wp:group {"className":"fs-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-phead"><!-- wp:group {"className":"fs-in fs-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-phead__grid"><!-- wp:group {"className":"fs-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group fs-phead__text"><!-- wp:paragraph {"className":"fs-eyebrow"} -->
<p class="fs-eyebrow"><?php echo esc_html( fuda_signworks_t( 'services_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<h1 class="wp-block-heading fs-h1 fs-h1--head"><?php echo esc_html( fuda_signworks_t( 'services_h1a' ) ); ?><span class="fs-circle"><?php echo esc_html( fuda_signworks_t( 'services_h1b' ) ); ?><?php echo fuda_signworks_icon( 'ellipse' ); ?></span><?php echo esc_html( fuda_signworks_t( 'services_h1c' ) ); ?></h1>
<!-- /wp:html --><!-- wp:paragraph {"className":"fs-lead"} -->
<p class="fs-lead"><?php echo esc_html( fuda_signworks_t( 'services_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"fs-phead__btn"} -->
<div class="wp-block-buttons fs-phead__btn"><!-- wp:button {"className":"fs-btn fs-btn--arrow"} -->
<div class="wp-block-button fs-btn fs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo fuda_signworks_url( '/contact/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'cta_request' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-card fs-phead__card","layout":{"type":"default"}} -->
<div class="wp-block-group fs-card fs-phead__card"><!-- wp:html -->
<figure class="fs-phead__photo"><img src="<?php echo fuda_signworks_img( 'p05.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p05' ); ?>" width="1500" height="1200" fetchpriority="high"/></figure>
<div class="fs-strip fs-strip--static"><div class="fs-strip__row"><p class="fs-strip__meta"><span><?php echo esc_html( fuda_signworks_t( 'services_label' ) ); ?></span></p></div><p class="fs-strip__cap"><?php echo esc_html( fuda_signworks_t( 'services_cap' ) ); ?></p><div class="fs-strip__track" aria-hidden="true"><span></span></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-tilesec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-tilesec"><!-- wp:group {"className":"fs-tiles sp-stagger","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fs-tiles sp-stagger"><!-- wp:group {"className":"fs-tile fs-tile--1 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--1 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p12.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p12' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'services_t1_c' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'services_t1_t' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?><a class="fs-tile__link" href="#plates" aria-label="<?php echo fuda_signworks_a( 'services_t1_t' ); ?>"></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-tile fs-tile--2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--2 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p17.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p17' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'services_t2_c' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'services_t2_t' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?><a class="fs-tile__link" href="#fascia" aria-label="<?php echo fuda_signworks_a( 'services_t2_t' ); ?>"></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-tile fs-tile--3 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--3 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p18.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p18' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'services_t3_c' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'services_t3_t' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?><a class="fs-tile__link" href="#tactile" aria-label="<?php echo fuda_signworks_a( 'services_t3_t' ); ?>"></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-split fs-case","tagName":"section","align":"full","anchor":"plates","layout":{"type":"default"}} -->
<section id="plates" class="wp-block-group alignfull fs-sec fs-split fs-case"><!-- wp:group {"className":"fs-in fs-split__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-split__grid"><!-- wp:group {"className":"fs-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__h"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:html -->
<?php echo fuda_signworks_icon( 'flourish' ); ?>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'services_f1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__b"><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'services_f1_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-split fs-case","tagName":"section","align":"full","anchor":"fascia","layout":{"type":"default"}} -->
<section id="fascia" class="wp-block-group alignfull fs-sec fs-split fs-case"><!-- wp:group {"className":"fs-in fs-split__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-split__grid"><!-- wp:group {"className":"fs-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__h"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'services_f2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__b"><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'services_f2_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-split fs-case","tagName":"section","align":"full","anchor":"tactile","layout":{"type":"default"}} -->
<section id="tactile" class="wp-block-group alignfull fs-sec fs-split fs-case"><!-- wp:group {"className":"fs-in fs-split__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-split__grid"><!-- wp:group {"className":"fs-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__h"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'services_f3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__b"><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'services_f3_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-pricesec","tagName":"section","align":"full","anchor":"prices","layout":{"type":"default"}} -->
<section id="prices" class="wp-block-group alignfull fs-sec fs-pricesec"><!-- wp:group {"className":"fs-in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'price_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:table {"className":"fs-price","hasFixedLayout":true} -->
<figure class="wp-block-table fs-price"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( fuda_signworks_t( 'price_th1' ) ); ?></th><th><?php echo esc_html( fuda_signworks_t( 'price_th2' ) ); ?></th><th class="fs-price__amt"><?php echo esc_html( fuda_signworks_t( 'price_th3' ) ); ?></th></tr></thead><tbody><tr><td class="fs-price__item"><?php echo esc_html( fuda_signworks_t( 'price1_a' ) ); ?></td><td class="fs-price__note"><?php echo esc_html( fuda_signworks_t( 'price1_b' ) ); ?></td><td class="fs-price__amt"><?php echo esc_html( fuda_signworks_t( 'price1_c' ) ); ?></td></tr><tr><td class="fs-price__item"><?php echo esc_html( fuda_signworks_t( 'price2_a' ) ); ?></td><td class="fs-price__note"><?php echo esc_html( fuda_signworks_t( 'price2_b' ) ); ?></td><td class="fs-price__amt"><?php echo esc_html( fuda_signworks_t( 'price2_c' ) ); ?></td></tr><tr><td class="fs-price__item"><?php echo esc_html( fuda_signworks_t( 'price3_a' ) ); ?></td><td class="fs-price__note"><?php echo esc_html( fuda_signworks_t( 'price3_b' ) ); ?></td><td class="fs-price__amt"><?php echo esc_html( fuda_signworks_t( 'price3_c' ) ); ?></td></tr><tr><td class="fs-price__item"><?php echo esc_html( fuda_signworks_t( 'price4_a' ) ); ?></td><td class="fs-price__note"><?php echo esc_html( fuda_signworks_t( 'price4_b' ) ); ?></td><td class="fs-price__amt"><?php echo esc_html( fuda_signworks_t( 'price4_c' ) ); ?></td></tr><tr><td class="fs-price__item"><?php echo esc_html( fuda_signworks_t( 'price5_a' ) ); ?></td><td class="fs-price__note"><?php echo esc_html( fuda_signworks_t( 'price5_b' ) ); ?></td><td class="fs-price__amt"><?php echo esc_html( fuda_signworks_t( 'price5_c' ) ); ?></td></tr><tr><td class="fs-price__item"><?php echo esc_html( fuda_signworks_t( 'price6_a' ) ); ?></td><td class="fs-price__note"><?php echo esc_html( fuda_signworks_t( 'price6_b' ) ); ?></td><td class="fs-price__amt"><?php echo esc_html( fuda_signworks_t( 'price6_c' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:paragraph {"className":"fs-pricenote"} -->
<p class="fs-pricenote"><?php echo esc_html( fuda_signworks_t( 'price_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-close","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-sec fs-close"><!-- wp:group {"className":"fs-in fs-close__in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-close__in"><!-- wp:paragraph {"className":"fs-close__p"} -->
<p class="fs-close__p"><?php echo esc_html( fuda_signworks_t( 'close_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"fs-btn fs-btn--arrow"} -->
<div class="wp-block-button fs-btn fs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo fuda_signworks_url( '/contact/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'cta_request' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
