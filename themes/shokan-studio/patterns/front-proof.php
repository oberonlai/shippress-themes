<?php
/**
 * Title: Home: one proof
 * Slug: shokan-studio/front-proof
 * Categories: shokan-studio
 * Viewport Width: 1440
 * Description: Photo beside one Tallyloom teardown with before and after subject prints.
 */
?>
<!-- wp:group {"tagName":"section","className":"sk-proof","layout":{"type":"default"}} -->
<section class="wp-block-group sk-proof" id="proof">
<!-- wp:group {"className":"sk-proof__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-proof__grid">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-proof__img"} -->
<figure class="wp-block-image size-full sk-proof__img"><img src="<?php echo shokan_studio_img( 'proof-tallyloom.webp' ); ?>" alt="<?php echo shokan_studio_a( 'alt_p1' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"sk-proof__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-proof__text sp-reveal sp-reveal--up">
<!-- wp:paragraph {"className":"sk-eyebrow"} -->
<p class="sk-eyebrow"><?php echo esc_html( shokan_studio_t( 'pf_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( shokan_studio_t( 'pf_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-prose"} -->
<p class="sk-prose"><?php echo esc_html( shokan_studio_t( 'pf_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-printcard","layout":{"type":"default"}} -->
<div class="wp-block-group sk-printcard">
<!-- wp:paragraph {"className":"sk-ptag sk-ptag--b"} -->
<p class="sk-ptag sk-ptag--b"><?php echo esc_html( shokan_studio_t( 'pf_before' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-subj sk-subj--b"} -->
<p class="sk-subj sk-subj--b"><del><?php echo esc_html( shokan_studio_t( 'pf_bs' ) ); ?></del></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-printcard","layout":{"type":"default"}} -->
<div class="wp-block-group sk-printcard">
<!-- wp:paragraph {"className":"sk-ptag sk-ptag--a"} -->
<p class="sk-ptag sk-ptag--a"><?php echo esc_html( shokan_studio_t( 'pf_after' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-subj sk-subj--a"} -->
<p class="sk-subj sk-subj--a"><?php echo esc_html( shokan_studio_t( 'pf_as' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"sk-quote"} -->
<p class="sk-quote"><?php echo esc_html( shokan_studio_t( 'pf_q' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-cite"} -->
<p class="sk-cite"><?php echo esc_html( shokan_studio_t( 'pf_c' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-more"} -->
<p class="sk-more"><a href="/teardowns/"><?php echo esc_html( shokan_studio_t( 'pf_more' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
