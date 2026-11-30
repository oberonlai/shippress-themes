<?php
/**
 * Title: Home: what the note contains (tall card and boxed grid)
 * Slug: keikan-planning/front-note
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Description: Pale band with a 420 by 610 flat wisteria card on the left and a two by two hairline-boxed grid with thumbnails on the right.
 */
?>
<!-- wp:group {"className":"kp-sec kp-sec--pale","tagName":"section","align":"full","anchor":"note","layout":{"type":"default"}} -->
<section id="note" class="wp-block-group alignfull kp-sec kp-sec--pale"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-row","layout":{"type":"default"}} -->
<div class="wp-block-group kp-row"><!-- wp:group {"className":"kp-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group kp-row__t"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'note_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'note_no' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'note_h2' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"kp-chev"} -->
<p class="kp-chev"><a href="<?php echo keikan_planning_url( '/pre-application-note/' ); ?>"><span class="kp-chev__t"><?php echo esc_html( keikan_planning_t( 'note_more' ) ); ?></span><span class="kp-chev__c" aria-hidden="true"></span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-t3 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group kp-t3 sp-stagger"><!-- wp:group {"className":"kp-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kp-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-card__photo"} -->
<figure class="wp-block-image size-full kp-card__photo"><img src="<?php echo keikan_planning_img( 'p04-note-open.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"kp-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group kp-card__body"><!-- wp:paragraph {"className":"kp-chip"} -->
<p class="kp-chip"><?php echo esc_html( keikan_planning_t( 'card_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"kp-card__title"} -->
<h3 class="wp-block-heading kp-card__title"><?php echo esc_html( keikan_planning_t( 'card_title' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-card__lead"} -->
<p class="kp-card__lead"><?php echo esc_html( keikan_planning_t( 'card_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-card__meta"} -->
<p class="kp-card__meta"><?php echo esc_html( keikan_planning_t( 'card_meta' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-bcell sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bcell sp-reveal sp-reveal--up"><!-- wp:group {"className":"kp-bcell__text","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bcell__text"><!-- wp:paragraph {"className":"kp-label kp-label--sm"} -->
<p class="kp-label kp-label--sm"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'cell1_l' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"kp-h3 kp-h3--sm"} -->
<h3 class="wp-block-heading kp-h3 kp-h3--sm"><?php echo esc_html( keikan_planning_t( 'cell1_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small"><?php echo esc_html( keikan_planning_t( 'cell1_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-thumb"} -->
<figure class="wp-block-image size-full kp-thumb"><img src="<?php echo keikan_planning_img( 'p06-tape-kerb.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p06' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-bcell sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bcell sp-reveal sp-reveal--up"><!-- wp:group {"className":"kp-bcell__text","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bcell__text"><!-- wp:paragraph {"className":"kp-label kp-label--sm"} -->
<p class="kp-label kp-label--sm"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'cell2_l' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"kp-h3 kp-h3--sm"} -->
<h3 class="wp-block-heading kp-h3 kp-h3--sm"><?php echo esc_html( keikan_planning_t( 'cell2_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small"><?php echo esc_html( keikan_planning_t( 'cell2_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-thumb"} -->
<figure class="wp-block-image size-full kp-thumb"><img src="<?php echo keikan_planning_img( 'p07-zoning-map.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-bcell sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bcell sp-reveal sp-reveal--up"><!-- wp:group {"className":"kp-bcell__text","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bcell__text"><!-- wp:paragraph {"className":"kp-label kp-label--sm"} -->
<p class="kp-label kp-label--sm"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'cell3_l' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"kp-h3 kp-h3--sm"} -->
<h3 class="wp-block-heading kp-h3 kp-h3--sm"><?php echo esc_html( keikan_planning_t( 'cell3_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small"><?php echo esc_html( keikan_planning_t( 'cell3_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-thumb"} -->
<figure class="wp-block-image size-full kp-thumb"><img src="<?php echo keikan_planning_img( 'p08-rear-lane.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p08' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-bcell sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bcell sp-reveal sp-reveal--up"><!-- wp:group {"className":"kp-bcell__text","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bcell__text"><!-- wp:paragraph {"className":"kp-label kp-label--sm"} -->
<p class="kp-label kp-label--sm"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'cell4_l' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"kp-h3 kp-h3--sm"} -->
<h3 class="wp-block-heading kp-h3 kp-h3--sm"><?php echo esc_html( keikan_planning_t( 'cell4_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small"><?php echo esc_html( keikan_planning_t( 'cell4_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-thumb"} -->
<figure class="wp-block-image size-full kp-thumb"><img src="<?php echo keikan_planning_img( 'p09-tracing.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p09' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"kp-small kp-foot"} -->
<p class="kp-small kp-foot"><?php echo esc_html( keikan_planning_t( 'note_disclaimer' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
