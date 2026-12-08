<?php
/**
 * Title: Page: newsletter
 * Slug: rinsho-society/page-newsletter
 * Categories: rinsho-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: The Monday digest subscribe page with a working email form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rs-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-pagehead"><!-- wp:group {"className":"rs-pagehead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group rs-pagehead__panel"><!-- wp:paragraph {"className":"rs-eyebrow"} -->
<p class="rs-eyebrow"><?php echo wp_kses_post( rinsho_society_t( 'kffb7e666' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"rs-h1 rs-h1--inner"} -->
<h1 class="wp-block-heading rs-h1 rs-h1--inner"><?php echo wp_kses_post( rinsho_society_t( 'kf1b22e93' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-lede"} -->
<p class="rs-lede"><?php echo wp_kses_post( rinsho_society_t( 'k68ba3b46' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"rs-join","layout":{"type":"default"},"anchor":"subscribe"} -->
<section id="subscribe" class="wp-block-group alignfull rs-join"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:group {"className":"rs-joinpanel rs-joinpanel--plain","layout":{"type":"default"}} -->
<div class="wp-block-group rs-joinpanel rs-joinpanel--plain"><!-- wp:paragraph {"className":"rs-jointab rs-jointab--dock"} -->
<p class="rs-jointab rs-jointab--dock"><a class="rs-jointab__link" href="/membership/" aria-label="<?php echo esc_attr( rinsho_society_t( 'a3f8e87c5' ) ); ?>"><span class="rs-jointab__long"><?php echo wp_kses_post( rinsho_society_t( 'k3f8e87c5' ) ); ?></span><span class="rs-jointab__short" aria-hidden="true"><?php echo wp_kses_post( rinsho_society_t( 'ka286d999' ) ); ?></span><svg class="rs-arrow" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><circle cx="10" cy="10" r="8.5"/><path d="M6.5 10h7M10.5 7l3 3-3 3"/></svg></a></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"rs-h2"} -->
<h2 class="wp-block-heading rs-h2"><?php echo wp_kses_post( rinsho_society_t( 'kfd4dc7cf' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body"><?php echo wp_kses_post( rinsho_society_t( 'k613a7f61' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body"><?php echo wp_kses_post( rinsho_society_t( 'k6bf34055' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body"><?php echo wp_kses_post( rinsho_society_t( 'k1a0403fe' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"rs-digest__form","layout":{"type":"default"}} -->
<div class="wp-block-group rs-digest__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@rinsho-society.example',
	'label'   => rinsho_society_t( 'forms_email' ),
	'submit'  => rinsho_society_t( 'forms_subscribe' ),
	'notice'  => rinsho_society_t( 'forms_mail_notice' ),
	'subject' => rinsho_society_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"rs-section rs-section--ground","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-section rs-section--ground"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:group {"className":"rs-split","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split"><!-- wp:group {"className":"rs-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__head"><!-- wp:heading {"className":"rs-h2"} -->
<h2 class="wp-block-heading rs-h2"><?php echo wp_kses_post( rinsho_society_t( 'kde49446a' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-split__body sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__body sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body"><?php echo wp_kses_post( rinsho_society_t( 'kca804259' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body"><?php echo wp_kses_post( rinsho_society_t( 'k3837ab66' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body"><?php echo wp_kses_post( rinsho_society_t( 'k8412cc17' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-clock sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group rs-clock sp-stagger"><!-- wp:group {"className":"rs-clock__item sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-clock__item sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"rs-micro"} -->
<p class="rs-micro"><?php echo wp_kses_post( rinsho_society_t( 'ke247392d' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-clock__t"} -->
<p class="rs-clock__t"><?php echo wp_kses_post( rinsho_society_t( 'k6d1d9af0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-summary"} -->
<p class="rs-summary"><?php echo wp_kses_post( rinsho_society_t( 'kee4fec40' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-clock__item sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-clock__item sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"rs-micro"} -->
<p class="rs-micro"><?php echo wp_kses_post( rinsho_society_t( 'kac970b49' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-clock__t"} -->
<p class="rs-clock__t"><?php echo wp_kses_post( rinsho_society_t( 'kbaa13ee9' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-summary"} -->
<p class="rs-summary"><?php echo wp_kses_post( rinsho_society_t( 'kbfa6e3f7' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-clock__item sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-clock__item sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"rs-micro"} -->
<p class="rs-micro"><?php echo wp_kses_post( rinsho_society_t( 'kd40ce7f4' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-clock__t"} -->
<p class="rs-clock__t"><?php echo wp_kses_post( rinsho_society_t( 'k527eefc4' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-summary"} -->
<p class="rs-summary"><?php echo wp_kses_post( rinsho_society_t( 'kcc54d578' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"rs-section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rs-section"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:group {"className":"rs-split","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split"><!-- wp:group {"className":"rs-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__head"><!-- wp:heading {"className":"rs-h2"} -->
<h2 class="wp-block-heading rs-h2"><?php echo wp_kses_post( rinsho_society_t( 'kf10a5588' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-split__body sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-split__body sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body"><?php echo wp_kses_post( rinsho_society_t( 'k6acdeb28' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body"><?php echo wp_kses_post( rinsho_society_t( 'k350661c9' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body"><?php echo wp_kses_post( rinsho_society_t( 'kf704c027' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"rs-sample","layout":{"type":"default"}} -->
<div class="wp-block-group rs-sample"><!-- wp:paragraph {"className":"rs-micro"} -->
<p class="rs-micro"><?php echo wp_kses_post( rinsho_society_t( 'k160cddff' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"rs-row","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row"><!-- wp:group {"className":"rs-row__num","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__num"><!-- wp:paragraph {"className":"rs-num"} -->
<p class="rs-num"><?php echo wp_kses_post( rinsho_society_t( 'k465800a0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-date"} -->
<p class="rs-date"><?php echo wp_kses_post( rinsho_society_t( 'k5330bbf9' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__main","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__main"><!-- wp:paragraph {"className":"rs-chip"} -->
<p class="rs-chip"><?php echo wp_kses_post( rinsho_society_t( 'k423e555c' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"rs-row__title"} -->
<h3 class="wp-block-heading rs-row__title"><a href="/risk-based-monitoring-site-visits/"><?php echo wp_kses_post( rinsho_society_t( 'k8a17a349' ) ); ?></a></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-row__side","layout":{"type":"default"}} -->
<div class="wp-block-group rs-row__side"><!-- wp:paragraph {"className":"rs-pdf"} -->
<p class="rs-pdf"><?php echo wp_kses_post( rinsho_society_t( 'kfc724819' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
