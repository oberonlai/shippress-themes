<?php
/**
 * Title: Page: contact
 * Slug: moji-foundry/page-contact
 * Categories: moji-foundry
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: T2 banner head, the write-to-us opener with the contact form slot and three recipient rows, then the visit opener with hours and address.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mj-phead mj-phead--banner","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-phead mj-phead--banner"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:cover {"url":"<?php echo moji_foundry_img( 'p13.webp' ); ?>","alt":"<?php echo moji_foundry_a( 'alt_p13' ); ?>","dimRatio":40,"overlayColor":"ink","focalPoint":{"x":0.5,"y":0.5},"className":"mj-banner mj-banner--head sp-parallax"} -->
<div class="wp-block-cover mj-banner mj-banner--head sp-parallax"><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-40 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo moji_foundry_a( 'alt_p13' ); ?>" src="<?php echo moji_foundry_img( 'p13.webp' ); ?>" style="object-position:50% 50%" data-object-fit="cover" data-object-position="50% 50%"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"mj-banner__in","layout":{"type":"default"}} -->
<div class="wp-block-group mj-banner__in"><!-- wp:heading {"level":1,"className":"mj-banner__name"} -->
<h1 class="wp-block-heading mj-banner__name"><span class="mj-w-l"><?php echo esc_html( moji_foundry_t( 'co_h_l' ) ); ?></span> <span class="mj-w-b"><?php echo esc_html( moji_foundry_t( 'co_h_b' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--co1","anchor":"write","layout":{"type":"default"}} -->
<section id="write" class="wp-block-group alignfull mj-sec mj-sec--co1"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:paragraph {"className":"mj-intro"} -->
<p class="mj-intro"><?php echo esc_html( moji_foundry_t( 'co_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'co_op1' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mj-copy"><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'co_wr_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'co_wr_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-form","layout":{"type":"default"}} -->
<div class="wp-block-group mj-form"><?php
ob_start(); ?>
<div class="wp-block-buttons mj-form-btns"><div class="wp-block-button mj-btn mj-btn--fill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@moji-foundry.example?subject=<?php echo rawurlencode( moji_foundry_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( moji_foundry_t( 'contact_email' ) ); ?></a></div></div>
<p class="mj-form-note"><?php echo esc_html( moji_foundry_t( 'forms_contact_note' ) ); ?></p>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --><!-- wp:html -->
<ul class="mj-rows mj-rows--recip"><li class="mj-row"><span class="mj-row__a"><a href="mailto:hello@moji-foundry.example">hello@moji-foundry.example</a></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'co_rc1' ) ); ?></span></li><li class="mj-row"><span class="mj-row__a"><a href="mailto:licensing@moji-foundry.example">licensing@moji-foundry.example</a></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'co_rc2' ) ); ?></span></li><li class="mj-row"><span class="mj-row__a"><a href="mailto:custom@moji-foundry.example">custom@moji-foundry.example</a></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'co_rc3' ) ); ?></span></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--co2","anchor":"visit","layout":{"type":"default"}} -->
<section id="visit" class="wp-block-group alignfull mj-sec mj-sec--co2"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'co_op2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mj-copy"><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'co_vs_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'co_vs_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<ul class="mj-rows mj-rows--hours"><li class="mj-row"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'hr1_w' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'hr1_t' ) ); ?></span></li><li class="mj-row"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'hr2_w' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'hr2_t' ) ); ?></span></li><li class="mj-row"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'hr3_w' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'hr3_t' ) ); ?></span></li><li class="mj-row"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'hr4_w' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'hr4_t' ) ); ?></span></li></ul>
<!-- /wp:html --><!-- wp:html -->
<p class="mj-addr"><?php echo esc_html( moji_foundry_t( 'f_addr_1' ) ); ?><br><?php echo esc_html( moji_foundry_t( 'f_addr_2' ) ); ?><br><?php echo esc_html( moji_foundry_t( 'f_addr_3' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
