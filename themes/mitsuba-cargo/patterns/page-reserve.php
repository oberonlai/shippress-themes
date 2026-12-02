<?php
/**
 * Title: Reserve: queue, allocation cards, price table, steps, FAQ and the booking form slot
 * Slug: mitsuba-cargo/page-reserve
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Reserve: queue, allocation cards, price table, steps, FAQ and the booking form slot
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mc-hero mc-ihead mc-ihead--plain","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-hero mc-ihead mc-ihead--plain"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:group {"className":"mc-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group mc-hero__text"><!-- wp:heading {"level":1,"className":"mc-h1 mc-h1--page mc-fade"} -->
<h1 class="wp-block-heading mc-h1 mc-h1--page mc-fade"><?php echo esc_html( mitsuba_cargo_t( 'rs_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-caps mc-fade mc-fade--2"} -->
<p class="mc-caps mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'rs_caps' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-lead mc-fade mc-fade--2"} -->
<p class="mc-lead mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'rs_intro' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mc-hero__act mc-fade mc-fade--3","layout":{"type":"default"}} -->
<div class="wp-block-group mc-hero__act mc-fade mc-fade--3"><!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill"} -->
<div class="wp-block-button mc-pill"><a class="wp-block-button__link wp-element-button" href="#reserve-form"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo mitsuba_cargo_img( 'reserve-handover.webp' ); ?>","dimRatio":0,"minHeight":520,"minHeightUnit":"px","contentPosition":"bottom left","isDark":true,"align":"full","className":"mc-band mc-band--inner sp-parallax mc-band--short"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left mc-band mc-band--inner sp-parallax mc-band--short" style="min-height:520px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo mitsuba_cargo_a( 'alt_handover' ); ?>" src="<?php echo mitsuba_cargo_img( 'reserve-handover.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"mc-band__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-band__text sp-reveal sp-reveal--up"><!-- wp:heading {"className":"mc-band__h"} -->
<h2 class="wp-block-heading mc-band__h"><?php echo esc_html( mitsuba_cargo_t( 'rs_band_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-band__caps"} -->
<p class="mc-band__caps"><?php echo esc_html( mitsuba_cargo_t( 'rs_band_caps' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill mc-pill--light"} -->
<div class="wp-block-button mc-pill mc-pill--light"><a class="wp-block-button__link wp-element-button" href="#reserve-form"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec mc-run","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec mc-run"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-run__cols"} -->
<div class="wp-block-columns mc-run__cols"><!-- wp:column {"width":"41.66%","className":"mc-run__head"} -->
<div class="wp-block-column mc-run__head" style="flex-basis:41.66%"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'rs_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.34%","className":"mc-run__body"} -->
<div class="wp-block-column mc-run__body" style="flex-basis:58.34%"><!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'rs_s1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec mc-sec--tint","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec mc-sec--tint"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:group {"className":"mc-cards mc-cards--3 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mc-cards mc-cards--3 sp-stagger"><!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'rs_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'rs_s2_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'rs_a1_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'rs_s2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'rs_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'rs_s3_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'rs_a2_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'rs_s3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'rs_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'rs_s4_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'rs_a3_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'rs_s4_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"prices","align":"full","className":"mc-sec","layout":{"type":"default"}} -->
<section id="prices" class="wp-block-group alignfull mc-sec"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'rs_s5_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-prose mc-prose--narrow"} -->
<p class="mc-prose mc-prose--narrow"><?php echo esc_html( mitsuba_cargo_t( 'rs_s5_b' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false,"className":"mc-prices"} -->
<figure class="wp-block-table mc-prices"><table><thead><tr><th><?php echo esc_html( mitsuba_cargo_t( 'pl_item' ) ); ?></th><th><?php echo esc_html( mitsuba_cargo_t( 'pl_price' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl1' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'pl1p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl2' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'pl2p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl3' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'pl3p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl4' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'pl4p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl5' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'pl5p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl6' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'pl6p' ) ); ?></td></tr><tr><td><?php echo esc_html( mitsuba_cargo_t( 'pl7' ) ); ?></td><td><?php echo esc_html( mitsuba_cargo_t( 'pl7p' ) ); ?></td></tr></tbody></table><figcaption class="wp-element-caption"><?php echo esc_html( mitsuba_cargo_t( 'pl_cap' ) ); ?></figcaption></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec mc-sec--tint","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec mc-sec--tint"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'rs_s7_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"mc-steps","layout":{"type":"default"}} -->
<div class="wp-block-group mc-steps"><!-- wp:group {"className":"mc-step","layout":{"type":"default"}} -->
<div class="wp-block-group mc-step"><!-- wp:paragraph {"className":"mc-step__n"} -->
<p class="mc-step__n">01</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mc-step__body","layout":{"type":"default"}} -->
<div class="wp-block-group mc-step__body"><!-- wp:heading {"level":3,"className":"mc-step__h"} -->
<h3 class="wp-block-heading mc-step__h"><?php echo esc_html( mitsuba_cargo_t( 's1_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-step__t"} -->
<p class="mc-step__t"><?php echo esc_html( mitsuba_cargo_t( 's1_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-step","layout":{"type":"default"}} -->
<div class="wp-block-group mc-step"><!-- wp:paragraph {"className":"mc-step__n"} -->
<p class="mc-step__n">02</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mc-step__body","layout":{"type":"default"}} -->
<div class="wp-block-group mc-step__body"><!-- wp:heading {"level":3,"className":"mc-step__h"} -->
<h3 class="wp-block-heading mc-step__h"><?php echo esc_html( mitsuba_cargo_t( 's2_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-step__t"} -->
<p class="mc-step__t"><?php echo esc_html( mitsuba_cargo_t( 's2_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-step","layout":{"type":"default"}} -->
<div class="wp-block-group mc-step"><!-- wp:paragraph {"className":"mc-step__n"} -->
<p class="mc-step__n">03</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mc-step__body","layout":{"type":"default"}} -->
<div class="wp-block-group mc-step__body"><!-- wp:heading {"level":3,"className":"mc-step__h"} -->
<h3 class="wp-block-heading mc-step__h"><?php echo esc_html( mitsuba_cargo_t( 's3_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-step__t"} -->
<p class="mc-step__t"><?php echo esc_html( mitsuba_cargo_t( 's3_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"mc-prose mc-prose--narrow"} -->
<p class="mc-prose mc-prose--narrow"><?php echo esc_html( mitsuba_cargo_t( 'rs_s7_b' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mc-lrows","layout":{"type":"default"}} -->
<div class="wp-block-group mc-lrows"><!-- wp:group {"className":"mc-lrow","layout":{"type":"default"}} -->
<div class="wp-block-group mc-lrow"><!-- wp:heading {"level":3,"className":"mc-lrow__h"} -->
<h3 class="wp-block-heading mc-lrow__h"><?php echo esc_html( mitsuba_cargo_t( 'rs_s6_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-lrow__t"} -->
<p class="mc-lrow__t"><?php echo esc_html( mitsuba_cargo_t( 'rs_s6_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mc-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-sec"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'rs_faq_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"mc-faq","layout":{"type":"default"}} -->
<div class="wp-block-group mc-faq"><!-- wp:details {"className":"mc-faq__item"} -->
<details class="wp-block-details mc-faq__item"><summary><?php echo esc_html( mitsuba_cargo_t( 'rs_s8_h' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( mitsuba_cargo_t( 'rs_s8_b' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"mc-faq__item"} -->
<details class="wp-block-details mc-faq__item"><summary><?php echo esc_html( mitsuba_cargo_t( 'rs_s9_h' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( mitsuba_cargo_t( 'rs_s9_b' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"mc-faq__item"} -->
<details class="wp-block-details mc-faq__item"><summary><?php echo esc_html( mitsuba_cargo_t( 'rs_s10_h' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( mitsuba_cargo_t( 'rs_s10_b' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"mc-faq__item"} -->
<details class="wp-block-details mc-faq__item"><summary><?php echo esc_html( mitsuba_cargo_t( 'rs_s11_h' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( mitsuba_cargo_t( 'rs_s11_b' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"reserve-form","align":"full","className":"mc-sec mc-wait mc-sec--tint","layout":{"type":"default"}} -->
<section id="reserve-form" class="wp-block-group alignfull mc-sec mc-wait mc-sec--tint"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-wait__cols"} -->
<div class="wp-block-columns mc-wait__cols"><!-- wp:column {"width":"41.66%","className":"mc-wait__text"} -->
<div class="wp-block-column mc-wait__text" style="flex-basis:41.66%"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'rs_form_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'rs_s12_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.34%","className":"mc-wait__form"} -->
<div class="wp-block-column mc-wait__form" style="flex-basis:58.34%"><!-- wp:group {"className":"mc-form","layout":{"type":"default"}} -->
<div class="wp-block-group mc-form"><?php
ob_start(); ?>
<!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill"} -->
<div class="wp-block-button mc-pill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@mitsubacargo.example?subject=<?php echo rawurlencode( mitsuba_cargo_t( 'reserve_mail_subject' ) ); ?>"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'reserve_email' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'reserve_email' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
