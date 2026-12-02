<?php
/**
 * Title: Home: journal list and newsletter
 * Slug: nori-leadership/front-journal
 * Categories: nori-leadership
 * Keywords: coaching, leadership, manager
 * Viewport Width: 1440
 * Description: Home: three latest posts as a list and The Monday Note signup
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"nl-sec nl-journal","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nl-sec nl-journal"><!-- wp:group {"className":"nl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group nl-wrap"><!-- wp:group {"className":"nl-journal__grid","layout":{"type":"default"}} -->
<div class="wp-block-group nl-journal__grid"><!-- wp:group {"className":"nl-journal__l","layout":{"type":"default"}} -->
<div class="wp-block-group nl-journal__l"><!-- wp:group {"className":"nl-chips","layout":{"type":"default"}} -->
<div class="wp-block-group nl-chips"><!-- wp:paragraph {"className":"nl-chip nl-chip--pale"} -->
<p class="nl-chip nl-chip--pale"><?php echo esc_html( nori_leadership_t( 'jr_c1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-chip nl-chip--ink"} -->
<p class="nl-chip nl-chip--ink"><?php echo esc_html( nori_leadership_t( 'jr_c2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"nl-journal__q"} -->
<div class="wp-block-query nl-journal__q"><!-- wp:post-template {"className":"nl-journal__list sp-stagger","layout":{"type":"default"}} -->
<!-- wp:group {"className":"nl-jrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group nl-jrow sp-reveal sp-reveal--up"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"nl-jrow__img"} /-->

<!-- wp:group {"className":"nl-jrow__text","layout":{"type":"default"}} -->
<div class="wp-block-group nl-jrow__text"><!-- wp:post-date {"className":"nl-jrow__date"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"nl-jrow__title"} /-->

<!-- wp:post-terms {"term":"category","className":"nl-jrow__cat"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"className":"nl-textlink"} -->
<p class="nl-textlink"><a href="<?php echo nori_leadership_url( '/journal/' ); ?>"><?php echo esc_html( nori_leadership_t( 'jr_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-monday","layout":{"type":"default"}} -->
<div class="wp-block-group nl-monday"><!-- wp:heading {"level":3,"className":"nl-monday__h"} -->
<h3 class="wp-block-heading nl-monday__h"><?php echo esc_html( nori_leadership_t( 'mon_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nl-monday__p"} -->
<p class="nl-monday__p"><?php echo esc_html( nori_leadership_t( 'mon_p' ) ); ?></p>
<!-- /wp:paragraph -->

<?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@nori-leadership.example', 'label' => nori_leadership_t( 'forms_email' ), 'submit' => nori_leadership_t( 'forms_subscribe' ), 'notice' => nori_leadership_t( 'forms_mail_notice' ), 'subject' => nori_leadership_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
