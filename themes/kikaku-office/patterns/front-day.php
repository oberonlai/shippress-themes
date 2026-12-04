<?php
/**
 * Title: Home: one working session, photo beside the schedule list
 * Slug: kikaku-office/front-day
 * Categories: kikaku-office
 * Keywords: consulting, startup
 * Viewport Width: 1440
 * Description: Grey band with a photograph and a six-hour schedule as a definition list, then three square icon boxes for what you bring.
 */
?>
<!-- wp:group {"className":"kk-sec kk-day","tagName":"section","anchor":"day","align":"full","layout":{"type":"default"}} -->
<section id="day" class="wp-block-group alignfull kk-sec kk-day"><!-- wp:group {"className":"kk-day__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-day__in"><!-- wp:group {"className":"kk-day__pic sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kk-day__pic sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo kikaku_office_img( 'w1-table.webp' ); ?>" alt="<?php echo kikaku_office_a( 'alt_w1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-day__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kk-day__txt"><!-- wp:paragraph {"className":"kk-eyebrow kk-eyebrow--g"} -->
<p class="kk-eyebrow kk-eyebrow--g"><?php echo esc_html( kikaku_office_t( 'dy_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"kk-h2"} -->
<h2 class="wp-block-heading kk-h2"><?php echo esc_html( kikaku_office_t( 'dy_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'dy_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<dl class="kk-dl"><div class="kk-dl__r"><dt><?php echo esc_html( kikaku_office_t( 't0' ) ); ?></dt><dd><?php echo esc_html( kikaku_office_t( 'tt0' ) ); ?></dd></div><div class="kk-dl__r"><dt><?php echo esc_html( kikaku_office_t( 't1' ) ); ?></dt><dd><?php echo esc_html( kikaku_office_t( 'tt1' ) ); ?></dd></div><div class="kk-dl__r"><dt><?php echo esc_html( kikaku_office_t( 't2' ) ); ?></dt><dd><?php echo esc_html( kikaku_office_t( 'tt2' ) ); ?></dd></div><div class="kk-dl__r"><dt><?php echo esc_html( kikaku_office_t( 't3' ) ); ?></dt><dd><?php echo esc_html( kikaku_office_t( 'tt3' ) ); ?></dd></div><div class="kk-dl__r"><dt><?php echo esc_html( kikaku_office_t( 't4' ) ); ?></dt><dd><?php echo esc_html( kikaku_office_t( 'tt4' ) ); ?></dd></div><div class="kk-dl__r"><dt><?php echo esc_html( kikaku_office_t( 't5' ) ); ?></dt><dd><?php echo esc_html( kikaku_office_t( 'tt5' ) ); ?></dd></div><div class="kk-dl__r"><dt><?php echo esc_html( kikaku_office_t( 't6' ) ); ?></dt><dd><?php echo esc_html( kikaku_office_t( 'tt6' ) ); ?></dd></div></dl>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kk-bringh"} -->
<p class="kk-bringh"><?php echo esc_html( kikaku_office_t( 'dy_bring' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"kk-bring","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bring"><!-- wp:group {"className":"kk-bring__i","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bring__i"><!-- wp:html -->
<span class="kk-bring__box"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#1E1E1E" stroke-width="1.5" aria-hidden="true"><rect x="6" y="3" width="12" height="18" rx="2"/><rect x="8.5" y="6" width="7" height="6" fill="#06C755" stroke="none"/><path d="M10 17h4"/></svg></span>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kk-bring__c"} -->
<p class="kk-bring__c"><?php echo esc_html( kikaku_office_t( 'b1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-bring__i","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bring__i"><!-- wp:html -->
<span class="kk-bring__box"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#1E1E1E" stroke-width="1.5" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 6l9 7 9-7"/></svg></span>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kk-bring__c"} -->
<p class="kk-bring__c"><?php echo esc_html( kikaku_office_t( 'b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-bring__i","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bring__i"><!-- wp:html -->
<span class="kk-bring__box"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#1E1E1E" stroke-width="1.5" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="1"/><path d="M12 16v4M8 20h8"/></svg></span>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kk-bring__c"} -->
<p class="kk-bring__c"><?php echo esc_html( kikaku_office_t( 'b3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"kk-when"} -->
<p class="kk-when"><?php echo esc_html( kikaku_office_t( 'dy_when' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
