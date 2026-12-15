<?php
/**
 * Title: Home: journal cards and the newsletter slot
 * Slug: saiyo-partners/front-journal
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three post cards left, grey newsletter panel with the form slot right.
 */
?>
<!-- wp:group {"className":"sy-journal","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-journal"><!-- wp:group {"className":"sy-in sy-journal__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-journal__in"><!-- wp:group {"className":"sy-journal__l","layout":{"type":"default"}} -->
<div class="wp-block-group sy-journal__l"><!-- wp:paragraph {"className":"sy-label"} -->
<p class="sy-label"><?php echo esc_html( saiyo_partners_t( 'j_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"sy-h2"} -->
<h2 class="wp-block-heading sy-h2"><?php echo esc_html( saiyo_partners_t( 'j_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-journal__p"} -->
<p class="sy-journal__p"><?php echo esc_html( saiyo_partners_t( 'j_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sy-journal__grid sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group sy-journal__grid sp-stagger"><!-- wp:group {"className":"sy-post sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-post sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sy-post__img"} -->
<figure class="wp-block-image size-full sy-post__img"><img src="<?php echo saiyo_partners_img( 'post-photo-shoot.webp' ); ?>" alt="<?php echo saiyo_partners_a( 'alt_p14' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:heading {"level":3,"className":"sy-h4"} -->
<h3 class="wp-block-heading sy-h4"><a href="/read-the-line-back-before-you-publish-it/"><?php echo esc_html( saiyo_partners_t( 'post1_t' ) ); ?></a></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-post__meta"} -->
<p class="sy-post__meta"><?php echo esc_html( saiyo_partners_t( 'post1_m' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-post__x"} -->
<p class="sy-post__x"><?php echo esc_html( saiyo_partners_t( 'post1_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-post sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-post sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sy-post__img"} -->
<figure class="wp-block-image size-full sy-post__img"><img src="<?php echo saiyo_partners_img( 'post-hands-board.webp' ); ?>" alt="<?php echo saiyo_partners_a( 'alt_p15' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:heading {"level":3,"className":"sy-h4"} -->
<h3 class="wp-block-heading sy-h4"><a href="/hands-on-a-breadboard/"><?php echo esc_html( saiyo_partners_t( 'post2_t' ) ); ?></a></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-post__meta"} -->
<p class="sy-post__meta"><?php echo esc_html( saiyo_partners_t( 'post2_m' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-post__x"} -->
<p class="sy-post__x"><?php echo esc_html( saiyo_partners_t( 'post2_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-post sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-post sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sy-post__img"} -->
<figure class="wp-block-image size-full sy-post__img"><img src="<?php echo saiyo_partners_img( 'post-site-tour.webp' ); ?>" alt="<?php echo saiyo_partners_a( 'alt_p16' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:heading {"level":3,"className":"sy-h4"} -->
<h3 class="wp-block-heading sy-h4"><a href="/candidates-in-hard-hats-on-a-site-tour/"><?php echo esc_html( saiyo_partners_t( 'post3_t' ) ); ?></a></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-post__meta"} -->
<p class="sy-post__meta"><?php echo esc_html( saiyo_partners_t( 'post3_m' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-post__x"} -->
<p class="sy-post__x"><?php echo esc_html( saiyo_partners_t( 'post3_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-journal__r","layout":{"type":"default"}} -->
<div class="wp-block-group sy-journal__r"><!-- wp:heading {"level":3,"className":"sy-h3"} -->
<h3 class="wp-block-heading sy-h3"><?php echo esc_html( saiyo_partners_t( 'j_nl' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-journal__np"} -->
<p class="sy-journal__np"><?php echo esc_html( saiyo_partners_t( 'j_np' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sy-slot","layout":{"type":"default"}} -->
<div class="wp-block-group sy-slot"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'brief@saiyo-partners.example',
	'label'   => saiyo_partners_t( 'forms_email' ),
	'submit'  => saiyo_partners_t( 'forms_subscribe' ),
	'notice'  => saiyo_partners_t( 'forms_mail_notice' ),
	'subject' => saiyo_partners_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
