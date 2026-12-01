<?php
/**
 * Title: Page: Sites
 * Slug: fuda-signworks/page-sites
 * Categories: fuda-signworks
 * Keywords: signage, sites, hospital, school, retail
 * Viewport Width: 1440
 * Inserter: no
 * Description: Sites: three flush tiles, then a story and a facts line for each building.
 */
?>
<!-- wp:group {"className":"fs-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-phead"><!-- wp:group {"className":"fs-in fs-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-phead__grid"><!-- wp:group {"className":"fs-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group fs-phead__text"><!-- wp:paragraph {"className":"fs-eyebrow"} -->
<p class="fs-eyebrow"><?php echo esc_html( fuda_signworks_t( 'sites_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<h1 class="wp-block-heading fs-h1 fs-h1--head"><?php echo esc_html( fuda_signworks_t( 'sites_h1a' ) ); ?><span class="fs-circle"><?php echo esc_html( fuda_signworks_t( 'sites_h1b' ) ); ?><?php echo fuda_signworks_icon( 'ellipse' ); ?></span><?php echo esc_html( fuda_signworks_t( 'sites_h1c' ) ); ?></h1>
<!-- /wp:html --><!-- wp:paragraph {"className":"fs-lead"} -->
<p class="fs-lead"><?php echo esc_html( fuda_signworks_t( 'sites_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"fs-phead__btn"} -->
<div class="wp-block-buttons fs-phead__btn"><!-- wp:button {"className":"fs-btn fs-btn--arrow"} -->
<div class="wp-block-button fs-btn fs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo fuda_signworks_url( '/contact/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'cta_request' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-card fs-phead__card","layout":{"type":"default"}} -->
<div class="wp-block-group fs-card fs-phead__card"><!-- wp:html -->
<figure class="fs-phead__photo"><img src="<?php echo fuda_signworks_img( 'p07.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p07' ); ?>" width="1500" height="1200" fetchpriority="high"/></figure>
<div class="fs-strip fs-strip--static"><div class="fs-strip__row"><p class="fs-strip__meta"><span><?php echo esc_html( fuda_signworks_t( 'sites_label' ) ); ?></span></p></div><p class="fs-strip__cap"><?php echo esc_html( fuda_signworks_t( 'sites_cap' ) ); ?></p><div class="fs-strip__track" aria-hidden="true"><span></span></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-tilesec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-tilesec"><!-- wp:group {"className":"fs-tiles sp-stagger","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fs-tiles sp-stagger"><!-- wp:group {"className":"fs-tile fs-tile--1 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--1 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p08.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p08' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'site1_cat' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'site1_title' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?><a class="fs-tile__link" href="#hospital" aria-label="<?php echo fuda_signworks_a( 'site1_title' ); ?>"></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-tile fs-tile--2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--2 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p09.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p09' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'site2_cat' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'site2_title' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?><a class="fs-tile__link" href="#school" aria-label="<?php echo fuda_signworks_a( 'site2_title' ); ?>"></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-tile fs-tile--3 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--3 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p10.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p10' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'site3_cat' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'site3_title' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?><a class="fs-tile__link" href="#retail" aria-label="<?php echo fuda_signworks_a( 'site3_title' ); ?>"></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-split fs-case","tagName":"section","align":"full","anchor":"hospital","layout":{"type":"default"}} -->
<section id="hospital" class="wp-block-group alignfull fs-sec fs-split fs-case"><!-- wp:group {"className":"fs-in fs-split__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-split__grid"><!-- wp:group {"className":"fs-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__h"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:html -->
<?php echo fuda_signworks_icon( 'flourish' ); ?>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'sites_c1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"fs-facts"} -->
<p class="fs-facts"><?php echo esc_html( fuda_signworks_t( 'sites_c1_f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__b"><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'sites_c1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'sites_c1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-split fs-case","tagName":"section","align":"full","anchor":"school","layout":{"type":"default"}} -->
<section id="school" class="wp-block-group alignfull fs-sec fs-split fs-case"><!-- wp:group {"className":"fs-in fs-split__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-split__grid"><!-- wp:group {"className":"fs-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__h"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'sites_c2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"fs-facts"} -->
<p class="fs-facts"><?php echo esc_html( fuda_signworks_t( 'sites_c2_f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__b"><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'sites_c2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'sites_c2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-split fs-case","tagName":"section","align":"full","anchor":"retail","layout":{"type":"default"}} -->
<section id="retail" class="wp-block-group alignfull fs-sec fs-split fs-case"><!-- wp:group {"className":"fs-in fs-split__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-split__grid"><!-- wp:group {"className":"fs-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__h"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'sites_c3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"fs-facts"} -->
<p class="fs-facts"><?php echo esc_html( fuda_signworks_t( 'sites_c3_f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__b"><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'sites_c3_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'sites_c3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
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
