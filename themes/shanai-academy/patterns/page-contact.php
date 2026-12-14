<?php
/**
 * Title: Page: contact
 * Slug: shanai-academy/page-contact
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ruled split head, head photo with badge, room and hours, how to reach admissions, and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"className":"sa-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-phead"><!-- wp:group {"className":"sa-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sa-phead__grid"><!-- wp:heading {"level":1,"className":"sa-phead__h"} -->
<h1 class="wp-block-heading sa-phead__h"><span class="sa-phead__l"><?php echo esc_html( shanai_academy_t( 'ph_ask_l' ) ); ?></span><span class="sa-phead__rule"></span><span class="sa-phead__r"><?php echo esc_html( shanai_academy_t( 'ph_ask_r' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"sa-in sa-phead__lead","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-phead__lead"><!-- wp:paragraph {"className":"sa-lead sa-lead--dark"} -->
<p class="sa-lead sa-lead--dark"><?php echo esc_html( shanai_academy_t( 'ask_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-in sa-pshot","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-pshot"><!-- wp:group {"className":"sa-fig sa-fig--p","layout":{"type":"default"}} -->
<div class="wp-block-group sa-fig sa-fig--p"><!-- wp:image {"aspectRatio":"21/9","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"sa-frame"} -->
<figure class="wp-block-image size-full sa-frame"><img src="<?php echo shanai_academy_img( 'about-room.webp' ); ?>" alt="<?php echo shanai_academy_a( 'alt_p12' ); ?>" style="aspect-ratio:21/9;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"sa-band8","layout":{"type":"default"}} -->
<div class="wp-block-group sa-band8"></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-badge sa-badge--md","layout":{"type":"default"}} -->
<div class="wp-block-group sa-badge sa-badge--md"><!-- wp:paragraph {"className":"sa-badge__n"} -->
<p class="sa-badge__n"><?php echo esc_html( shanai_academy_t( 'ct_badge_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-badge__t"} -->
<p class="sa-badge__t"><?php echo esc_html( shanai_academy_t( 'ct_badge_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-cinfo-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-cinfo-sec"><!-- wp:group {"className":"sa-in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in"><!-- wp:group {"className":"sa-cinfo","layout":{"type":"default"}} -->
<div class="wp-block-group sa-cinfo"><!-- wp:group {"className":"sa-cinfo__r","layout":{"type":"default"}} -->
<div class="wp-block-group sa-cinfo__r"><!-- wp:paragraph {"className":"sa-cinfo__l"} -->
<p class="sa-cinfo__l"><?php echo esc_html( shanai_academy_t( 'ct_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-cinfo__v"} -->
<p class="sa-cinfo__v"><?php echo esc_html( shanai_academy_t( 'foot_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-cinfo__r","layout":{"type":"default"}} -->
<div class="wp-block-group sa-cinfo__r"><!-- wp:paragraph {"className":"sa-cinfo__l"} -->
<p class="sa-cinfo__l"><?php echo esc_html( shanai_academy_t( 'ct_l2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-cinfo__v"} -->
<p class="sa-cinfo__v"><?php echo esc_html( shanai_academy_t( 'foot_hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-cinfo__r","layout":{"type":"default"}} -->
<div class="wp-block-group sa-cinfo__r"><!-- wp:paragraph {"className":"sa-cinfo__l"} -->
<p class="sa-cinfo__l"><?php echo esc_html( shanai_academy_t( 'ct_l3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-cinfo__v"} -->
<p class="sa-cinfo__v"><a href="mailto:hello@shanai-academy.example"><?php echo esc_html( shanai_academy_t( 'foot_email' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-cinfo__r","layout":{"type":"default"}} -->
<div class="wp-block-group sa-cinfo__r"><!-- wp:paragraph {"className":"sa-cinfo__l"} -->
<p class="sa-cinfo__l"><?php echo esc_html( shanai_academy_t( 'ct_l4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-cinfo__v"} -->
<p class="sa-cinfo__v"><?php echo esc_html( shanai_academy_t( 'ct_v4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-cinfo__r","layout":{"type":"default"}} -->
<div class="wp-block-group sa-cinfo__r"><!-- wp:paragraph {"className":"sa-cinfo__l"} -->
<p class="sa-cinfo__l"><?php echo esc_html( shanai_academy_t( 'ct_l5' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-cinfo__v"} -->
<p class="sa-cinfo__v"><?php echo esc_html( shanai_academy_t( 'ct_v5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-lf sa-sec--paper","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-lf sa-sec--paper"><!-- wp:group {"className":"sa-in sa-lf__in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-lf__in"><!-- wp:group {"className":"sa-lf__h","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__h"><!-- wp:heading {"level":2,"className":"sa-h2s sa-lf__t"} -->
<h2 class="wp-block-heading sa-h2s sa-lf__t"><?php echo esc_html( shanai_academy_t( 'contact_s0_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-lf__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'contact_s0_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'contact_s0_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'contact_s0_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-lf","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-lf"><!-- wp:group {"className":"sa-in sa-lf__in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-lf__in"><!-- wp:group {"className":"sa-lf__h","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__h"><!-- wp:heading {"level":2,"className":"sa-h2s sa-lf__t"} -->
<h2 class="wp-block-heading sa-h2s sa-lf__t"><?php echo esc_html( shanai_academy_t( 'contact_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-lf__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'contact_s1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'contact_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'contact_s1_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-lf sa-sec--paper","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-lf sa-sec--paper"><!-- wp:group {"className":"sa-in sa-lf__in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-lf__in"><!-- wp:group {"className":"sa-lf__h","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__h"><!-- wp:heading {"level":2,"className":"sa-h2s sa-lf__t"} -->
<h2 class="wp-block-heading sa-h2s sa-lf__t"><?php echo esc_html( shanai_academy_t( 'contact_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-lf__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'contact_s2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'contact_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'contact_s2_p3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'contact_s2_p4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-contact","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-contact" id="write"><!-- wp:group {"className":"sa-in sa-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-in--760"><!-- wp:heading {"level":2,"className":"sa-h2"} -->
<h2 class="wp-block-heading sa-h2"><?php echo esc_html( shanai_academy_t( 'ct_form_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sa-sub"} -->
<p class="sa-sub"><?php echo esc_html( shanai_academy_t( 'ct_form_sub' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sa-contact__form","layout":{"type":"default"}} -->
<div class="wp-block-group sa-contact__form"><?php
ob_start(); ?>
<!-- wp:buttons {"className":"sa-btns"} -->
<div class="wp-block-buttons sa-btns"><!-- wp:button {"className":"sa-pill"} -->
<div class="wp-block-button sa-pill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@shanai-academy.example"><?php echo esc_html( shanai_academy_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
