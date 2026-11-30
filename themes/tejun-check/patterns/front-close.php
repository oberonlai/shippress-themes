<?php
/**
 * Title: Home: early access on a giant arc
 * Slug: tejun-check/front-close
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Description: Closing section on a giant rust-grey arc: a heading, three tick rows and the early-access email form slot.
 */
?>
<!-- wp:group {"className":"tj-close tj-dark","tagName":"section","align":"full","anchor":"early-access","layout":{"type":"default"}} -->
<section id="early-access" class="wp-block-group alignfull tj-close tj-dark"><!-- wp:html -->
<div class="tj-arcwrap tj-close__arcwrap sp-parallax" aria-hidden="true"><div class="sp-parallax__layer"><div class="tj-arc tj-arc--sabi"></div></div></div>
<!-- /wp:html --><!-- wp:group {"className":"tj-close__body","layout":{"type":"default"}} -->
<div class="wp-block-group tj-close__body"><!-- wp:group {"className":"tj-in tj-close__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-close__grid"><!-- wp:group {"className":"tj-close__col","layout":{"type":"default"}} -->
<div class="wp-block-group tj-close__col"><!-- wp:heading {"level":2,"className":"tj-h2 tj-h2--w"} -->
<h2 class="wp-block-heading tj-h2 tj-h2--w"><?php echo esc_html( tejun_check_t( 'close_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-close__p"} -->
<p class="tj-close__p"><?php echo esc_html( tejun_check_t( 'close_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"tj-ticks tj-ticks--on-dark"} -->
<ul class="wp-block-list tj-ticks tj-ticks--on-dark"><!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'close_t1' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'close_t2' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'close_t3' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-close__col tj-nl","layout":{"type":"default"}} -->
<div class="wp-block-group tj-close__col tj-nl"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'early@tejun-check.example',
	'label'   => tejun_check_t( 'forms_email' ),
	'submit'  => tejun_check_t( 'forms_subscribe' ),
	'notice'  => tejun_check_t( 'forms_mail_notice' ),
	'subject' => tejun_check_t( 'forms_mail_subject' ),
) ); ?><!-- wp:paragraph {"className":"tj-close__more"} -->
<p class="tj-close__more"><a href="<?php echo tejun_check_url( '/early-access/' ); ?>"><?php echo esc_html( tejun_check_t( 'close_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
