<?php
/**
 * Title: Front: notice feed
 * Slug: rinsho-society/front-notices
 * Categories: rinsho-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: The core of the page: a pinned notice card with a photograph and five ruled rows, each with a number, date, category chip, title, summary and PDF chip.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rs-notices","layout":{"type":"default"},"anchor":"notices"} -->
<section id="notices" class="wp-block-group alignfull rs-notices"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:group {"className":"rs-sechead","layout":{"type":"default"}} -->
<div class="wp-block-group rs-sechead"><!-- wp:heading {"className":"rs-h2"} -->
<h2 class="wp-block-heading rs-h2"><?php echo wp_kses_post( rinsho_society_t( 'kd254861f' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"rs-sechead__links","layout":{"type":"default"}} -->
<div class="wp-block-group rs-sechead__links"><!-- wp:paragraph {"className":"rs-link rs-link--strong"} -->
<p class="rs-link rs-link--strong"><a href="/notices/"><?php echo wp_kses_post( rinsho_society_t( 'kbbca9e07' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-cats"} -->
<p class="rs-cats"><a href="/category/monitoring/"><?php echo wp_kses_post( rinsho_society_t( 'k423e555c' ) ); ?></a> · <a href="/category/consent/"><?php echo wp_kses_post( rinsho_society_t( 'k1bbdf136' ) ); ?></a> · <a href="/category/data/"><?php echo wp_kses_post( rinsho_society_t( 'kf6068daa' ) ); ?></a> · <a href="/category/safety/"><?php echo wp_kses_post( rinsho_society_t( 'k6472ce41' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-pinned sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-pinned sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"rs-pinned__img"} -->
<figure class="wp-block-image size-full rs-pinned__img"><img src="<?php echo rinsho_society_img( 'notice-reading.webp' ); ?>" alt="<?php echo esc_attr( 'A woman at a site desk reads a stapled printed document.' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"rs-pinned__text","layout":{"type":"default"}} -->
<div class="wp-block-group rs-pinned__text"><!-- wp:paragraph {"className":"rs-num rs-num--big"} -->
<p class="rs-num rs-num--big"><?php echo wp_kses_post( rinsho_society_t( 'k465800a0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"rs-pinned__meta","layout":{"type":"default"}} -->
<div class="wp-block-group rs-pinned__meta"><!-- wp:paragraph {"className":"rs-date"} -->
<p class="rs-date"><?php echo wp_kses_post( rinsho_society_t( 'k5330bbf9' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-chip"} -->
<p class="rs-chip"><?php echo wp_kses_post( rinsho_society_t( 'k423e555c' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-chip rs-chip--solid"} -->
<p class="rs-chip rs-chip--solid"><?php echo wp_kses_post( rinsho_society_t( 'k3c5e891b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:heading {"className":"rs-pinned__title"} -->
<h2 class="wp-block-heading rs-pinned__title"><a href="/risk-based-monitoring-site-visits/"><?php echo wp_kses_post( rinsho_society_t( 'k8a17a349' ) ); ?></a></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-summary"} -->
<p class="rs-summary"><?php echo wp_kses_post( rinsho_society_t( 'k5c4da810' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"rs-pinned__links","layout":{"type":"default"}} -->
<div class="wp-block-group rs-pinned__links"><!-- wp:paragraph {"className":"rs-pdf"} -->
<p class="rs-pdf"><?php echo wp_kses_post( rinsho_society_t( 'kfc724819' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-link"} -->
<p class="rs-link"><a href="/risk-based-monitoring-site-visits/"><?php echo wp_kses_post( rinsho_society_t( 'k2810d808' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-link"} -->
<p class="rs-link"><a href="/risk-based-monitoring-site-visits/#pdf"><?php echo wp_kses_post( rinsho_society_t( 'k1c5f31dd' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-rows sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group rs-rows sp-stagger"><!-- wp:group {"className":"rs-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row sp-reveal sp-reveal--up"><!-- wp:group {"className":"rs-row__num","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__num"><!-- wp:paragraph {"className":"rs-num"} -->
<p class="rs-num"><?php echo wp_kses_post( rinsho_society_t( 'k0bf55254' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-date"} -->
<p class="rs-date"><?php echo wp_kses_post( rinsho_society_t( 'k4bf8d70c' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__main","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__main"><!-- wp:paragraph {"className":"rs-chip"} -->
<p class="rs-chip"><?php echo wp_kses_post( rinsho_society_t( 'k1bbdf136' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"rs-row__title"} -->
<h3 class="wp-block-heading rs-row__title"><a href="/electronic-consent-identity-checks/"><?php echo wp_kses_post( rinsho_society_t( 'k96cad116' ) ); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-summary"} -->
<p class="rs-summary"><?php echo wp_kses_post( rinsho_society_t( 'kfe2a3a0f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__side","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__side"><!-- wp:paragraph {"className":"rs-pdf"} -->
<p class="rs-pdf"><?php echo wp_kses_post( rinsho_society_t( 'k34925d19' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-link"} -->
<p class="rs-link"><a href="/electronic-consent-identity-checks/"><?php echo wp_kses_post( rinsho_society_t( 'k616a9b46' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row sp-reveal sp-reveal--up"><!-- wp:group {"className":"rs-row__num","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__num"><!-- wp:paragraph {"className":"rs-num"} -->
<p class="rs-num"><?php echo wp_kses_post( rinsho_society_t( 'ka1df0c52' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-date"} -->
<p class="rs-date"><?php echo wp_kses_post( rinsho_society_t( 'k9d0f7562' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__main","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__main"><!-- wp:paragraph {"className":"rs-chip"} -->
<p class="rs-chip"><?php echo wp_kses_post( rinsho_society_t( 'kf6068daa' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"rs-row__title"} -->
<h3 class="wp-block-heading rs-row__title"><a href="/source-data-after-migration/"><?php echo wp_kses_post( rinsho_society_t( 'ka8b450ad' ) ); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-summary"} -->
<p class="rs-summary"><?php echo wp_kses_post( rinsho_society_t( 'k4335d7a8' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__side","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__side"><!-- wp:paragraph {"className":"rs-pdf"} -->
<p class="rs-pdf"><?php echo wp_kses_post( rinsho_society_t( 'k15da6f54' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-link"} -->
<p class="rs-link"><a href="/source-data-after-migration/"><?php echo wp_kses_post( rinsho_society_t( 'k616a9b46' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row sp-reveal sp-reveal--up"><!-- wp:group {"className":"rs-row__num","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__num"><!-- wp:paragraph {"className":"rs-num"} -->
<p class="rs-num"><?php echo wp_kses_post( rinsho_society_t( 'kdd710f7c' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-date"} -->
<p class="rs-date"><?php echo wp_kses_post( rinsho_society_t( 'kbf189d6c' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__main","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__main"><!-- wp:paragraph {"className":"rs-chip"} -->
<p class="rs-chip"><?php echo wp_kses_post( rinsho_society_t( 'k6472ce41' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"rs-row__title"} -->
<h3 class="wp-block-heading rs-row__title"><a href="/reporting-timelines-one-page/"><?php echo wp_kses_post( rinsho_society_t( 'kd94efc52' ) ); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-summary"} -->
<p class="rs-summary"><?php echo wp_kses_post( rinsho_society_t( 'k988d2b7b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__side","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__side"><!-- wp:paragraph {"className":"rs-pdf"} -->
<p class="rs-pdf"><?php echo wp_kses_post( rinsho_society_t( 'k70b35b29' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-link"} -->
<p class="rs-link"><a href="/reporting-timelines-one-page/"><?php echo wp_kses_post( rinsho_society_t( 'k616a9b46' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row sp-reveal sp-reveal--up"><!-- wp:group {"className":"rs-row__num","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__num"><!-- wp:paragraph {"className":"rs-num"} -->
<p class="rs-num"><?php echo wp_kses_post( rinsho_society_t( 'kfa75c89c' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-date"} -->
<p class="rs-date"><?php echo wp_kses_post( rinsho_society_t( 'kd49287d4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__main","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__main"><!-- wp:paragraph {"className":"rs-chip"} -->
<p class="rs-chip"><?php echo wp_kses_post( rinsho_society_t( 'k7ea002e2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"rs-row__title"} -->
<h3 class="wp-block-heading rs-row__title"><a href="/congress-2027-call-for-cases/"><?php echo wp_kses_post( rinsho_society_t( 'k84bdb37a' ) ); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-summary"} -->
<p class="rs-summary"><?php echo wp_kses_post( rinsho_society_t( 'keb558a39' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__side","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__side"><!-- wp:paragraph {"className":"rs-pdf"} -->
<p class="rs-pdf"><?php echo wp_kses_post( rinsho_society_t( 'k2368684b' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-link"} -->
<p class="rs-link"><a href="/congress-2027-call-for-cases/"><?php echo wp_kses_post( rinsho_society_t( 'k616a9b46' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row sp-reveal sp-reveal--up"><!-- wp:group {"className":"rs-row__num","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__num"><!-- wp:paragraph {"className":"rs-num"} -->
<p class="rs-num"><?php echo wp_kses_post( rinsho_society_t( 'k8194d76d' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-date"} -->
<p class="rs-date"><?php echo wp_kses_post( rinsho_society_t( 'k25ead732' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__main","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__main"><!-- wp:paragraph {"className":"rs-chip"} -->
<p class="rs-chip"><?php echo wp_kses_post( rinsho_society_t( 'kcf270e40' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"rs-row__title"} -->
<h3 class="wp-block-heading rs-row__title"><a href="/essential-documents-refresher/"><?php echo wp_kses_post( rinsho_society_t( 'k8ea01d2d' ) ); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-summary"} -->
<p class="rs-summary"><?php echo wp_kses_post( rinsho_society_t( 'kc551efd4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__side","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__side"><!-- wp:paragraph {"className":"rs-pdf"} -->
<p class="rs-pdf"><?php echo wp_kses_post( rinsho_society_t( 'k13e36348' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-link"} -->
<p class="rs-link"><a href="/essential-documents-refresher/"><?php echo wp_kses_post( rinsho_society_t( 'k616a9b46' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
