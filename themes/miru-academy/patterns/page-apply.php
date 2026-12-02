<?php
/**
 * Title: Page: Apply
 * Slug: miru-academy/page-apply
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Page: Apply
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mi-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mi-sec"><!-- wp:group {"className":"mi-wrap mi-prose","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap mi-prose"><!-- wp:paragraph {"className":"mi-lede"} -->
<p class="mi-lede"><?php echo esc_html( miru_academy_t( 'ap_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mi-week__cols mi-week__cols--4","layout":{"type":"default"}} -->
<div class="wp-block-group mi-week__cols mi-week__cols--4"><!-- wp:group {"className":"mi-week__col","layout":{"type":"default"}} -->
<div class="wp-block-group mi-week__col"><!-- wp:paragraph {"className":"mi-numdisc"} -->
<p class="mi-numdisc">1</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-week__d"} -->
<p class="mi-week__d"><?php echo esc_html( miru_academy_t( 'ap_s1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-week__col","layout":{"type":"default"}} -->
<div class="wp-block-group mi-week__col"><!-- wp:paragraph {"className":"mi-numdisc"} -->
<p class="mi-numdisc">2</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-week__d"} -->
<p class="mi-week__d"><?php echo esc_html( miru_academy_t( 'ap_s2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-week__col","layout":{"type":"default"}} -->
<div class="wp-block-group mi-week__col"><!-- wp:paragraph {"className":"mi-numdisc"} -->
<p class="mi-numdisc">3</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-week__d"} -->
<p class="mi-week__d"><?php echo esc_html( miru_academy_t( 'ap_s3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-week__col","layout":{"type":"default"}} -->
<div class="wp-block-group mi-week__col"><!-- wp:paragraph {"className":"mi-numdisc"} -->
<p class="mi-numdisc">4</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-week__d"} -->
<p class="mi-week__d"><?php echo esc_html( miru_academy_t( 'ap_s4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-form-col","layout":{"type":"default"}} -->
<div class="wp-block-group mi-form-col"><?php
ob_start(); ?>
<div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@miru-academy.example?subject=<?php echo rawurlencode( miru_academy_t( 'ap_cta' ) ); ?>"><?php echo esc_html( miru_academy_t( 'ap_cta' ) ); ?></a></div></div>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
