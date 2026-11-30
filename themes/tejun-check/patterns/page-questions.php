<?php
/**
 * Title: Page: Questions
 * Slug: tejun-check/page-questions
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Description: Questions page: dark head on a stone arc, dark tailed chips as a group index over a grey sheet with twelve answers in three groups, and the terms table.
 */
?>
<!-- wp:group {"className":"tj-pagehead tj-dark","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-pagehead tj-dark"><!-- wp:html -->
<div class="tj-arcwrap tj-pagehead__arcwrap sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><div class="tj-arc tj-arc--stone"></div></div></div>
<div class="tj-discwrap tj-pagehead__disc sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><span class="tj-disc tj-disc--rust"></span></div></div>
<!-- /wp:html --><!-- wp:group {"className":"tj-in tj-pagehead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-pagehead__grid"><!-- wp:group {"className":"tj-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group tj-pagehead__text"><!-- wp:paragraph {"className":"tj-eyebrow"} -->
<p class="tj-eyebrow"><?php echo esc_html( tejun_check_t( 'nav_faq' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"tj-h1"} -->
<h1 class="wp-block-heading tj-h1"><?php echo esc_html( tejun_check_t( 'qs_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-lead"} -->
<p class="tj-lead"><?php echo esc_html( tejun_check_t( 'qs_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tj-pagehead__photo"} -->
<figure class="wp-block-image size-full tj-pagehead__photo"><img src="<?php echo tejun_check_img( 'p10-supervisor-line.webp' ); ?>" alt="<?php echo esc_attr( tejun_check_t( 'alt_p10' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-questions tj-questions--page","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-questions tj-questions--page"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:group {"className":"tj-sheet tj-sheet--grey tj-faq tj-faq--page","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sheet tj-sheet--grey tj-faq tj-faq--page"><!-- wp:html -->
<p class="tj-slash"><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M2 1 10 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg><span><?php echo esc_html( tejun_check_t( 'q_cap' ) ); ?></span><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M10 1 2 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'qs_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-chips","layout":{"type":"default"}} -->
<div class="wp-block-group tj-chips"><!-- wp:html -->
<a class="tj-chip" href="#qg1"><?php echo esc_html( tejun_check_t( 'qs_g1' ) ); ?><svg class="tj-chip__tail" viewBox="0 0 10 10" width="10" height="10" aria-hidden="true" focusable="false"><path d="M0 0h10L0 10z" fill="#333333"/></svg></a>
<!-- /wp:html --><!-- wp:html -->
<a class="tj-chip" href="#qg2"><?php echo esc_html( tejun_check_t( 'qs_g2' ) ); ?><svg class="tj-chip__tail" viewBox="0 0 10 10" width="10" height="10" aria-hidden="true" focusable="false"><path d="M0 0h10L0 10z" fill="#333333"/></svg></a>
<!-- /wp:html --><!-- wp:html -->
<a class="tj-chip" href="#qg3"><?php echo esc_html( tejun_check_t( 'qs_g3' ) ); ?><svg class="tj-chip__tail" viewBox="0 0 10 10" width="10" height="10" aria-hidden="true" focusable="false"><path d="M0 0h10L0 10z" fill="#333333"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-qblock","layout":{"type":"default"}} -->
<div class="wp-block-group tj-qblock"><!-- wp:heading {"level":3,"className":"tj-h3 tj-qgroup","anchor":"qg1"} -->
<h3 class="wp-block-heading tj-h3 tj-qgroup" id="qg1"><?php echo esc_html( tejun_check_t( 'qs_g1' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:group {"className":"tj-faq__list","layout":{"type":"default"}} -->
<div class="wp-block-group tj-faq__list"><!-- wp:details {"className":"tj-q"} -->
<details id="qa1" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q1' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a1' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"tj-q"} -->
<details id="qa2" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q2' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a2' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"tj-q"} -->
<details id="qa3" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q3' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a3' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"tj-q"} -->
<details id="qa4" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q4' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a4' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-qblock","layout":{"type":"default"}} -->
<div class="wp-block-group tj-qblock"><!-- wp:heading {"level":3,"className":"tj-h3 tj-qgroup","anchor":"qg2"} -->
<h3 class="wp-block-heading tj-h3 tj-qgroup" id="qg2"><?php echo esc_html( tejun_check_t( 'qs_g2' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:group {"className":"tj-faq__list","layout":{"type":"default"}} -->
<div class="wp-block-group tj-faq__list"><!-- wp:details {"className":"tj-q"} -->
<details id="qa5" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q5' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a5' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"tj-q"} -->
<details id="qa6" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q6' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a6' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"tj-q"} -->
<details id="qa7" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q7' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a7' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"tj-q"} -->
<details id="qa8" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q8' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a8' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"tj-qterms","layout":{"type":"default"}} -->
<div class="wp-block-group tj-qterms"><!-- wp:paragraph {"className":"tj-body tj-qterms__lead"} -->
<p class="tj-body tj-qterms__lead"><?php echo esc_html( tejun_check_t( 'qs_terms_lead' ) ); ?></p>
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
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-qblock","layout":{"type":"default"}} -->
<div class="wp-block-group tj-qblock"><!-- wp:heading {"level":3,"className":"tj-h3 tj-qgroup","anchor":"qg3"} -->
<h3 class="wp-block-heading tj-h3 tj-qgroup" id="qg3"><?php echo esc_html( tejun_check_t( 'qs_g3' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:group {"className":"tj-faq__list","layout":{"type":"default"}} -->
<div class="wp-block-group tj-faq__list"><!-- wp:details {"className":"tj-q"} -->
<details id="qa9" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q9' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a9' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"tj-q"} -->
<details id="qa10" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q10' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a10' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"tj-q"} -->
<details id="qa11" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q11' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a11' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"tj-q"} -->
<details id="qa12" class="wp-block-details tj-q"><summary><?php echo esc_html( tejun_check_t( 'qs_q12' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( tejun_check_t( 'qs_a12' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-endcta","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-endcta"><!-- wp:group {"className":"tj-in tj-endcta__in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-endcta__in"><!-- wp:paragraph {"className":"tj-endcta__t"} -->
<p class="tj-endcta__t"><?php echo esc_html( tejun_check_t( 'end_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="tj-btn" href="<?php echo tejun_check_url( '/early-access/' ); ?>"><span class="tj-btn__flag"><?php echo esc_html( tejun_check_t( 'cta_flag' ) ); ?></span><span class="tj-btn__label"><?php echo esc_html( tejun_check_t( 'cta' ) ); ?></span><span class="tj-btn__tab" aria-hidden="true"><svg viewBox="0 0 12 12" width="8" height="8" aria-hidden="true" focusable="false"><path d="M4 1.5 8.5 6 4 10.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
