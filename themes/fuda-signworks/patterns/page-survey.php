<?php
/**
 * Title: Page: Survey visit
 * Slug: fuda-signworks/page-survey
 * Categories: fuda-signworks
 * Keywords: signage, survey, visit
 * Viewport Width: 1440
 * Inserter: no
 * Description: Survey visit: the half day in detail, hour rows, three tiles and the checklist.
 */
?>
<!-- wp:group {"className":"fs-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-phead"><!-- wp:group {"className":"fs-in fs-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-phead__grid"><!-- wp:group {"className":"fs-phead__text","layout":{"type":"default"}} -->
<div class="wp-block-group fs-phead__text"><!-- wp:paragraph {"className":"fs-eyebrow"} -->
<p class="fs-eyebrow"><?php echo esc_html( fuda_signworks_t( 'survey_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<h1 class="wp-block-heading fs-h1 fs-h1--head"><?php echo esc_html( fuda_signworks_t( 'survey_h1a' ) ); ?><span class="fs-circle"><?php echo esc_html( fuda_signworks_t( 'survey_h1b' ) ); ?><?php echo fuda_signworks_icon( 'ellipse' ); ?></span><?php echo esc_html( fuda_signworks_t( 'survey_h1c' ) ); ?></h1>
<!-- /wp:html --><!-- wp:paragraph {"className":"fs-lead"} -->
<p class="fs-lead"><?php echo esc_html( fuda_signworks_t( 'survey_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"fs-phead__btn"} -->
<div class="wp-block-buttons fs-phead__btn"><!-- wp:button {"className":"fs-btn fs-btn--arrow"} -->
<div class="wp-block-button fs-btn fs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo fuda_signworks_url( '/contact/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'cta_request' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-card fs-phead__card","layout":{"type":"default"}} -->
<div class="wp-block-group fs-card fs-phead__card"><!-- wp:html -->
<figure class="fs-phead__photo"><img src="<?php echo fuda_signworks_img( 'p14.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p14' ); ?>" width="1500" height="1200" fetchpriority="high"/></figure>
<div class="fs-strip fs-strip--static"><div class="fs-strip__row"><p class="fs-strip__meta"><span><?php echo esc_html( fuda_signworks_t( 'survey_label' ) ); ?></span></p></div><p class="fs-strip__cap"><?php echo esc_html( fuda_signworks_t( 'survey_cap' ) ); ?></p><div class="fs-strip__track" aria-hidden="true"><span></span></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-split","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-sec fs-split"><!-- wp:group {"className":"fs-in fs-split__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-split__grid"><!-- wp:group {"className":"fs-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__h"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:html -->
<?php echo fuda_signworks_icon( 'flourish' ); ?>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'survey_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__b"><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'survey_s1_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-rows fs-rows--hours","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-sec fs-rows fs-rows--hours"><!-- wp:group {"className":"fs-in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'survey_r2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-rows__list","layout":{"type":"default"}} -->
<div class="wp-block-group fs-rows__list"><!-- wp:group {"className":"fs-hrow fs-hrow--2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-hrow fs-hrow--2 sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-hrow__t"} -->
<p class="fs-hrow__t"><?php echo esc_html( fuda_signworks_t( 'survey_r2_1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-hrow__do"} -->
<p class="fs-hrow__do"><?php echo esc_html( fuda_signworks_t( 'survey_r2_1_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-hrow fs-hrow--2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-hrow fs-hrow--2 sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-hrow__t"} -->
<p class="fs-hrow__t"><?php echo esc_html( fuda_signworks_t( 'survey_r2_2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-hrow__do"} -->
<p class="fs-hrow__do"><?php echo esc_html( fuda_signworks_t( 'survey_r2_2_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-hrow fs-hrow--2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-hrow fs-hrow--2 sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-hrow__t"} -->
<p class="fs-hrow__t"><?php echo esc_html( fuda_signworks_t( 'survey_r2_3_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-hrow__do"} -->
<p class="fs-hrow__do"><?php echo esc_html( fuda_signworks_t( 'survey_r2_3_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-hrow fs-hrow--2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-hrow fs-hrow--2 sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-hrow__t"} -->
<p class="fs-hrow__t"><?php echo esc_html( fuda_signworks_t( 'survey_r2_4_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-hrow__do"} -->
<p class="fs-hrow__do"><?php echo esc_html( fuda_signworks_t( 'survey_r2_4_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-hrow fs-hrow--2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-hrow fs-hrow--2 sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-hrow__t"} -->
<p class="fs-hrow__t"><?php echo esc_html( fuda_signworks_t( 'survey_r2_5_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-hrow__do"} -->
<p class="fs-hrow__do"><?php echo esc_html( fuda_signworks_t( 'survey_r2_5_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-hrow fs-hrow--2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-hrow fs-hrow--2 sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-hrow__t"} -->
<p class="fs-hrow__t"><?php echo esc_html( fuda_signworks_t( 'survey_r2_6_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-hrow__do"} -->
<p class="fs-hrow__do"><?php echo esc_html( fuda_signworks_t( 'survey_r2_6_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-tilesec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-tilesec"><!-- wp:group {"className":"fs-tiles sp-stagger","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fs-tiles sp-stagger"><!-- wp:group {"className":"fs-tile fs-tile--1 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--1 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p02.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p02' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'survey_t1_c' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'survey_t1_t' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?><a class="fs-tile__link" href="<?php echo fuda_signworks_url( '/sites/' ); ?>" aria-label="<?php echo fuda_signworks_a( 'survey_t1_t' ); ?>"></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-tile fs-tile--2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--2 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p04.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'survey_t2_c' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'survey_t2_t' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?><a class="fs-tile__link" href="<?php echo fuda_signworks_url( '/sites/' ); ?>" aria-label="<?php echo fuda_signworks_a( 'survey_t2_t' ); ?>"></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-tile fs-tile--3 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-tile fs-tile--3 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo fuda_signworks_img( 'p07.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<span class="fs-tile__scrim" aria-hidden="true"></span><div class="fs-tile__cap"><span class="fs-tile__cat"><?php echo esc_html( fuda_signworks_t( 'survey_t3_c' ) ); ?></span><span class="fs-tile__title"><?php echo esc_html( fuda_signworks_t( 'survey_t3_t' ) ); ?></span></div><?php echo fuda_signworks_icon( 'arrow' ); ?><a class="fs-tile__link" href="<?php echo fuda_signworks_url( '/sites/' ); ?>" aria-label="<?php echo fuda_signworks_a( 'survey_t3_t' ); ?>"></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"fs-sec fs-split","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-sec fs-split"><!-- wp:group {"className":"fs-in fs-split__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-split__grid"><!-- wp:group {"className":"fs-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__h"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'survey_s3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group fs-split__b"><!-- wp:paragraph {"className":"fs-p"} -->
<p class="fs-p"><?php echo esc_html( fuda_signworks_t( 'survey_s3_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"fs-check__list"} -->
<ul class="wp-block-list fs-check__list"><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit4' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit5' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit6' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit7' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit8' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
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
