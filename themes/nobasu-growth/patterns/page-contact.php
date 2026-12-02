<?php
/**
 * Title: Page: Send a store brief
 * Slug: nobasu-growth/page-contact
 * Categories: nobasu-growth
 * Keywords: landing, audit
 * Viewport Width: 1440
 * Description: Contact page: photo head window, what a good brief says, contact rows, the contact form slot with a mailto fallback and directions.
 */
?>
<!-- wp:group {"className":"nb-ph","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-ph"><!-- wp:group {"className":"nb-ph__win","layout":{"type":"default"}} -->
<div class="wp-block-group nb-ph__win"><!-- wp:group {"className":"nb-ph__text","layout":{"type":"default"}} -->
<div class="wp-block-group nb-ph__text"><!-- wp:paragraph {"className":"nb-chip nb-chip--dark"} -->
<p class="nb-chip nb-chip--dark"><?php echo esc_html( nobasu_growth_t( 'contact_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"nb-h1 nb-h1--ph"} -->
<h1 class="wp-block-heading nb-h1 nb-h1--ph"><?php echo esc_html( nobasu_growth_t( 'contact_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nb-ph__sub"} -->
<p class="nb-ph__sub"><?php echo esc_html( nobasu_growth_t( 'contact_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-ph__photo","layout":{"type":"default"}} -->
<div class="wp-block-group nb-ph__photo"><!-- wp:group {"className":"nb-ph__clip","layout":{"type":"default"}} -->
<div class="wp-block-group nb-ph__clip"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"nb-ph__img nb-ph__img--p17"} -->
<figure class="wp-block-image size-full nb-ph__img nb-ph__img--p17"><img src="<?php echo nobasu_growth_img( 'p17-desk.webp' ); ?>" alt="<?php echo nobasu_growth_a( 'alt_p17' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="nb-br nb-br--tr nb-br--ph2" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg><svg class="nb-br nb-br--br nb-br--ph2" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="nb-br nb-br--tl nb-br--ph2 nb-br--pn" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg><svg class="nb-br nb-br--bl nb-br--ph2 nb-br--pn" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg>
<!-- /wp:html --><!-- wp:paragraph {"className":"nb-tab-s nb-tab-s--ph"} -->
<p class="nb-tab-s nb-tab-s--ph"><?php echo esc_html( nobasu_growth_t( 'contact_tab' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"nb-sec nb-sec--in nb-ct1","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-sec nb-sec--in nb-ct1"><!-- wp:group {"className":"nb-in","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in"><!-- wp:group {"className":"nb-g66 nb-g66--top","layout":{"type":"default"}} -->
<div class="wp-block-group nb-g66 nb-g66--top"><!-- wp:group {"className":"nb-about__col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group nb-about__col sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"nb-h2 nb-h2--in"} -->
<h2 class="wp-block-heading nb-h2 nb-h2--in"><?php echo esc_html( nobasu_growth_t( 'ct_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nb-body"} -->
<p class="nb-body"><?php echo esc_html( nobasu_growth_t( 'ct_s1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-about__col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group nb-about__col sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"nb-h2 nb-h2--in"} -->
<h2 class="wp-block-heading nb-h2 nb-h2--in"><?php echo esc_html( nobasu_growth_t( 'ct_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nb-body"} -->
<p class="nb-body"><?php echo esc_html( nobasu_growth_t( 'ct_s2_b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"nb-crows","layout":{"type":"default"}} -->
<div class="wp-block-group nb-crows"><!-- wp:group {"className":"nb-crow","layout":{"type":"default"}} -->
<div class="wp-block-group nb-crow"><!-- wp:html -->
<dl class="nb-crow__dl"><dt><?php echo esc_html( nobasu_growth_t( 'ct_l1' ) ); ?></dt><dd><?php echo esc_html( nobasu_growth_t( 'ct_v1' ) ); ?></dd></dl>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-crow","layout":{"type":"default"}} -->
<div class="wp-block-group nb-crow"><!-- wp:html -->
<dl class="nb-crow__dl"><dt><?php echo esc_html( nobasu_growth_t( 'ct_l2' ) ); ?></dt><dd><a href="mailto:<?php echo esc_attr( nobasu_growth_t( 'email' ) ); ?>"><?php echo esc_html( nobasu_growth_t( 'email' ) ); ?></a></dd></dl>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-crow","layout":{"type":"default"}} -->
<div class="wp-block-group nb-crow"><!-- wp:html -->
<dl class="nb-crow__dl"><dt><?php echo esc_html( nobasu_growth_t( 'ct_l3' ) ); ?></dt><dd><?php echo esc_html( nobasu_growth_t( 'ct_v3' ) ); ?></dd></dl>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-crow","layout":{"type":"default"}} -->
<div class="wp-block-group nb-crow"><!-- wp:html -->
<dl class="nb-crow__dl"><dt><?php echo esc_html( nobasu_growth_t( 'ct_l4' ) ); ?></dt><dd><?php echo esc_html( nobasu_growth_t( 'ct_v4' ) ); ?></dd></dl>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-crow","layout":{"type":"default"}} -->
<div class="wp-block-group nb-crow"><!-- wp:html -->
<dl class="nb-crow__dl"><dt><?php echo esc_html( nobasu_growth_t( 'ct_l5' ) ); ?></dt><dd><?php echo esc_html( nobasu_growth_t( 'ct_v5' ) ); ?></dd></dl>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"nb-sec nb-sec--in nb-ct2 nb-sec--band","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-sec nb-sec--in nb-ct2 nb-sec--band"><!-- wp:group {"className":"nb-in","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in"><!-- wp:group {"className":"nb-formcol","layout":{"type":"default"}} -->
<div class="wp-block-group nb-formcol"><!-- wp:heading {"level":2,"className":"nb-h2 nb-h2--in"} -->
<h2 class="wp-block-heading nb-h2 nb-h2--in"><?php echo esc_html( nobasu_growth_t( 'ct_form_h' ) ); ?></h2>
<!-- /wp:heading --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"nb-btns"} -->
<div class="wp-block-buttons nb-btns"><!-- wp:button {"className":"nb-pill"} -->
<div class="wp-block-button nb-pill"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( nobasu_growth_t( 'email' ) ); ?>?subject=<?php echo rawurlencode( nobasu_growth_t( 'contact_subject' ) ); ?>"><?php echo esc_html( nobasu_growth_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"nb-note"} -->
<p class="nb-note"><?php echo esc_html( nobasu_growth_t( 'ct_reply' ) ); ?></p>
<!-- /wp:paragraph -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"nb-sec nb-sec--in nb-ct3","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nb-sec nb-sec--in nb-ct3"><!-- wp:group {"className":"nb-in","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in"><!-- wp:group {"className":"nb-about__txt nb-about__txt--narrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group nb-about__txt nb-about__txt--narrow sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"nb-h2 nb-h2--in"} -->
<h2 class="wp-block-heading nb-h2 nb-h2--in"><?php echo esc_html( nobasu_growth_t( 'ct_s3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nb-body"} -->
<p class="nb-body"><?php echo esc_html( nobasu_growth_t( 'ct_s3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->