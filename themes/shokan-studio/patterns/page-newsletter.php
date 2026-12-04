<?php
/**
 * Title: Page: Newsletter
 * Slug: shokan-studio/page-newsletter
 * Categories: shokan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Inner page: the Day-Zero Letter waitlist.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-head sk-head--news","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-head sk-head--news">
<!-- wp:group {"className":"sk-head__panel","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__panel">
<!-- wp:html -->
<div class="sk-stripe sk-stripe--tl" aria-hidden="true"></div>
<div class="sk-stripe sk-stripe--br" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"sk-head__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__grid">
<!-- wp:group {"className":"sk-head__text","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__text">
<!-- wp:paragraph {"className":"sk-head__eyebrow"} -->
<p class="sk-head__eyebrow"><?php echo esc_html( shokan_studio_t( 'hd_newsletter_e' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"sk-head__h1","level":1} -->
<h1 class="wp-block-heading sk-head__h1"><?php echo esc_html( shokan_studio_t( 'hd_newsletter_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-head__lead"} -->
<p class="sk-head__lead"><?php echo esc_html( shokan_studio_t( 'hd_newsletter_l' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-head__media","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__media">
<!-- wp:paragraph {"className":"sk-head__num"} -->
<p class="sk-head__num">1</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-head__nl"} -->
<p class="sk-head__nl"><?php echo esc_html( shokan_studio_t( 'hd_newsletter_nl' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-circle sk-circle--h sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-circle sk-circle--h sp-parallax">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo shokan_studio_img( 'finding-silence.webp' ); ?>" alt="<?php echo shokan_studio_a( 'alt_f3' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"sk-stamp sk-stamp--h"} -->
<p class="sk-stamp sk-stamp--h"><em><?php echo esc_html( shokan_studio_t( 'hd_newsletter_sd' ) ); ?></em><strong><mark><?php echo esc_html( shokan_studio_t( 'hd_newsletter_sm' ) ); ?></mark></strong></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"sk-sec sk-sec--s","layout":{"type":"default"}} -->
<section class="wp-block-group sk-sec sk-sec--s">
<!-- wp:group {"className":"sk-wrap sk-wrap--n","layout":{"type":"default"}} -->
<div class="wp-block-group sk-wrap sk-wrap--n">
<!-- wp:heading {"className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( shokan_studio_t( 'nl_in_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html( shokan_studio_t( 'nl_in_p0' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"sk-sec sk-sec--s sk-sec--band","layout":{"type":"default"},"anchor":"join"} -->
<section class="wp-block-group sk-sec sk-sec--s sk-sec--band" id="join">
<!-- wp:group {"className":"sk-wrap sk-wrap--n","layout":{"type":"default"}} -->
<div class="wp-block-group sk-wrap sk-wrap--n">
<!-- wp:group {"className":"sk-formpanel sk-formpanel--news","layout":{"type":"default"}} -->
<div class="wp-block-group sk-formpanel sk-formpanel--news">
<!-- wp:heading {"className":"sk-h3","level":3} -->
<h3 class="wp-block-heading sk-h3"><?php echo esc_html( shokan_studio_t( 'nl_fp_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-prose"} -->
<p class="sk-prose"><?php echo esc_html( shokan_studio_t( 'nl_fp_i' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@shokan-studio.example',
	'label'   => shokan_studio_t( 'forms_email' ),
	'submit'  => shokan_studio_t( 'forms_subscribe' ),
	'notice'  => shokan_studio_t( 'forms_mail_notice' ),
	'subject' => shokan_studio_t( 'forms_mail_subject' ),
) ); ?>
<!-- wp:paragraph {"className":"sk-pricing__note sk-pricing__lnote"} -->
<p class="sk-pricing__note sk-pricing__lnote"><a href="/privacy/"><?php echo esc_html( shokan_studio_t( 'nl_priv' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"sk-sec sk-sec--s","layout":{"type":"default"}} -->
<section class="wp-block-group sk-sec sk-sec--s">
<!-- wp:group {"className":"sk-wrap sk-wrap--n","layout":{"type":"default"}} -->
<div class="wp-block-group sk-wrap sk-wrap--n">
<!-- wp:heading {"className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( shokan_studio_t( 'nl_re_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-prose"} -->
<p class="sk-prose"><?php echo esc_html( shokan_studio_t( 'nl_re_i' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"sk-checks sk-checks--l"} -->
<ul class="wp-block-list sk-checks sk-checks--l">
<!-- wp:list-item -->
<li><?php echo esc_html( shokan_studio_t( 'nl_re_s0' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( shokan_studio_t( 'nl_re_s1' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( shokan_studio_t( 'nl_re_s2' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:paragraph {"className":"sk-prose"} -->
<p class="sk-prose"><?php echo esc_html( shokan_studio_t( 'nl_re_t' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"sk-sec sk-sec--s sk-sec--band","layout":{"type":"default"}} -->
<section class="wp-block-group sk-sec sk-sec--s sk-sec--band">
<!-- wp:group {"className":"sk-wrap sk-wrap--n","layout":{"type":"default"}} -->
<div class="wp-block-group sk-wrap sk-wrap--n">
<!-- wp:heading {"className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( shokan_studio_t( 'nl_jn_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html( shokan_studio_t( 'nl_jn_p0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( shokan_studio_t( 'nl_jn_p1' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
