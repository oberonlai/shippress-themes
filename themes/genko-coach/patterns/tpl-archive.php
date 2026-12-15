<?php
/**
 * Title: Notes: head and card list
 * Slug: genko-coach/tpl-archive
 * Categories: genko-coach
 * Keywords: notes, archive, cards
 * Viewport Width: 1440
 * Inserter: no
 * Description: A text-only page sheet with the archive title, a tab row with Notes active, then square cards with ochre label bars and photographs at the foot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"gk-phead gk-phead--plain","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-phead gk-phead--plain"><!-- wp:group {"className":"gk-phead__band","layout":{"type":"default"}} -->
<div class="wp-block-group gk-phead__band"><!-- wp:group {"className":"gk-phead__txt","layout":{"type":"default"}} -->
<div class="wp-block-group gk-phead__txt"><!-- wp:paragraph {"className":"gk-eyebrow"} -->
<p class="gk-eyebrow"><?php echo esc_html( genko_coach_t( 'archive' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"archive","showPrefix":false,"level":1,"className":"gk-h1 gk-h1--page"} /-->

<!-- wp:term-description {"className":"gk-lead"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-sheet gk-sheet--p gk-sheet--plain","layout":{"type":"default"}} -->
<div class="wp-block-group gk-sheet gk-sheet--p gk-sheet--plain"><!-- wp:group {"className":"gk-uline","layout":{"type":"default"}} -->
<div class="wp-block-group gk-uline"></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"gk-sec gk-list","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-sec gk-list"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap"><!-- wp:group {"tagName":"nav","className":"gk-tabs","layout":{"type":"default"}} -->
<nav class="wp-block-group gk-tabs" aria-label="<?php echo genko_coach_a( 'tabs_aria' ); ?>"><!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/windows/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_windows' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/method/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_method' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab is-active"} -->
<p class="gk-tab is-active"><a href="<?php echo genko_coach_url( '/notes/' ); ?>" aria-current="true"><?php echo esc_html( genko_coach_t( 'tab_notes' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_book' ) ); ?></a></p>
<!-- /wp:paragraph --></nav>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":2,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"gk-posts"} -->
<div class="wp-block-query gk-posts"><!-- wp:post-template {"className":"gk-grid3","layout":{"type":"default"}} -->
<!-- wp:group {"className":"gk-card gk-card--note","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card gk-card--note"><!-- wp:post-terms {"term":"category","className":"gk-label"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"gk-card__t"} /-->

<!-- wp:post-date {"format":"j F Y","className":"gk-card__date"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"className":"gk-card__d"} /-->

<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"gk-card__img"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":<?php echo wp_json_encode( genko_coach_t( 'newer' ) ); ?>} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":<?php echo wp_json_encode( genko_coach_t( 'older' ) ); ?>} /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
