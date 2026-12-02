<?php
/**
 * Title: The kerb run: heading beside three paragraphs and a photograph
 * Slug: mitsuba-cargo/front-run
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, launch, landing
 * Viewport Width: 1440
 * Description: Two columns 5/7: the section heading on the left; three narrative paragraphs and a 3:2 kerb photograph on the right.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"run","align":"full","className":"mc-sec mc-run","layout":{"type":"default"}} -->
<section id="run" class="wp-block-group alignfull mc-sec mc-run"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-run__cols"} -->
<div class="wp-block-columns mc-run__cols"><!-- wp:column {"width":"41.66%","className":"mc-run__head"} -->
<div class="wp-block-column mc-run__head" style="flex-basis:41.66%"><!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'run_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'run_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.34%","className":"mc-run__body"} -->
<div class="wp-block-column mc-run__body" style="flex-basis:58.34%"><!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'run_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'run_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-prose"} -->
<p class="mc-prose"><?php echo esc_html( mitsuba_cargo_t( 'run_p3' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mc-ph mc-ph--32"} -->
<figure class="wp-block-image size-full mc-ph mc-ph--32"><img src="<?php echo mitsuba_cargo_img( 'street-shutter-morning.webp' ); ?>" alt="<?php echo mitsuba_cargo_a( 'alt_street' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
