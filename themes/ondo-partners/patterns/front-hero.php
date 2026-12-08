<?php
/**
 * Title: Front: split hero with a strip of printed plan pages and the stats panel
 * Slug: ondo-partners/front-hero
 * Categories: ondo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Split first screen: a pale text half with a label, the title, a lede and one slate button; a solid slate field with ghost keywords, a sliding strip of four framed photographs of printed plan pages, dots and a pause disc; and an ink stats panel lapping the foot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"on-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull on-hero"><!-- wp:group {"className":"on-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group on-hero__text"><!-- wp:paragraph {"className":"on-label"} -->
<p class="on-label"><?php echo esc_html( ondo_partners_t( 'hero_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"display","className":"on-h1"} -->
<h1 class="wp-block-heading on-h1 has-display-font-size"><?php echo esc_html( ondo_partners_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"on-lede"} -->
<p class="on-lede"><?php echo esc_html( ondo_partners_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"on-btns"} -->
<div class="wp-block-buttons on-btns"><!-- wp:button {"className":"on-btn"} -->
<div class="wp-block-button on-btn"><a class="wp-block-button__link wp-element-button" href="/commission/"><?php echo esc_html( ondo_partners_t( 'cta_commission' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-hero__field sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group on-hero__field sp-parallax"><!-- wp:html -->
<div class="sp-parallax__layer on-ghost" aria-hidden="true"><span class="on-ghost__w on-ghost__w--a">FINANCED EMISSIONS</span><span class="on-ghost__w on-ghost__w--b">SCOPE 3</span><span class="on-ghost__w on-ghost__w--c">2030</span><span class="on-ghost__w on-ghost__w--d">PATHWAY</span><span class="on-ghost__w on-ghost__w--e">INTENSITY</span><span class="on-ghost__w on-ghost__w--f">DISCLOSURE · AGM</span></div>
<!-- /wp:html --><!-- wp:group {"className":"on-strip","layout":{"type":"default"}} -->
<div class="wp-block-group on-strip"><!-- wp:group {"className":"on-strip__viewport","layout":{"type":"default"}} -->
<div class="wp-block-group on-strip__viewport"><!-- wp:group {"className":"on-strip__track","layout":{"type":"default"}} -->
<div class="wp-block-group on-strip__track"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"on-frame"} -->
<figure class="wp-block-image size-large on-frame"><img src="<?php echo ondo_partners_img( 'img-01.webp' ); ?>" alt="<?php echo ondo_partners_a( 'alt_img01' ); ?>"/><figcaption class="wp-element-caption"><?php echo ondo_partners_t( 'cap1_a' ); ?><br><em><?php echo ondo_partners_t( 'cap1_b' ); ?></em></figcaption></figure>
<!-- /wp:image --><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"on-frame"} -->
<figure class="wp-block-image size-large on-frame"><img src="<?php echo ondo_partners_img( 'img-02.webp' ); ?>" alt="<?php echo ondo_partners_a( 'alt_img02' ); ?>"/><figcaption class="wp-element-caption"><?php echo ondo_partners_t( 'cap2_a' ); ?><br><em><?php echo ondo_partners_t( 'cap2_b' ); ?></em></figcaption></figure>
<!-- /wp:image --><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"on-frame"} -->
<figure class="wp-block-image size-large on-frame"><img src="<?php echo ondo_partners_img( 'img-03.webp' ); ?>" alt="<?php echo ondo_partners_a( 'alt_img03' ); ?>"/><figcaption class="wp-element-caption"><?php echo ondo_partners_t( 'cap3_a' ); ?><br><em><?php echo ondo_partners_t( 'cap3_b' ); ?></em></figcaption></figure>
<!-- /wp:image --><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"on-frame"} -->
<figure class="wp-block-image size-large on-frame"><img src="<?php echo ondo_partners_img( 'img-04.webp' ); ?>" alt="<?php echo ondo_partners_a( 'alt_img04' ); ?>"/><figcaption class="wp-element-caption"><?php echo ondo_partners_t( 'cap4_a' ); ?><br><em><?php echo ondo_partners_t( 'cap4_b' ); ?></em></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="on-pager"><span class="on-pager__dots"><?php for ( $i = 1; $i <= 4; $i++ ) : ?><button type="button" class="on-pager__dot<?php echo 1 === $i ? ' is-on' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( ondo_partners_t( 'strip_goto' ), $i ) ); ?>"></button><?php endfor; ?></span><button type="button" class="on-pager__pause" aria-pressed="false" aria-label="<?php echo ondo_partners_a( 'strip_pause' ); ?>" data-pause="<?php echo ondo_partners_a( 'strip_pause' ); ?>" data-play="<?php echo ondo_partners_a( 'strip_play' ); ?>"><i></i><i></i></button></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"on-statswrap","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull on-statswrap"><!-- wp:group {"className":"on-stats","layout":{"type":"default"}} -->
<div class="wp-block-group on-stats"><!-- wp:group {"className":"on-stats__label","layout":{"type":"default"}} -->
<div class="wp-block-group on-stats__label"><!-- wp:html -->
<svg class="on-stats__ring" width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><circle cx="9" cy="9" r="7.5"/><path d="M9 8v5M9 5.2v.1" stroke-linecap="round"/></svg>
<!-- /wp:html --><!-- wp:paragraph {"className":"on-stats__t"} -->
<p class="on-stats__t"><?php echo esc_html( ondo_partners_t( 'stats_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-stats__s"} -->
<p class="on-stats__s"><?php echo esc_html( ondo_partners_t( 'stats_asof' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-stats__cells","layout":{"type":"default"}} -->
<div class="wp-block-group on-stats__cells"><!-- wp:group {"className":"on-stat","layout":{"type":"default"}} -->
<div class="wp-block-group on-stat"><!-- wp:paragraph {"className":"on-stat__n sp-count"} -->
<p class="on-stat__n sp-count">41</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-stat__l"} -->
<p class="on-stat__l"><?php echo esc_html( ondo_partners_t( 'stat1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-stat","layout":{"type":"default"}} -->
<div class="wp-block-group on-stat"><!-- wp:paragraph {"className":"on-stat__n sp-count"} -->
<p class="on-stat__n sp-count">9</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-stat__l"} -->
<p class="on-stat__l"><?php echo esc_html( ondo_partners_t( 'stat2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-stat","layout":{"type":"default"}} -->
<div class="wp-block-group on-stat"><!-- wp:paragraph {"className":"on-stat__n sp-count"} -->
<p class="on-stat__n sp-count">118</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-stat__l"} -->
<p class="on-stat__l"><?php echo esc_html( ondo_partners_t( 'stat3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-stat","layout":{"type":"default"}} -->
<div class="wp-block-group on-stat"><!-- wp:paragraph {"className":"on-stat__n sp-count"} -->
<p class="on-stat__n sp-count">23</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-stat__l"} -->
<p class="on-stat__l"><?php echo esc_html( ondo_partners_t( 'stat4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
