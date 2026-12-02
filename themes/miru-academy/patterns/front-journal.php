<?php
/**
 * Title: Home: journal list and newsletter tile
 * Slug: miru-academy/front-journal
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Home: journal list and newsletter tile
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mi-sec mi-journal","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mi-sec mi-journal"><!-- wp:group {"className":"mi-wrap mi-journal__grid","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap mi-journal__grid"><!-- wp:group {"className":"mi-journal__l","layout":{"type":"default"}} -->
<div class="wp-block-group mi-journal__l"><!-- wp:heading {"className":"mi-h2"} -->
<h2 class="wp-block-heading mi-h2"><?php echo esc_html( miru_academy_t( 'jo_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'jo_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"mi-posts"} -->
<div class="wp-block-query mi-posts"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"mi-post","layout":{"type":"default"}} -->
<div class="wp-block-group mi-post"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"mi-post__img"} /-->

<!-- wp:group {"className":"mi-post__body","layout":{"type":"default"}} -->
<div class="wp-block-group mi-post__body"><!-- wp:post-date {"className":"mi-post__date"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"mi-post__t"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"className":"mi-textlink mi-textlink--big"} -->
<p class="mi-textlink mi-textlink--big"><a href="<?php echo miru_academy_url( '/journal/' ); ?>"><?php echo esc_html( miru_academy_t( 'jo_all' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-journal__r","layout":{"type":"default"}} -->
<div class="wp-block-group mi-journal__r"><!-- wp:group {"className":"mi-news","layout":{"type":"default"}} -->
<div class="wp-block-group mi-news"><!-- wp:heading {"level":3,"className":"mi-news__t"} -->
<h3 class="wp-block-heading mi-news__t"><?php echo esc_html( miru_academy_t( 'news_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-news__d"} -->
<p class="mi-news__d"><?php echo esc_html( miru_academy_t( 'jo_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mi-news__form","layout":{"type":"default"}} -->
<div class="wp-block-group mi-news__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@miru-academy.example',
	'label'   => miru_academy_t( 'forms_email' ),
	'submit'  => miru_academy_t( 'forms_subscribe' ),
	'notice'  => miru_academy_t( 'forms_mail_notice' ),
	'subject' => miru_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
