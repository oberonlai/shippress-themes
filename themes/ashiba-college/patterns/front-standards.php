<?php
/**
 * Title: Home: standards over a full-bleed photograph in parallax
 * Slug: ashiba-college/front-standards
 * Categories: ashiba-college
 * Keywords: scaffolding, training, working at height
 * Viewport Width: 1440
 * Description: A full-bleed photograph of the indoor hall that moves slowly behind a left column of text: a serif title, a paragraph and five ruled standards.
 */
?>
<!-- wp:cover {"url":"<?php echo ashiba_college_img( 'img-12-hall.webp' ); ?>","dimRatio":40,"overlayColor":"ink","minHeight":620,"minHeightUnit":"px","isDark":true,"align":"full","className":"ac-standards sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull ac-standards sp-parallax" style="min-height:620px"><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-40 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo ashiba_college_a( 'alt_img12' ); ?>" src="<?php echo ashiba_college_img( 'img-12-hall.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"ac-in ac-standards__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-standards__in"><!-- wp:group {"className":"ac-standards__box","layout":{"type":"default"}} -->
<div class="wp-block-group ac-standards__box"><!-- wp:paragraph {"className":"ac-eyebrow ac-eyebrow--dark"} -->
<p class="ac-eyebrow ac-eyebrow--dark"><?php echo esc_html( ashiba_college_t( 'std_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ac-h2 ac-h2--band"} -->
<h2 class="wp-block-heading ac-h2 ac-h2--band"><?php echo esc_html( ashiba_college_t( 'std_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-standards__p"} -->
<p class="ac-standards__p"><?php echo esc_html( ashiba_college_t( 'std_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ac-rules","layout":{"type":"default"}} -->
<div class="wp-block-group ac-rules"><!-- wp:paragraph {"className":"ac-rules__i"} -->
<p class="ac-rules__i"><?php echo esc_html( ashiba_college_t( 'rule1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-rules__i"} -->
<p class="ac-rules__i"><?php echo esc_html( ashiba_college_t( 'rule2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-rules__i"} -->
<p class="ac-rules__i"><?php echo esc_html( ashiba_college_t( 'rule3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-rules__i"} -->
<p class="ac-rules__i"><?php echo esc_html( ashiba_college_t( 'rule4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-rules__i"} -->
<p class="ac-rules__i"><?php echo esc_html( ashiba_college_t( 'rule5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
