<?php
/**
 * Title: Home: one deck, many firms (sticky photo narrative)
 * Slug: hyoban-partners/front-deck
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: A sticky briefing-room photograph on the left; on the right a grey title strip with a vermilion pole and three framed sheets.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hp-sec hp-sec--first","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hp-sec hp-sec--first"><!-- wp:group {"className":"hp-in hp-deck","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in hp-deck"><!-- wp:group {"className":"hp-deck__photo","layout":{"type":"default"}} -->
<div class="wp-block-group hp-deck__photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hp-photo"} -->
<figure class="wp-block-image size-full hp-photo"><img src="<?php echo hyoban_partners_img( 'briefing-room-wide.webp' ); ?>" alt="<?php echo hyoban_partners_a( 'deck_alt' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-deck__text","layout":{"type":"default"}} -->
<div class="wp-block-group hp-deck__text"><!-- wp:group {"className":"hp-strip","layout":{"type":"default"}} -->
<div class="wp-block-group hp-strip"><!-- wp:paragraph {"className":"hp-eyebrow"} -->
<p class="hp-eyebrow"><?php echo esc_html( hyoban_partners_t( 'deck_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"className":"hp-h2"} -->
<h2 class="wp-block-heading hp-h2"><?php echo esc_html( hyoban_partners_t( 'deck_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-sheets sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheets sp-stagger"><!-- wp:group {"className":"hp-sheet sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><strong><?php echo esc_html( hyoban_partners_t( 'deck_1_lead' ) ); ?></strong> <?php echo esc_html( hyoban_partners_t( 'deck_1_body' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-sheet sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><strong><?php echo esc_html( hyoban_partners_t( 'deck_2_lead' ) ); ?></strong> <?php echo esc_html( hyoban_partners_t( 'deck_2_body' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-sheet sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><strong><?php echo esc_html( hyoban_partners_t( 'deck_3_lead' ) ); ?></strong> <?php echo esc_html( hyoban_partners_t( 'deck_3_body' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
