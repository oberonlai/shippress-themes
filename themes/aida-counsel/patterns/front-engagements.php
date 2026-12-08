<?php
/**
 * Title: Front: engagements and fee table
 * Slug: aida-counsel/front-engagements
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Band head "Engagements", then the six engagements as a full-width ruled fee table (engagement, what it includes, fee; stacked rows on small screens) and a link to the terms.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ac-sec ac-engage","anchor":"engagements","layout":{"type":"default"}} -->
<section id="engagements" class="wp-block-group alignfull ac-sec ac-engage"><!-- wp:group {"className":"ac-band__head","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__head"><!-- wp:heading {"level":2,"fontSize":"band","className":"ac-band__word sp-reveal sp-reveal--mask"} -->
<h2 class="wp-block-heading ac-band__word sp-reveal sp-reveal--mask has-band-font-size"><?php echo esc_html( aida_counsel_t( 'eng_word' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-band__label"} -->
<p class="ac-band__label"><?php echo esc_html( aida_counsel_t( 'eng_label' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-band__intro","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__intro"><!-- wp:paragraph {"className":"ac-band__lede"} -->
<p class="ac-band__lede"><?php echo esc_html( aida_counsel_t( 'eng_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-band__stack"} -->
<p class="ac-band__stack"><?php echo aida_counsel_lines( 'eng_stack' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in"><!-- wp:table {"className":"ac-fees"} -->
<figure class="wp-block-table ac-fees"><table><thead><tr><th><?php echo esc_html( aida_counsel_t( 'fee_h1' ) ); ?></th><th><?php echo esc_html( aida_counsel_t( 'fee_h2' ) ); ?></th><th><?php echo esc_html( aida_counsel_t( 'fee_h3' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( aida_counsel_t( 'fee1_n' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee1_d' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( aida_counsel_t( 'fee2_n' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee2_d' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( aida_counsel_t( 'fee3_n' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee3_d' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( aida_counsel_t( 'fee4_n' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee4_d' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( aida_counsel_t( 'fee5_n' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee5_d' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee5_p' ) ); ?></td></tr><tr><td><?php echo esc_html( aida_counsel_t( 'fee6_n' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee6_d' ) ); ?></td><td><?php echo esc_html( aida_counsel_t( 'fee6_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:paragraph {"className":"ac-textlink ac-engage__terms"} -->
<p class="ac-textlink ac-engage__terms"><a href="/engagements/#terms"><?php echo esc_html( aida_counsel_t( 'eng_terms' ) ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
