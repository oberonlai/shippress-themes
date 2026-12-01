<?php
/**
 * Title: Home: approach, a narrow reading column
 * Slug: fuda-signworks/front-approach
 * Categories: fuda-signworks
 * Keywords: signage, approach, survey
 * Viewport Width: 1440
 * Description: A 640px reading column with the section word and pen swoosh, two paragraphs, a wide atrium photograph and a third paragraph.
 */
?>
<!-- wp:group {"className":"fs-sec fs-approach","tagName":"section","align":"full","anchor":"approach","layout":{"type":"default"}} -->
<section id="approach" class="wp-block-group alignfull fs-sec fs-approach"><!-- wp:group {"className":"fs-in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in"><!-- wp:group {"className":"fs-read","layout":{"type":"default"}} -->
<div class="wp-block-group fs-read"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'approach_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"fs-p sp-reveal sp-reveal--up"} -->
<p class="fs-p sp-reveal sp-reveal--up"><?php echo esc_html( fuda_signworks_t( 'approach_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-p sp-reveal sp-reveal--up"} -->
<p class="fs-p sp-reveal sp-reveal--up"><?php echo esc_html( fuda_signworks_t( 'approach_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"fs-photo fs-photo--wide sp-reveal sp-reveal--up"} -->
<figure class="wp-block-image size-full fs-photo fs-photo--wide sp-reveal sp-reveal--up"><img src="<?php echo fuda_signworks_img( 'p07.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"fs-read","layout":{"type":"default"}} -->
<div class="wp-block-group fs-read"><!-- wp:paragraph {"className":"fs-p sp-reveal sp-reveal--up"} -->
<p class="fs-p sp-reveal sp-reveal--up"><?php echo esc_html( fuda_signworks_t( 'approach_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
