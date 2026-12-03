<?php
/**
 * Title: Home: questions
 * Slug: tsutaeru-bureau/front-faq
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: White panel with a caps heading, a short red rule and six details rows with red plus markers.
 */
?>
<!-- wp:group {"className":"tb-faqsec","tagName":"section","align":"full","anchor":"faq","layout":{"type":"default"}} -->
<section id="faq" class="wp-block-group alignfull tb-faqsec">
<!-- wp:group {"className":"tb-faqsec__in tb-in","layout":{"type":"default"}} -->
<div class="wp-block-group tb-faqsec__in tb-in">
<!-- wp:group {"className":"tb-faq","layout":{"type":"default"}} -->
<div class="wp-block-group tb-faq">
<!-- wp:heading {"level":2,"className":"tb-faq__h"} -->
<h2 class="wp-block-heading tb-faq__h"><?php echo esc_html( tsutaeru_bureau_t( 'fq_title' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-rule tb-rule--red"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-rule tb-rule--red"/>
<!-- /wp:separator --><!-- wp:html -->
<details class="tb-faq__row"><summary class="tb-faq__q"><span class="tb-faq__plus" aria-hidden="true">+</span><span><?php echo esc_html( tsutaeru_bureau_t( 'fq1_q' ) ); ?></span></summary><p class="tb-faq__a"><?php echo esc_html( tsutaeru_bureau_t( 'fq1_a' ) ); ?></p></details><details class="tb-faq__row"><summary class="tb-faq__q"><span class="tb-faq__plus" aria-hidden="true">+</span><span><?php echo esc_html( tsutaeru_bureau_t( 'fq2_q' ) ); ?></span></summary><p class="tb-faq__a"><?php echo esc_html( tsutaeru_bureau_t( 'fq2_a' ) ); ?></p></details><details class="tb-faq__row"><summary class="tb-faq__q"><span class="tb-faq__plus" aria-hidden="true">+</span><span><?php echo esc_html( tsutaeru_bureau_t( 'fq3_q' ) ); ?></span></summary><p class="tb-faq__a"><?php echo esc_html( tsutaeru_bureau_t( 'fq3_a' ) ); ?></p></details><details class="tb-faq__row"><summary class="tb-faq__q"><span class="tb-faq__plus" aria-hidden="true">+</span><span><?php echo esc_html( tsutaeru_bureau_t( 'fq4_q' ) ); ?></span></summary><p class="tb-faq__a"><?php echo esc_html( tsutaeru_bureau_t( 'fq4_a' ) ); ?></p></details><details class="tb-faq__row"><summary class="tb-faq__q"><span class="tb-faq__plus" aria-hidden="true">+</span><span><?php echo esc_html( tsutaeru_bureau_t( 'fq5_q' ) ); ?></span></summary><p class="tb-faq__a"><?php echo esc_html( tsutaeru_bureau_t( 'fq5_a' ) ); ?></p></details><details class="tb-faq__row"><summary class="tb-faq__q"><span class="tb-faq__plus" aria-hidden="true">+</span><span><?php echo esc_html( tsutaeru_bureau_t( 'fq6_q' ) ); ?></span></summary><p class="tb-faq__a"><?php echo esc_html( tsutaeru_bureau_t( 'fq6_a' ) ); ?></p></details>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
