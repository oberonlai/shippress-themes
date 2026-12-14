<?php
/**
 * Title: Home: founder's note with a framed 2.5:1 photo
 * Slug: shanai-academy/front-note
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Two columns: sentence-case heading and three paragraphs left, framed wide photo right.
 */
?>
<!-- wp:group {"className":"sa-sec sa-note","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-note" id="why"><!-- wp:group {"className":"sa-in sa-note__in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-note__in"><!-- wp:group {"className":"sa-note__txt","layout":{"type":"default"}} -->
<div class="wp-block-group sa-note__txt"><!-- wp:heading {"level":2,"className":"sa-h2s"} -->
<h2 class="wp-block-heading sa-h2s"><?php echo esc_html( shanai_academy_t( 'note_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'note_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'note_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'note_p3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-sign"} -->
<p class="sa-sign"><?php echo esc_html( shanai_academy_t( 'note_sign' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-note__fig sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-note__fig sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"5/2","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"sa-frame"} -->
<figure class="wp-block-image size-full sa-frame"><img src="<?php echo shanai_academy_img( 'note-room.webp' ); ?>" alt="<?php echo shanai_academy_a( 'alt_p07' ); ?>" style="aspect-ratio:5/2;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"sa-cap"} -->
<p class="sa-cap"><?php echo esc_html( shanai_academy_t( 'note_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
