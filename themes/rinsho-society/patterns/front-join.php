<?php
/**
 * Title: Front: join the society
 * Slug: rinsho-society/front-join
 * Categories: rinsho-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: The single conversion: a white panel with the join tab docked in its top-right corner, the reasons to join, a four-step process, a photograph, a full-width fee table and the join pill.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rs-join","layout":{"type":"default"},"anchor":"join"} -->
<section id="join" class="wp-block-group alignfull rs-join"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:group {"className":"rs-joinpanel","layout":{"type":"default"}} -->
<div class="wp-block-group rs-joinpanel"><!-- wp:paragraph {"className":"rs-jointab rs-jointab--dock"} -->
<p class="rs-jointab rs-jointab--dock"><a class="rs-jointab__link" href="/membership/" aria-label="<?php echo esc_attr( rinsho_society_t( 'a3f8e87c5' ) ); ?>"><span class="rs-jointab__long"><?php echo wp_kses_post( rinsho_society_t( 'k3f8e87c5' ) ); ?></span><span class="rs-jointab__short" aria-hidden="true"><?php echo wp_kses_post( rinsho_society_t( 'ka286d999' ) ); ?></span><svg class="rs-arrow" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><circle cx="10" cy="10" r="8.5"/><path d="M6.5 10h7M10.5 7l3 3-3 3"/></svg></a></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"rs-join__top","layout":{"type":"default"}} -->
<div class="wp-block-group rs-join__top"><!-- wp:group {"className":"rs-join__text","layout":{"type":"default"}} -->
<div class="wp-block-group rs-join__text"><!-- wp:heading {"className":"rs-h2"} -->
<h2 class="wp-block-heading rs-h2"><?php echo wp_kses_post( rinsho_society_t( 'ka8d6a766' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body"><?php echo wp_kses_post( rinsho_society_t( 'ka734be3e' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-join__photo","layout":{"type":"default"}} -->
<div class="wp-block-group rs-join__photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo rinsho_society_img( 'badge-lanyard.webp' ); ?>" alt="<?php echo esc_attr( 'A blank name badge on a mauve lanyard rests on a booklet.' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:list {"ordered":true,"className":"rs-steps"} -->
<ol class="wp-block-list rs-steps"><!-- wp:list-item -->
<li><?php echo wp_kses_post( rinsho_society_t( 'k309815f3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo wp_kses_post( rinsho_society_t( 'k4785cea9' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo wp_kses_post( rinsho_society_t( 'kfae7e772' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo wp_kses_post( rinsho_society_t( 'kf2c55266' ) ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->
<!-- wp:table {"className":"rs-fees","hasFixedLayout":false} -->
<figure class="wp-block-table rs-fees"><table><thead><tr><th><?php echo wp_kses_post( rinsho_society_t( 'k064c2251' ) ); ?></th><th><?php echo wp_kses_post( rinsho_society_t( 'k536cabce' ) ); ?></th></tr></thead><tbody><tr><td><?php echo wp_kses_post( rinsho_society_t( 'k31e52e83' ) ); ?></td><td><?php echo wp_kses_post( rinsho_society_t( 'kc8ed2ed3' ) ); ?></td></tr><tr><td><?php echo wp_kses_post( rinsho_society_t( 'k1cf16826' ) ); ?></td><td><?php echo wp_kses_post( rinsho_society_t( 'kb728e8f5' ) ); ?></td></tr><tr><td><?php echo wp_kses_post( rinsho_society_t( 'kebeee278' ) ); ?></td><td><?php echo wp_kses_post( rinsho_society_t( 'kd6c4f65c' ) ); ?></td></tr><tr><td><?php echo wp_kses_post( rinsho_society_t( 'k2de20788' ) ); ?></td><td>€120</td></tr><tr><td><?php echo wp_kses_post( rinsho_society_t( 'kde2a4046' ) ); ?></td><td>€390</td></tr><tr><td><?php echo wp_kses_post( rinsho_society_t( 'ke681c717' ) ); ?></td><td>€560</td></tr></tbody></table></figure>
<!-- /wp:table -->
<!-- wp:buttons {"className":"rs-cta rs-cta--join"} -->
<div class="wp-block-buttons rs-cta rs-cta--join"><!-- wp:button {"className":"rs-pill"} -->
<div class="wp-block-button rs-pill"><a class="wp-block-button__link wp-element-button" href="/membership/"><?php echo wp_kses_post( rinsho_society_t( 'k3f8e87c5' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
