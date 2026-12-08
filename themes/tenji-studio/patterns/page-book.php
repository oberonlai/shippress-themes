<?php
/**
 * Title: Page: book a site walk
 * Slug: tenji-studio/page-book
 * Categories: tenji-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Booking page: what happens in 90 minutes, the days and the distance rule, and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tj-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-pagehead"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:html -->
<span class="tj-dim tj-dim--full" aria-hidden="true"><i>1240</i></span>
<!-- /wp:html --><!-- wp:paragraph {"className":"tj-micro"} -->
<p class="tj-micro"><?php echo wp_kses_post( tenji_studio_t( 'k2b1f94ef' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"tj-bar-h tj-bar-h--page"} -->
<h1 class="wp-block-heading tj-bar-h tj-bar-h--page"><?php echo wp_kses_post( tenji_studio_t( 'k29798343' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-lead tj-lead--page"} -->
<p class="tj-lead tj-lead--page"><?php echo wp_kses_post( tenji_studio_t( 'ke3ef3f5a' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tj-sec tj-sec--night","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--night"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:group {"className":"tj-cols","layout":{"type":"default"}} -->
<div class="wp-block-group tj-cols"><!-- wp:group {"className":"tj-col","layout":{"type":"default"}} -->
<div class="wp-block-group tj-col"><!-- wp:html -->
<span class="tj-dim" aria-hidden="true"><i>7460</i></span>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tj-h3 sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading tj-h3 sp-reveal sp-reveal--up"><?php echo wp_kses_post( tenji_studio_t( 'k4f8fd7da' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-body sp-reveal sp-reveal--up"} -->
<p class="tj-body sp-reveal sp-reveal--up"><?php echo wp_kses_post( tenji_studio_t( 'k40c4fa01' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"tj-h3 sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading tj-h3 sp-reveal sp-reveal--up"><?php echo wp_kses_post( tenji_studio_t( 'k6502b264' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-body sp-reveal sp-reveal--up"} -->
<p class="tj-body sp-reveal sp-reveal--up"><?php echo wp_kses_post( tenji_studio_t( 'kc2b076ac' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-col","layout":{"type":"default"}} -->
<div class="wp-block-group tj-col"><!-- wp:html -->
<span class="tj-dim" aria-hidden="true"><i>4360</i></span>
<!-- /wp:html --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tj-photo tj-photo--r080"} -->
<figure class="wp-block-image size-full tj-photo tj-photo--r080"><img src="<?php echo tenji_studio_img( 'img-14-site-walk.webp' ); ?>" alt="<?php echo esc_attr( tenji_studio_t( 'ab7020846' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tj-sec tj-sec--alt","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--alt"><!-- wp:group {"className":"tj-in tj-prose","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-prose"><!-- wp:heading {"level":2,"className":"tj-h2 tj-h2--s"} -->
<h2 class="wp-block-heading tj-h2 tj-h2--s"><?php echo wp_kses_post( tenji_studio_t( 'kaa70f0c6' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo wp_kses_post( tenji_studio_t( 'k3c75aa50' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tj-formcard","layout":{"type":"default"}} -->
<div class="wp-block-group tj-formcard"><?php
ob_start(); ?>
<div class="wp-block-buttons tj-cta"><div class="wp-block-button tj-btn--chalk"><a class="wp-block-button__link wp-element-button" href="mailto:walk@tenji.example?subject=<?php echo rawurlencode( tenji_studio_t( 'forms_walk_subject' ) ); ?>"><?php echo esc_html( tenji_studio_t( 'contact_walk' ) ); ?></a></div>
</div>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
