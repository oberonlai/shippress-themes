<?php
/**
 * Title: Home: two grey notice panels
 * Slug: ashiba-college/front-notices
 * Categories: ashiba-college
 * Keywords: scaffolding, training, working at height
 * Viewport Width: 1440
 * Description: Two soft grey rounded panels, ten pixels from the edges, with the next group intake and this week's ticket assessments.
 */
?>
<!-- wp:group {"className":"ac-notices","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-notices"><!-- wp:group {"className":"ac-notice","layout":{"type":"default"}} -->
<div class="wp-block-group ac-notice"><!-- wp:paragraph {"className":"ac-notice__l1"} -->
<p class="ac-notice__l1"><span class="ac-chip"><?php echo esc_html( ashiba_college_t( 'nt1_chip' ) ); ?></span> <?php echo esc_html( ashiba_college_t( 'nt1_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-notice__l2"} -->
<p class="ac-notice__l2"><?php echo esc_html( ashiba_college_t( 'nt1_l2' ) ); ?> <a href="<?php echo ashiba_college_url( '/courses/' ); ?>"><?php echo esc_html( ashiba_college_t( 'nt1_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-notice","layout":{"type":"default"}} -->
<div class="wp-block-group ac-notice"><!-- wp:paragraph {"className":"ac-notice__l1"} -->
<p class="ac-notice__l1"><span class="ac-chip"><?php echo esc_html( ashiba_college_t( 'nt2_chip' ) ); ?></span> <?php echo esc_html( ashiba_college_t( 'nt2_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-notice__l2"} -->
<p class="ac-notice__l2"><?php echo esc_html( ashiba_college_t( 'nt2_l2' ) ); ?> <a href="<?php echo ashiba_college_url( '/tickets/' ); ?>"><?php echo esc_html( ashiba_college_t( 'nt2_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
