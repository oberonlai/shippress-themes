<?php
/**
 * Title: Page: Contact
 * Slug: mihon-studio/page-contact
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Grid head, address and hours, how to find the studio, two emails and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-sec--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-sec--head"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:html -->
<div class="mh-strip"><figure><img src="<?php echo mihon_studio_img( 'img-15.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img15' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure><img src="<?php echo mihon_studio_img( 'img-07.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img07' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure><img src="<?php echo mihon_studio_img( 'img-05.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img05' ); ?>" width="1400" height="1050" loading="eager"/></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"mh-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead"><!-- wp:heading {"level":1,"className":"mh-h1 mh-h1--inner","fontSize":"xx-large"} -->
<h1 class="wp-block-heading mh-h1 mh-h1--inner has-xx-large-font-size"><?php echo esc_html( mihon_studio_t( 'pg_contact_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:group {"className":"mh-pagehead__side","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead__side"><!-- wp:paragraph {"className":"mh-index"} -->
<p class="mh-index">08 / 10</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-crumb"} -->
<p class="mh-crumb"><?php echo esc_html( mihon_studio_t( 'crumb_contact' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-lede","fontSize":"lead"} -->
<p class="mh-lede has-lead-font-size"><?php echo esc_html( mihon_studio_t( 'pg_contact_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","anchor":"address","align":"full","className":"mh-sec mh-sec--inner","layout":{"type":"default"}} -->
<section id="address" class="wp-block-group alignfull mh-sec mh-sec--inner"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-isec","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec"><!-- wp:group {"className":"mh-isec__h","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__h"><!-- wp:heading {"level":2,"className":"mh-isec__t","fontSize":"x-large"} -->
<h2 class="wp-block-heading mh-isec__t has-x-large-font-size"><?php echo esc_html( mihon_studio_t( 'in_contact_0_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-isec__b","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__b"><!-- wp:group {"className":"mh-facts","layout":{"type":"default"}} -->
<div class="wp-block-group mh-facts"><!-- wp:group {"className":"mh-fact","layout":{"type":"default"}} -->
<div class="wp-block-group mh-fact"><!-- wp:paragraph {"className":"mh-fact__l"} -->
<p class="mh-fact__l"><?php echo esc_html( mihon_studio_t( 'in_fact_addr' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-fact__v"} -->
<p class="mh-fact__v"><?php echo esc_html( mihon_studio_t( 'foot_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-fact","layout":{"type":"default"}} -->
<div class="wp-block-group mh-fact"><!-- wp:paragraph {"className":"mh-fact__l"} -->
<p class="mh-fact__l"><?php echo esc_html( mihon_studio_t( 'in_fact_hours' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-fact__v"} -->
<p class="mh-fact__v"><?php echo esc_html( mihon_studio_t( 'foot_hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-fact","layout":{"type":"default"}} -->
<div class="wp-block-group mh-fact"><!-- wp:paragraph {"className":"mh-fact__l"} -->
<p class="mh-fact__l"><?php echo esc_html( mihon_studio_t( 'in_fact_visits' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-fact__v"} -->
<p class="mh-fact__v"><?php echo esc_html( mihon_studio_t( 'in_fact_visits_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-fact","layout":{"type":"default"}} -->
<div class="wp-block-group mh-fact"><!-- wp:paragraph {"className":"mh-fact__l"} -->
<p class="mh-fact__l"><?php echo esc_html( mihon_studio_t( 'in_fact_phone' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-fact__v"} -->
<p class="mh-fact__v"><?php echo esc_html( mihon_studio_t( 'in_fact_phone_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-fact","layout":{"type":"default"}} -->
<div class="wp-block-group mh-fact"><!-- wp:paragraph {"className":"mh-fact__l"} -->
<p class="mh-fact__l"><?php echo esc_html( mihon_studio_t( 'in_fact_tram' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-fact__v"} -->
<p class="mh-fact__v"><?php echo esc_html( mihon_studio_t( 'foot_tram' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-fact","layout":{"type":"default"}} -->
<div class="wp-block-group mh-fact"><!-- wp:paragraph {"className":"mh-fact__l"} -->
<p class="mh-fact__l"><?php echo esc_html( mihon_studio_t( 'in_fact_bike' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-fact__v"} -->
<p class="mh-fact__v"><?php echo esc_html( mihon_studio_t( 'in_fact_bike_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-fact","layout":{"type":"default"}} -->
<div class="wp-block-group mh-fact"><!-- wp:paragraph {"className":"mh-fact__l"} -->
<p class="mh-fact__l"><?php echo esc_html( mihon_studio_t( 'in_fact_mail' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-fact__v"} -->
<p class="mh-fact__v"><a href="mailto:studio@mihon-studio.example">studio@mihon-studio.example</a><br><a href="mailto:commission@mihon-studio.example">commission@mihon-studio.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_contact_0_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_contact_0_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","anchor":"find-us","align":"full","className":"mh-sec mh-sec--inner","layout":{"type":"default"}} -->
<section id="find-us" class="wp-block-group alignfull mh-sec mh-sec--inner"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-isec","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec"><!-- wp:group {"className":"mh-isec__h","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__h"><!-- wp:heading {"level":2,"className":"mh-isec__t","fontSize":"x-large"} -->
<h2 class="wp-block-heading mh-isec__t has-x-large-font-size"><?php echo esc_html( mihon_studio_t( 'in_contact_1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-isec__b","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__b"><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_contact_1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_contact_1_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<figure class="mh-ifig"><img src="<?php echo mihon_studio_img( 'img-18.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img18' ); ?>" width="1600" height="1067" loading="lazy"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","anchor":"write","align":"full","className":"mh-sec mh-sec--inner mh-sec--form","layout":{"type":"default"}} -->
<section id="write" class="wp-block-group alignfull mh-sec mh-sec--inner mh-sec--form"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-isec","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec"><!-- wp:group {"className":"mh-isec__h","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__h"><!-- wp:heading {"level":2,"className":"mh-isec__t","fontSize":"x-large"} -->
<h2 class="wp-block-heading mh-isec__t has-x-large-font-size"><?php echo esc_html( mihon_studio_t( 'in_contact_2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-isec__b","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__b"><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_contact_2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_contact_2_2' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"mh-btns"} -->
<div class="wp-block-buttons mh-btns"><!-- wp:button {"className":"mh-btn mh-btn--pill mh-mail"} -->
<div class="wp-block-button mh-btn mh-btn--pill mh-mail"><a class="wp-block-button__link wp-element-button" href="mailto:studio@mihon-studio.example?subject=<?php echo rawurlencode( mihon_studio_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( mihon_studio_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
