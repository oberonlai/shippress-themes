<?php
/**
 * Title: Home: plate grid hero, name below, cobalt stats panel
 * Slug: zusetsu-studio/front-hero
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Five flush photo cells of plates in progress with specimen tags, the studio name and chips below, a client note and the cobalt stats panel.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-hero"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:html -->
<div class="zs-grid"><figure class="zs-cell zs-cell--big sp-parallax" data-zs-stage><div class="sp-parallax__layer zs-cell__layer"><img class="zs-slide is-on" data-zs-slide src="<?php echo zusetsu_studio_img( 'h1.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h1' ); ?>" width="1400" height="933" fetchpriority="high"/><img class="zs-slide zs-slide--b" aria-hidden="true" data-zs-slide src="<?php echo zusetsu_studio_img( 'h6.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h6' ); ?>" width="1400" height="933"/></div><span class="zs-tag zs-slide is-on" data-zs-slide><i aria-hidden="true"></i><?php echo esc_html( zusetsu_studio_t( 'tag_h1' ) ); ?></span><span class="zs-tag zs-slide zs-slide--b" aria-hidden="true" data-zs-slide><i aria-hidden="true"></i><?php echo esc_html( zusetsu_studio_t( 'tag_h6' ) ); ?></span><span class="zs-arrows"><button type="button" class="zs-sqbtn" data-zs-step="-1" aria-label="<?php echo zusetsu_studio_a( 'aria_prev_plate' ); ?>"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m5 12 5-5 5 5"/></svg></button><button type="button" class="zs-sqbtn" data-zs-step="1" aria-label="<?php echo zusetsu_studio_a( 'aria_next_plate' ); ?>"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m5 8 5 5 5-5"/></svg></button></span></figure><figure class="zs-cell zs-cell--s1"><img src="<?php echo zusetsu_studio_img( 'h2.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h2' ); ?>" width="700" height="467" loading="eager"/><span class="zs-tag"><i aria-hidden="true"></i><?php echo esc_html( zusetsu_studio_t( 'tag_h2' ) ); ?></span></figure><figure class="zs-cell zs-cell--s2"><img src="<?php echo zusetsu_studio_img( 'h3.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h3' ); ?>" width="700" height="467" loading="eager"/><span class="zs-tag"><i aria-hidden="true"></i><?php echo esc_html( zusetsu_studio_t( 'tag_h3' ) ); ?></span></figure><figure class="zs-cell zs-cell--s3"><img src="<?php echo zusetsu_studio_img( 'h4.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h4' ); ?>" width="700" height="467" loading="lazy"/><span class="zs-tag"><i aria-hidden="true"></i><?php echo esc_html( zusetsu_studio_t( 'tag_h4' ) ); ?></span></figure><figure class="zs-cell zs-cell--s4"><img src="<?php echo zusetsu_studio_img( 'h5.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h5' ); ?>" width="700" height="467" loading="lazy"/><span class="zs-tag"><i aria-hidden="true"></i><?php echo esc_html( zusetsu_studio_t( 'tag_h5' ) ); ?></span></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"zs-hero__body","layout":{"type":"default"}} -->
<div class="wp-block-group zs-hero__body"><!-- wp:group {"className":"zs-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group zs-hero__text"><!-- wp:html -->
<ul class="zs-chips"><li><?php echo esc_html( zusetsu_studio_t( 'chip_1' ) ); ?></li><li><?php echo esc_html( zusetsu_studio_t( 'chip_2' ) ); ?></li><li><?php echo esc_html( zusetsu_studio_t( 'chip_3' ) ); ?></li></ul>
<!-- /wp:html --><!-- wp:heading {"level":1,"fontSize":"huge","className":"zs-h1"} -->
<h1 class="wp-block-heading zs-h1 has-huge-font-size"><?php echo esc_html( zusetsu_studio_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-sub","fontSize":"lead"} -->
<p class="zs-sub has-lead-font-size"><?php echo esc_html( zusetsu_studio_t( 'hero_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<figure class="zs-quote"><svg class="zs-quote__glyph" viewBox="0 0 120 120" aria-hidden="true" focusable="false"><path fill="#EDEDED" d="M8 70c0-27 14-46 40-52l4 14C38 36 33 44 33 54h19v48H8zM64 70c0-27 14-46 40-52l4 14c-14 4-19 12-19 22h19v48H64z"/></svg><img class="zs-quote__p" src="<?php echo zusetsu_studio_img( 'q1.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_q1' ); ?>" width="128" height="128" loading="eager"/><blockquote><p><?php echo esc_html( zusetsu_studio_t( 'hero_quote' ) ); ?></p><cite><?php echo esc_html( zusetsu_studio_t( 'hero_quote_name' ) ); ?><br><span><?php echo esc_html( zusetsu_studio_t( 'hero_quote_role' ) ); ?></span></cite></blockquote></figure>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-stats","layout":{"type":"default"}} -->
<div class="wp-block-group zs-stats"><!-- wp:html -->
<div class="zs-stats__figs"><div class="zs-stat"><p class="zs-stat__n sp-count">1,240</p><p class="zs-stat__l"><?php echo esc_html( zusetsu_studio_t( 'stat_l1' ) ); ?></p></div><div class="zs-stat"><p class="zs-stat__n sp-count">86</p><p class="zs-stat__l"><?php echo esc_html( zusetsu_studio_t( 'stat_l2' ) ); ?></p></div><div class="zs-stat"><p class="zs-stat__n sp-count">17</p><p class="zs-stat__l"><?php echo esc_html( zusetsu_studio_t( 'stat_l3' ) ); ?></p></div></div>
<!-- /wp:html --><!-- wp:buttons {"className":"zs-btns zs-stats__cta"} -->
<div class="wp-block-buttons zs-btns zs-stats__cta"><!-- wp:button {"className":"zs-btn zs-btn--white zs-btn--arrow"} -->
<div class="wp-block-button zs-btn zs-btn--white zs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( zusetsu_studio_t( 'cta_commission' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
