<?php
/**
 * Title: Home: two latest notes
 * Slug: fuda-signworks/front-notes
 * Categories: fuda-signworks
 * Keywords: signage, notes, journal
 * Viewport Width: 1440
 * Description: Two cards, each with a 3:2 photograph, a date and category, a title and a short excerpt.
 */
?>
<!-- wp:group {"className":"fs-sec fs-notes","tagName":"section","align":"full","anchor":"notes","layout":{"type":"default"}} -->
<section id="notes" class="wp-block-group alignfull fs-sec fs-notes"><!-- wp:group {"className":"fs-in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'notes_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-notes__grid sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group fs-notes__grid sp-stagger"><!-- wp:group {"className":"fs-note sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-note sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"fs-photo fs-photo--32"} -->
<figure class="wp-block-image size-full fs-photo fs-photo--32"><img src="<?php echo fuda_signworks_img( 'p14.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p14' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"fs-note__meta"} -->
<p class="fs-note__meta"><?php echo esc_html( fuda_signworks_t( 'note1_cat' ) ); ?> · <?php echo esc_html( fuda_signworks_t( 'note1_date' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"fs-h3 fs-note__t"} -->
<h3 class="wp-block-heading fs-h3 fs-note__t"><a href="<?php echo fuda_signworks_url( '/reading-a-corridor-at-1-5-metres/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'note1_title' ) ); ?></a></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"fs-note__p"} -->
<p class="fs-note__p"><?php echo esc_html( fuda_signworks_t( 'note1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-note sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-note sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"fs-photo fs-photo--32"} -->
<figure class="wp-block-image size-full fs-photo fs-photo--32"><img src="<?php echo fuda_signworks_img( 'p15.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p15' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"fs-note__meta"} -->
<p class="fs-note__meta"><?php echo esc_html( fuda_signworks_t( 'note2_cat' ) ); ?> · <?php echo esc_html( fuda_signworks_t( 'note2_date' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"fs-h3 fs-note__t"} -->
<h3 class="wp-block-heading fs-h3 fs-note__t"><a href="<?php echo fuda_signworks_url( '/why-we-bring-a-sample-tray/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'note2_title' ) ); ?></a></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"fs-note__p"} -->
<p class="fs-note__p"><?php echo esc_html( fuda_signworks_t( 'note2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
