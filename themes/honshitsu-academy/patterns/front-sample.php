<?php
/**
 * Title: Front: sample module over a drifting photo band
 * Slug: honshitsu-academy/front-sample
 * Categories: honshitsu-academy
 * Keywords: front
 * Viewport Width: 1440
 * Inserter: no
 * Description: Full-width 21:9 photograph of a cohort workshop that drifts slowly (sp-parallax, photo layer only) with a white card on the left describing Module 2, Rewrite an endpoint page, and its four numbered steps.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ha-smp sp-parallax","anchor":"sample","layout":{"type":"default"}} -->
<section id="sample" class="wp-block-group alignfull ha-smp sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ha-smp__fig"} -->
<figure class="wp-block-image size-full ha-smp__fig"><img src="<?php echo honshitsu_academy_img( 'sample-workshop.webp' ); ?>" alt="<?php echo honshitsu_academy_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ha-wrap ha-smp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap ha-smp__wrap"><!-- wp:group {"className":"ha-smp__card","layout":{"type":"default"}} -->
<div class="wp-block-group ha-smp__card"><!-- wp:paragraph {"className":"ha-eyebrow"} -->
<p class="ha-eyebrow"><?php echo esc_html( honshitsu_academy_t( 'smp_eb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ha-h3"} -->
<h2 class="wp-block-heading ha-h3"><?php echo esc_html( honshitsu_academy_t( 'smp_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-smp__p"} -->
<p class="ha-smp__p"><?php echo esc_html( honshitsu_academy_t( 'smp_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"ordered":true,"className":"ha-smp__steps"} -->
<ol class="ha-smp__steps"><!-- wp:list-item -->
<li><?php echo esc_html( honshitsu_academy_t( 'smp_1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( honshitsu_academy_t( 'smp_2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( honshitsu_academy_t( 'smp_3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( honshitsu_academy_t( 'smp_4' ) ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
