<?php
/**
 * Title: Home: notice feed
 * Slug: naibu-forum/front-feed
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Asymmetric masonry: a tall featured notice (photo 4:5) at 5/12 and five dated rows with dot-pill tags at 7/12.
 */
?>
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--cool","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-sec nf-sec--cool"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:group {"className":"nf-head","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head"><!-- wp:group {"className":"nf-head__l","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head__l"><!-- wp:paragraph {"className":"nf-pill"} -->
<p class="nf-pill"><?php echo esc_html( naibu_forum_t( 'feed_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"display-m","className":"nf-h2"} -->
<h2 class="wp-block-heading nf-h2 has-display-m-font-size"><?php echo esc_html( naibu_forum_t( 'feed_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-head__r","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head__r"><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'feed_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-feed","layout":{"type":"default"}} -->
<div class="wp-block-group nf-feed"><!-- wp:group {"className":"nf-feat","layout":{"type":"default"}} -->
<div class="wp-block-group nf-feat"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"nf-ph"} -->
<figure class="wp-block-image size-full nf-ph"><img src="<?php echo naibu_forum_img( 'notice-chapter.webp' ); ?>" alt="<?php echo naibu_forum_a( 'alt_img03' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"nf-feat__b","layout":{"type":"default"}} -->
<div class="wp-block-group nf-feat__b"><!-- wp:paragraph {"className":"nf-row__d"} -->
<p class="nf-row__d"><?php echo esc_html( naibu_forum_t( 'n1_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-pill nf-pill--s"} -->
<p class="nf-pill nf-pill--s"><?php echo esc_html( naibu_forum_t( 'tag_briefings' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"fontSize":"chapter","className":"nf-feat__h"} -->
<h3 class="wp-block-heading nf-feat__h has-chapter-font-size"><a href="/the-intranet-template-library/"><?php echo esc_html( naibu_forum_t( 'n1_t' ) ); ?></a></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'n1_x' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-more"} -->
<p class="nf-more"><a href="/the-intranet-template-library/"><?php echo esc_html( naibu_forum_t( 'n_read' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-rows","layout":{"type":"default"}} -->
<div class="wp-block-group nf-rows"><!-- wp:group {"className":"nf-row","layout":{"type":"default"}} -->
<div class="wp-block-group nf-row"><!-- wp:paragraph {"className":"nf-row__d"} -->
<p class="nf-row__d"><?php echo esc_html( naibu_forum_t( 'n2_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-pill nf-pill--s"} -->
<p class="nf-pill nf-pill--s"><?php echo esc_html( naibu_forum_t( 'tag_templates' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-row__t"} -->
<p class="nf-row__t"><a href="/a-change-notice-for-a-slipping-date/"><?php echo esc_html( naibu_forum_t( 'n2_t' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-row","layout":{"type":"default"}} -->
<div class="wp-block-group nf-row"><!-- wp:paragraph {"className":"nf-row__d"} -->
<p class="nf-row__d"><?php echo esc_html( naibu_forum_t( 'n3_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-pill nf-pill--s"} -->
<p class="nf-pill nf-pill--s"><?php echo esc_html( naibu_forum_t( 'tag_chapters' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-row__t"} -->
<p class="nf-row__t"><a href="/forty-change-notices-one-tone/"><?php echo esc_html( naibu_forum_t( 'n3_t' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-row","layout":{"type":"default"}} -->
<div class="wp-block-group nf-row"><!-- wp:paragraph {"className":"nf-row__d"} -->
<p class="nf-row__d"><?php echo esc_html( naibu_forum_t( 'n4_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-pill nf-pill--s"} -->
<p class="nf-pill nf-pill--s"><?php echo esc_html( naibu_forum_t( 'tag_briefings' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-row__t"} -->
<p class="nf-row__t"><a href="/singapore-town-hall-rehearsal-order/"><?php echo esc_html( naibu_forum_t( 'n4_t' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-row","layout":{"type":"default"}} -->
<div class="wp-block-group nf-row"><!-- wp:paragraph {"className":"nf-row__d"} -->
<p class="nf-row__d"><?php echo esc_html( naibu_forum_t( 'n5_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-pill nf-pill--s"} -->
<p class="nf-pill nf-pill--s"><?php echo esc_html( naibu_forum_t( 'tag_chapters' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-row__t"} -->
<p class="nf-row__t"><a href="/chicago-onboarding-lines/"><?php echo esc_html( naibu_forum_t( 'n5_t' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-row","layout":{"type":"default"}} -->
<div class="wp-block-group nf-row"><!-- wp:paragraph {"className":"nf-row__d"} -->
<p class="nf-row__d"><?php echo esc_html( naibu_forum_t( 'n6_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-pill nf-pill--s"} -->
<p class="nf-pill nf-pill--s"><?php echo esc_html( naibu_forum_t( 'tag_templates' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-row__t"} -->
<p class="nf-row__t"><a href="/what-to-bring-to-a-guest-briefing/"><?php echo esc_html( naibu_forum_t( 'n6_t' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"nf-more nf-more--all"} -->
<p class="nf-more nf-more--all"><a href="/notices/"><?php echo esc_html( naibu_forum_t( 'feed_all' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
