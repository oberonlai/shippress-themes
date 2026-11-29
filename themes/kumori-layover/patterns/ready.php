<?php
/**
 * Title: Ready in the room: cross-fade slider and checklist
 * Slug: kumori-layover/ready
 * Categories: kumori-layover
 * Viewport Width: 1440
 * Description: A 3:2 cross-fade photo slider with pager dots beside the eight things ready in the room, as a ruled icon list.
 */
?>
<!-- wp:group {"anchor":"ready","tagName":"section","className":"kl-sec kl-ready","layout":{"type":"default"}} -->
<section id="ready" class="wp-block-group kl-sec kl-ready"><!-- wp:group {"className":"kl-ready__in","layout":{"type":"default"}} -->
<div class="wp-block-group kl-ready__in"><!-- wp:group {"className":"kl-ready__slider sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-ready__slider sp-reveal sp-reveal--up"><!-- wp:group {"className":"kl-fade kl-fade--room","layout":{"type":"default"}} -->
<div class="wp-block-group kl-fade kl-fade--room"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kl-fade__f kl-fade__f--alt"} -->
<figure class="wp-block-image size-full kl-fade__f kl-fade__f--alt"><img src="<?php echo kumori_layover_img( 'p10-door-seal.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p10' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kl-fade__f kl-fade__f--alt"} -->
<figure class="wp-block-image size-full kl-fade__f kl-fade__f--alt"><img src="<?php echo kumori_layover_img( 'p11-valet-stand.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p11' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kl-fade__f"} -->
<figure class="wp-block-image size-full kl-fade__f"><img src="<?php echo kumori_layover_img( 'p12-bedside.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p12' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="kl-dots" aria-hidden="true"><span></span><span></span><span></span></div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-ready__copy sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-ready__copy sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"kl-h2"} -->
<h2 class="wp-block-heading kl-h2"><?php echo esc_html( kumori_layover_t( 'rdy_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-body"} -->
<p class="kl-body"><?php echo esc_html( kumori_layover_t( 'rdy_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<ul class="kl-ready__list"><li><?php echo kumori_layover_icon( 'curtain', 'kl-ico kl-ico--ready' ); ?><span><?php echo esc_html( kumori_layover_t( 'r1' ) ); ?></span></li><li><?php echo kumori_layover_icon( 'thermo', 'kl-ico kl-ico--ready' ); ?><span><?php echo esc_html( kumori_layover_t( 'r2' ) ); ?></span></li><li><?php echo kumori_layover_icon( 'phone', 'kl-ico kl-ico--ready' ); ?><span><?php echo esc_html( kumori_layover_t( 'r3' ) ); ?></span></li><li><?php echo kumori_layover_icon( 'hanger', 'kl-ico kl-ico--ready' ); ?><span><?php echo esc_html( kumori_layover_t( 'r4' ) ); ?></span></li><li><?php echo kumori_layover_icon( 'iron', 'kl-ico kl-ico--ready' ); ?><span><?php echo esc_html( kumori_layover_t( 'r5' ) ); ?></span></li><li><?php echo kumori_layover_icon( 'bottle', 'kl-ico kl-ico--ready' ); ?><span><?php echo esc_html( kumori_layover_t( 'r6' ) ); ?></span></li><li><?php echo kumori_layover_icon( 'meal', 'kl-ico kl-ico--ready' ); ?><span><?php echo esc_html( kumori_layover_t( 'r7' ) ); ?></span></li><li><?php echo kumori_layover_icon( 'moon', 'kl-ico kl-ico--ready' ); ?><span><?php echo esc_html( kumori_layover_t( 'r8' ) ); ?></span></li></ul>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"kl-more"} -->
<p class="kl-more"><a href="<?php echo esc_url( home_url( '/rooms/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'rdy_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
