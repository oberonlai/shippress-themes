<?php
/**
 * Title: Home: notes and stories
 * Slug: genko-coach/front-notes
 * Categories: genko-coach
 * Keywords: journal, stories, cards
 * Viewport Width: 1440
 * Description: A tab row with Notes active and three square cards (two stories, one note) with ochre label bars and photographs at the foot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"notes","className":"gk-sec gk-notes","layout":{"type":"default"}} -->
<section id="notes" class="wp-block-group alignfull gk-sec gk-notes"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap">
<!-- wp:group {"tagName":"nav","className":"gk-tabs","layout":{"type":"default"}} -->
<nav class="wp-block-group gk-tabs" aria-label="<?php echo genko_coach_a( 'tabs_aria' ); ?>"><!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/#windows' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_windows' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/#method' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_method' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab is-active"} -->
<p class="gk-tab is-active"><a href="<?php echo genko_coach_url( '/#notes' ); ?>" aria-current="true"><?php echo esc_html( genko_coach_t( 'tab_notes' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_book' ) ); ?></a></p>
<!-- /wp:paragraph --></nav>
<!-- /wp:group -->


<!-- wp:heading {"level":2,"className":"gk-h2"} -->
<h2 class="wp-block-heading gk-h2"><?php echo esc_html( genko_coach_t( 'notes_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gk-grid3 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group gk-grid3 sp-stagger">
<!-- wp:group {"className":"sp-reveal sp-reveal--up gk-cardwrap","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up gk-cardwrap">
<!-- wp:group {"className":"gk-card gk-card--note","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card gk-card--note"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'n1_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-card__t"} -->
<h3 class="wp-block-heading gk-card__t"><a href="<?php echo genko_coach_url( '/ninety-pages-and-a-drawer/' ); ?>"><?php echo esc_html( genko_coach_t( 'n1_t' ) ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-card__date"} -->
<p class="gk-card__date"><?php echo esc_html( genko_coach_t( 'n1_date' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'n1_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-card__img"} -->
<figure class="wp-block-image size-full gk-card__img"><img src="<?php echo genko_coach_img( 'story-ops.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p10' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"sp-reveal sp-reveal--up gk-cardwrap","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up gk-cardwrap">
<!-- wp:group {"className":"gk-card gk-card--note","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card gk-card--note"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'n2_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-card__t"} -->
<h3 class="wp-block-heading gk-card__t"><a href="<?php echo genko_coach_url( '/the-proposal-that-became-a-table-of-contents/' ); ?>"><?php echo esc_html( genko_coach_t( 'n2_t' ) ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-card__date"} -->
<p class="gk-card__date"><?php echo esc_html( genko_coach_t( 'n2_date' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'n2_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-card__img"} -->
<figure class="wp-block-image size-full gk-card__img"><img src="<?php echo genko_coach_img( 'story-clinic.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p11' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"sp-reveal sp-reveal--up gk-cardwrap","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up gk-cardwrap">
<!-- wp:group {"className":"gk-card gk-card--note","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card gk-card--note"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'n3_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-card__t"} -->
<h3 class="wp-block-heading gk-card__t"><a href="<?php echo genko_coach_url( '/how-long-is-a-business-book/' ); ?>"><?php echo esc_html( genko_coach_t( 'n3_t' ) ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-card__date"} -->
<p class="gk-card__date"><?php echo esc_html( genko_coach_t( 'n3_date' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'n3_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-card__img"} -->
<figure class="wp-block-image size-full gk-card__img"><img src="<?php echo genko_coach_img( 'story-coauthors.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p12' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gk-textlink"} -->
<p class="gk-textlink"><a href="<?php echo genko_coach_url( '/notes/' ); ?>"><?php echo esc_html( genko_coach_t( 'notes_all' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
