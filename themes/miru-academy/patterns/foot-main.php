<?php
/**
 * Title: Footer: links, studio and newsletter
 * Slug: miru-academy/foot-main
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Footer: links, studio and newsletter
 */
?>
<!-- wp:group {"tagName":"div","align":"full","className":"mi-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mi-foot"><!-- wp:group {"className":"mi-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap"><!-- wp:group {"className":"mi-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group mi-foot__grid"><!-- wp:group {"className":"mi-foot__col mi-foot__col--brand","layout":{"type":"default"}} -->
<div class="wp-block-group mi-foot__col mi-foot__col--brand"><!-- wp:paragraph {"className":"mi-foot__mark"} -->
<p class="mi-foot__mark"><a href="<?php echo miru_academy_url( '/' ); ?>">Miru Academy</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__blurb"} -->
<p class="mi-foot__blurb"><?php echo esc_html( miru_academy_t( 'foot_blurb' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mi-foot__col"><!-- wp:heading {"level":4,"className":"mi-foot__h"} -->
<h4 class="wp-block-heading mi-foot__h"><?php echo esc_html( miru_academy_t( 'foot_h1' ) ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-foot__link"} -->
<p class="mi-foot__link"><a href="<?php echo miru_academy_url( '/curriculum/' ); ?>"><?php echo esc_html( miru_academy_t( 'foot_l1' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__link"} -->
<p class="mi-foot__link"><a href="<?php echo miru_academy_url( '/tracks/' ); ?>"><?php echo esc_html( miru_academy_t( 'foot_l2' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__link"} -->
<p class="mi-foot__link"><a href="<?php echo miru_academy_url( '/tutors/' ); ?>"><?php echo esc_html( miru_academy_t( 'foot_l3' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__link"} -->
<p class="mi-foot__link"><a href="<?php echo miru_academy_url( '/fees/' ); ?>"><?php echo esc_html( miru_academy_t( 'foot_l4' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__link"} -->
<p class="mi-foot__link"><a href="<?php echo miru_academy_url( '/apply/' ); ?>"><?php echo esc_html( miru_academy_t( 'foot_l5' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__link"} -->
<p class="mi-foot__link"><a href="<?php echo miru_academy_url( '/workshops/' ); ?>"><?php echo esc_html( miru_academy_t( 'foot_l6' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__link"} -->
<p class="mi-foot__link"><a href="<?php echo miru_academy_url( '/faq/' ); ?>"><?php echo esc_html( miru_academy_t( 'foot_l7' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__link"} -->
<p class="mi-foot__link"><a href="<?php echo miru_academy_url( '/about/' ); ?>"><?php echo esc_html( miru_academy_t( 'foot_l8' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__link"} -->
<p class="mi-foot__link"><a href="<?php echo miru_academy_url( '/contact/' ); ?>"><?php echo esc_html( miru_academy_t( 'foot_l9' ) ); ?></a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mi-foot__col"><!-- wp:heading {"level":4,"className":"mi-foot__h"} -->
<h4 class="wp-block-heading mi-foot__h"><?php echo esc_html( miru_academy_t( 'foot_h2' ) ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-foot__p"} -->
<p class="mi-foot__p"><?php echo esc_html( miru_academy_t( 'foot_addr' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__p"} -->
<p class="mi-foot__p"><?php echo esc_html( miru_academy_t( 'foot_hours' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__p"} -->
<p class="mi-foot__p"><?php echo esc_html( miru_academy_t( 'foot_sessions' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__p"} -->
<p class="mi-foot__p"><a href="mailto:hello@miru-academy.example"><?php echo esc_html( miru_academy_t( 'foot_mail' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-foot__col mi-foot__col--news","layout":{"type":"default"}} -->
<div class="wp-block-group mi-foot__col mi-foot__col--news"><!-- wp:heading {"level":4,"className":"mi-foot__h"} -->
<h4 class="wp-block-heading mi-foot__h"><?php echo esc_html( miru_academy_t( 'foot_h3' ) ); ?></h4>
<!-- /wp:heading -->

<!-- wp:group {"className":"mi-foot__form","layout":{"type":"default"}} -->
<div class="wp-block-group mi-foot__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@miru-academy.example',
	'label'   => miru_academy_t( 'forms_email' ),
	'submit'  => miru_academy_t( 'forms_subscribe' ),
	'notice'  => miru_academy_t( 'forms_mail_notice' ),
	'subject' => miru_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group mi-foot__base"><!-- wp:paragraph {"className":"mi-foot__small"} -->
<p class="mi-foot__small"><?php echo esc_html( miru_academy_t( 'foot_note' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-foot__small"} -->
<p class="mi-foot__small"><?php echo esc_html( miru_academy_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
