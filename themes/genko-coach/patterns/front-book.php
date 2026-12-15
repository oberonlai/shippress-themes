<?php
/**
 * Title: Home: start with a draft call
 * Slug: genko-coach/front-book
 * Categories: genko-coach
 * Keywords: booking, newsletter, close
 * Viewport Width: 1440
 * Description: The stone closing block: the draft-call heading, the next window as a short list, the single action, and the window-letter newsletter slot on the dark ground.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"book","className":"gk-sec gk-book","layout":{"type":"default"}} -->
<section id="book" class="wp-block-group alignfull gk-sec gk-book"><!-- wp:group {"className":"gk-book__grid","layout":{"type":"default"}} -->
<div class="wp-block-group gk-book__grid"><!-- wp:group {"className":"gk-book__main","layout":{"type":"default"}} -->
<div class="wp-block-group gk-book__main"><!-- wp:heading {"level":2,"className":"gk-h2"} -->
<h2 class="wp-block-heading gk-h2"><?php echo esc_html( genko_coach_t( 'book_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'book_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"gk-book__facts","layout":{"type":"default"}} -->
<div class="wp-block-group gk-book__facts"><!-- wp:paragraph {"className":"gk-fact"} -->
<p class="gk-fact"><span><?php echo esc_html( genko_coach_t( 'info_k1' ) ); ?></span> <?php echo esc_html( genko_coach_t( 'next_window' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-fact"} -->
<p class="gk-fact"><span><?php echo esc_html( genko_coach_t( 'info_k2' ) ); ?></span> <?php echo esc_html( genko_coach_t( 'info_v2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-fact"} -->
<p class="gk-fact"><span><?php echo esc_html( genko_coach_t( 'info_k3' ) ); ?></span> <?php echo esc_html( genko_coach_t( 'info_v3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"gk-btns"} -->
<div class="wp-block-buttons gk-btns"><!-- wp:button {"className":"gk-btn gk-btn--white"} -->
<div class="wp-block-button gk-btn gk-btn--white"><a class="wp-block-button__link wp-element-button" href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'cta_arrow' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-letter","layout":{"type":"default"}} -->
<div class="wp-block-group gk-letter"><!-- wp:heading {"level":3,"className":"gk-letter__t"} -->
<h3 class="wp-block-heading gk-letter__t"><?php echo esc_html( genko_coach_t( 'letter_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-letter__d"} -->
<p class="gk-letter__d"><?php echo esc_html( genko_coach_t( 'letter_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"gk-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group gk-letter__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@genko-coach.example',
	'label'   => genko_coach_t( 'forms_email' ),
	'submit'  => genko_coach_t( 'forms_subscribe' ),
	'notice'  => genko_coach_t( 'forms_mail_notice' ),
	'subject' => genko_coach_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
