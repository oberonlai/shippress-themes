<?php
/**
 * Title: Home: pinned photo close with the CTA
 * Slug: shitagaki-desk/front-close
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed jury-table photo with sp-parallax and a white card: stepped "SEND / ONE DRAFT.", the bracket CTA and the email.
 */
?>
<!-- wp:cover {"url":"<?php echo shitagaki_desk_img( 'jury-table.webp' ); ?>","dimRatio":20,"customOverlayColor":"#121119","isUserOverlayColor":true,"minHeight":78,"minHeightUnit":"vh","contentPosition":"center left","align":"full","anchor":"send","className":"sd-close sp-parallax","layout":{"type":"constrained"}} -->
<div id="send" class="wp-block-cover alignfull has-custom-content-position is-position-center-left sd-close sp-parallax" style="min-height:78vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-20 has-background-dim" style="background-color:#121119"></span><img class="wp-block-cover__image-background" alt="<?php echo shitagaki_desk_a( 'alt_jury-table' ); ?>" src="<?php echo shitagaki_desk_img( 'jury-table.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:group {"className":"sd-card","layout":{"type":"default"}} -->
<div class="wp-block-group sd-card"><!-- wp:html -->
<h2 class="sd-name sd-name--card"><span class="sd-name__l1"><?php echo esc_html( shitagaki_desk_t( 'close_n1' ) ); ?></span><span class="sd-name__l2"><?php echo esc_html( shitagaki_desk_t( 'close_n2' ) ); ?></span></h2>
<!-- /wp:html --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'close_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"sd-btns"} -->
<div class="wp-block-buttons sd-btns"><!-- wp:button {"className":"sd-cta"} -->
<div class="wp-block-button sd-cta"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( shitagaki_desk_t( 'cta_review' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"sd-card__mail"} -->
<p class="sd-card__mail"><?php echo esc_html( shitagaki_desk_t( 'close_mail' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
