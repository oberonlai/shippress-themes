<?php
/**
 * Title: Page: Early access
 * Slug: tejun-check/page-early-access
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Description: Early access (newsletter) page: dark head with the arrow-tab button, who the pilot is for, an included-items tick sheet, the six-item terms table, the email request slot and what happens next.
 */
?>
<!-- wp:group {"className":"tj-pagehead tj-dark","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-pagehead tj-dark"><!-- wp:html -->
<div class="tj-arcwrap tj-pagehead__arcwrap sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><div class="tj-arc tj-arc--stone"></div></div></div>
<div class="tj-discwrap tj-pagehead__disc sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><span class="tj-disc tj-disc--rust"></span></div></div>
<!-- /wp:html --><!-- wp:group {"className":"tj-in tj-pagehead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-pagehead__grid"><!-- wp:group {"className":"tj-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group tj-pagehead__text"><!-- wp:paragraph {"className":"tj-eyebrow"} -->
<p class="tj-eyebrow"><?php echo esc_html( tejun_check_t( 'nav_early' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"tj-h1"} -->
<h1 class="wp-block-heading tj-h1"><?php echo esc_html( tejun_check_t( 'ea_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-lead"} -->
<p class="tj-lead"><?php echo esc_html( tejun_check_t( 'ea_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="tj-btn" href="#ask"><span class="tj-btn__flag"><?php echo esc_html( tejun_check_t( 'cta_flag' ) ); ?></span><span class="tj-btn__label"><?php echo esc_html( tejun_check_t( 'cta' ) ); ?></span><span class="tj-btn__tab" aria-hidden="true"><svg viewBox="0 0 12 12" width="8" height="8" aria-hidden="true" focusable="false"><path d="M4 1.5 8.5 6 4 10.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tj-pagehead__photo"} -->
<figure class="wp-block-image size-full tj-pagehead__photo"><img src="<?php echo tejun_check_img( 'p17-kit.webp' ); ?>" alt="<?php echo esc_attr( tejun_check_t( 'alt_p17' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ea_h_who' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ea_who_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ea_who_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--white"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:html -->
<p class="tj-slash"><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M2 1 10 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg><span><?php echo esc_html( tejun_check_t( 'ea_cap' ) ); ?></span><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M10 1 2 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tj-h2 tj-h2--c"} -->
<h2 class="wp-block-heading tj-h2 tj-h2--c"><?php echo esc_html( tejun_check_t( 'ea_h_inc' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sheet tj-sheet--narrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sheet tj-sheet--narrow sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ea_inc_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"tj-ticks"} -->
<ul class="wp-block-list tj-ticks"><!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'ea_inc_r1' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'ea_inc_r2' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'ea_inc_r3' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'ea_inc_r4' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'ea_inc_r5' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'ea_inc_r6' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --><!-- wp:paragraph {"className":"tj-body tj-body--after"} -->
<p class="tj-body tj-body--after"><?php echo esc_html( tejun_check_t( 'ea_inc_after' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ea_h_terms' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-body tj-terms__lead"} -->
<p class="tj-body tj-terms__lead"><?php echo esc_html( tejun_check_t( 'ea_terms_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tj-sheet tj-terms__sheet","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sheet tj-terms__sheet"><!-- wp:html -->
<table class="tj-terms__table"><thead><tr><th scope="col"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></th><th scope="col"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></th></tr></thead><tbody><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't1_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't1_price' ) ); ?></td></tr><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't2_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't2_price' ) ); ?></td></tr><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't3_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't3_price' ) ); ?></td></tr><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't4_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't4_price' ) ); ?></td></tr><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't5_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't5_price' ) ); ?></td></tr><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't6_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't6_price' ) ); ?></td></tr></tbody></table>
<!-- /wp:html --><!-- wp:list {"className":"tj-ticks"} -->
<ul class="wp-block-list tj-ticks"><!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 't_row1' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 't_row2' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--white tj-sec--ask","tagName":"section","anchor":"ask","align":"full","layout":{"type":"default"}} -->
<section id="ask" class="wp-block-group alignfull tj-sec tj-sec--white tj-sec--ask"><!-- wp:group {"className":"tj-in tj-ask__in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-ask__in"><!-- wp:group {"className":"tj-ask tj-dark","layout":{"type":"default"}} -->
<div class="wp-block-group tj-ask tj-dark"><!-- wp:heading {"level":2,"className":"tj-h2 tj-h2--w"} -->
<h2 class="wp-block-heading tj-h2 tj-h2--w"><?php echo esc_html( tejun_check_t( 'ea_ask_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-close__p"} -->
<p class="tj-close__p"><?php echo esc_html( tejun_check_t( 'ea_ask_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tj-nl","layout":{"type":"default"}} -->
<div class="wp-block-group tj-nl"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'early@tejun-check.example',
	'label'   => tejun_check_t( 'forms_email' ),
	'submit'  => tejun_check_t( 'forms_subscribe' ),
	'notice'  => tejun_check_t( 'forms_mail_notice' ),
	'subject' => tejun_check_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ea_h_after' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ea_after_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ea_after_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
